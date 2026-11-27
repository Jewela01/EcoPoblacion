<?php
session_start();

header("Content-Type: application/json");

require_once "db_connect.php";

// Admin access only
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Admin access required."
    ]);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];

// GET: Load all driver accounts
if ($method === "GET") {

    $sql = "SELECT user_id, full_name, email, phone, created_at
            FROM users
            WHERE role = 'driver'
            ORDER BY user_id DESC";

    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to load drivers."
        ]);
        exit;
    }

    $drivers = [];

    while ($row = $result->fetch_assoc()) {
        $drivers[] = $row;
    }

    echo json_encode([
        "success" => true,
        "drivers" => $drivers
    ]);

    exit;
}

// POST: Add or update a driver
if ($method === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $driver_id = $data["user_id"] ?? "";
    $full_name = trim($data["full_name"] ?? "");
    $email = trim($data["email"] ?? "");
    $phone = trim($data["phone"] ?? "");
    $password = $data["password"] ?? "";

    if ($full_name === "" || $email === "") {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please enter the driver's name and email."
        ]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please enter a valid email address."
        ]);
        exit;
    }

    // Check whether email is already used
    if ($driver_id !== "") {
        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ? AND user_id != ?"
        );
        $check->bind_param("si", $email, $driver_id);
    } else {
        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );
        $check->bind_param("s", $email);
    }

    $check->execute();
    $existing = $check->get_result();

    if ($existing->num_rows > 0) {
        http_response_code(409);

        echo json_encode([
            "success" => false,
            "message" => "This email is already registered."
        ]);
        exit;
    }

    // Update existing driver
    if ($driver_id !== "") {

        if ($password !== "") {

            if (strlen($password) < 8) {
                http_response_code(400);

                echo json_encode([
                    "success" => false,
                    "message" => "Password must contain at least 8 characters."
                ]);
                exit;
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "UPDATE users
                 SET full_name = ?, email = ?, phone = ?, password = ?
                 WHERE user_id = ? AND role = 'driver'"
            );

            $stmt->bind_param(
                "ssssi",
                $full_name,
                $email,
                $phone,
                $hashed_password,
                $driver_id
            );

        } else {

            $stmt = $conn->prepare(
                "UPDATE users
                 SET full_name = ?, email = ?, phone = ?
                 WHERE user_id = ? AND role = 'driver'"
            );

            $stmt->bind_param(
                "sssi",
                $full_name,
                $email,
                $phone,
                $driver_id
            );
        }

        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            echo json_encode([
                "success" => true,
                "message" => "Driver information updated successfully."
            ]);
        } else {
            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => "Unable to update driver."
            ]);
        }

        exit;
    }

    // Add new driver
    if (strlen($password) < 8) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Password must contain at least 8 characters."
        ]);
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = "driver";

    $stmt = $conn->prepare(
        "INSERT INTO users (full_name, email, phone, password, role)
         VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $full_name,
        $email,
        $phone,
        $hashed_password,
        $role
    );

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Driver account created successfully."
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to create driver account."
        ]);
    }

    exit;
}

// Unsupported request
http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed."
]);
?>
