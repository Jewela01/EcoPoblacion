<?php
session_start();

header("Content-Type: application/json");

require_once "db_connect.php";

$method = $_SERVER["REQUEST_METHOD"];

// GET: Send latest truck location to the map
if ($method === "GET") {

    $sql = "SELECT
            truck_locations.latitude,
            truck_locations.longitude,
            truck_locations.recorded_at,
            users.full_name AS driver_name
        FROM truck_locations
        LEFT JOIN users
            ON truck_locations.driver_id = users.user_id
        ORDER BY truck_locations.recorded_at DESC,
                 truck_locations.location_id DESC
        LIMIT 1";

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $location = $result->fetch_assoc();

        echo json_encode([
            "success" => true,
            "location" => $location
        ]);
    } else {
        echo json_encode([
            "success" => true,
            "location" => null,
            "message" => "No truck location available yet."
        ]);
    }

    $conn->close();
    exit;
}

// POST: Only logged-in drivers can update GPS
if ($method === "POST") {

    if (
        !isset($_SESSION["user_id"]) ||
        !isset($_SESSION["role"]) ||
        $_SESSION["role"] !== "driver"
    ) {
        http_response_code(403);

        echo json_encode([
            "success" => false,
            "message" => "Driver access required."
        ]);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    $latitude = $data["latitude"] ?? null;
    $longitude = $data["longitude"] ?? null;

    if (
        !is_numeric($latitude) ||
        !is_numeric($longitude) ||
        $latitude < -90 || $latitude > 90 ||
        $longitude < -180 || $longitude > 180
    ) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Invalid GPS coordinates."
        ]);
        exit;
    }

    $driver_id = $_SESSION["user_id"];

    $stmt = $conn->prepare(
        "INSERT INTO truck_locations
        (driver_id, latitude, longitude)
        VALUES (?, ?, ?)"
    );

    $latitude = (float) $latitude;
    $longitude = (float) $longitude;

    $stmt->bind_param("idd", $driver_id, $latitude, $longitude);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Truck location updated successfully."
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to save truck location."
        ]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

// Reject other request methods
http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed."
]);

$conn->close();
?>
