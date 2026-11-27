<?php
session_start();

header("Content-Type: application/json");

require_once "db_connect.php";

// Allow admins only
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Access denied. Admin login required."
    ]);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];

// Convert form time (7:30 AM) into MySQL TIME format (07:30:00)
function convertToMySQLTime($value) {

    $value = trim($value);

    $formats = [
        "g:i A",
        "h:i A",
        "H:i",
        "H:i:s"
    ];

    foreach ($formats as $format) {

        $time = DateTime::createFromFormat("!" . $format, $value);

        $errors = DateTime::getLastErrors();

        if (
            $time !== false &&
            (
                $errors === false ||
                ($errors["warning_count"] === 0 && $errors["error_count"] === 0)
            )
        ) {
            return $time->format("H:i:s");
        }
    }

    return false;
}

// Allowed waste types
$allowed_types = [
    "Biodegradable",
    "Recyclable",
    "Non-Biodegradable / Special Waste"
];

// Allowed collection days
$allowed_days = [
    "Monday",
    "Tuesday",
    "Wednesday",
    "Thursday",
    "Friday",
    "Saturday",
    "Sunday",
    "No Collection Day"
];

// GET: Load all schedules
if ($method === "GET") {

    $sql = "
        SELECT *
        FROM schedules
        ORDER BY area ASC, waste_type ASC, collection_time ASC
    ";

    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to load schedules: " . $conn->error
        ]);
        exit;
    }

    $schedules = [];

    while ($row = $result->fetch_assoc()) {
        $schedules[] = $row;
    }

    echo json_encode([
        "success" => true,
        "schedules" => $schedules
    ]);
    exit;
}

// Only POST and DELETE are allowed below
if ($method !== "POST" && $method !== "DELETE") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

// Read JSON data for POST and DELETE
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request data."
    ]);
    exit;
}

// POST: Add or update a weekly schedule
if ($method === "POST") {

    $schedule_id = $data["schedule_id"] ?? "";
    $area = trim($data["area"] ?? "");
    $waste_type = trim($data["waste_type"] ?? "");
    $collection_days = trim($data["collection_days"] ?? "");
    $start_time_input = trim($data["collection_time"] ?? "");
    $end_time_input = trim($data["collection_end_time"] ?? "");
    $notes = trim($data["notes"] ?? "");

    // Validate required fields
    if (
        $area === "" ||
        !in_array($waste_type, $allowed_types, true) ||
        $collection_days === "" ||
        $start_time_input === "" ||
        $end_time_input === ""
    ) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Please complete all required fields."
        ]);
        exit;
    }

    // Validate weekly collection days
    $selected_days = array_map(
        "trim",
        explode(",", $collection_days)
    );

    $selected_days = array_values(array_unique($selected_days));

    foreach ($selected_days as $day) {

        if (!in_array($day, $allowed_days, true)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Invalid collection day selected."
            ]);
            exit;
        }
    }

    // No Collection Day must be selected alone
    if (
        in_array("No Collection Day", $selected_days, true) &&
        count($selected_days) > 1
    ) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "No Collection Day cannot be combined with other days."
        ]);
        exit;
    }

    // Convert selected times into MySQL TIME format
    $collection_time = convertToMySQLTime($start_time_input);
    $collection_end_time = convertToMySQLTime($end_time_input);

    if ($collection_time === false || $collection_end_time === false) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Please enter valid start and end collection times."
        ]);
        exit;
    }

    // End time must be later than start time
    if ($collection_end_time <= $collection_time) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "End collection time must be later than start collection time."
        ]);
        exit;
    }

    // Store selected days as comma-separated text
    $collection_days = implode(", ", $selected_days);

    // UPDATE existing schedule
    if ($schedule_id !== "") {

        $schedule_id = filter_var(
            $schedule_id,
            FILTER_VALIDATE_INT
        );

        if (!$schedule_id) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Invalid schedule ID."
            ]);
            exit;
        }

        $stmt = $conn->prepare(
            "UPDATE schedules
             SET area = ?,
                 waste_type = ?,
                 collection_days = ?,
                 collection_time = ?,
                 collection_end_time = ?,
                 notes = ?
             WHERE schedule_id = ?"
        );

        if (!$stmt) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Unable to prepare schedule update."
            ]);
            exit;
        }

        $stmt->bind_param(
            "ssssssi",
            $area,
            $waste_type,
            $collection_days,
            $collection_time,
            $collection_end_time,
            $notes,
            $schedule_id
        );

        $message = "Schedule updated successfully.";

    } else {

        // INSERT new schedule
        $admin_id = $_SESSION["user_id"];

        $stmt = $conn->prepare(
            "INSERT INTO schedules
             (
                 area,
                 waste_type,
                 collection_days,
                 collection_time,
                 collection_end_time,
                 notes,
                 created_by
             )
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "message" => "Unable to prepare schedule insertion."
            ]);
            exit;
        }

        $stmt->bind_param(
            "ssssssi",
            $area,
            $waste_type,
            $collection_days,
            $collection_time,
            $collection_end_time,
            $notes,
            $admin_id
        );

        $message = "Schedule added successfully.";
    }

    // Execute insert or update
    if (!$stmt->execute()) {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to save schedule: " . $stmt->error
        ]);

        $stmt->close();
        exit;
    }

    $stmt->close();

    echo json_encode([
        "success" => true,
        "message" => $message
    ]);
    exit;
}

// DELETE: Remove a schedule
if ($method === "DELETE") {

    $schedule_id = filter_var(
        $data["schedule_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$schedule_id) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid schedule ID."
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "DELETE FROM schedules WHERE schedule_id = ?"
    );

    if (!$stmt) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to prepare delete request."
        ]);
        exit;
    }

    $stmt->bind_param("i", $schedule_id);

    if (!$stmt->execute()) {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to delete schedule: " . $stmt->error
        ]);

        $stmt->close();
        exit;
    }

    if ($stmt->affected_rows === 0) {

        $stmt->close();

        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Schedule not found."
        ]);

        exit;
    }

    $stmt->close();

    echo json_encode([
        "success" => true,
        "message" => "Schedule deleted successfully."
    ]);
    exit;
}

?>
