<?php

header("Content-Type: application/json");

require_once "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

$fullname = trim($_POST["fullname"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";

if (
    $fullname === "" ||
    $email === "" ||
    $password === "" ||
    $confirmPassword === ""
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please complete all required fields."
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

if (strlen($password) < 8) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Password must contain at least 8 characters."
    ]);
    exit;
}

if ($password !== $confirmPassword) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Passwords do not match."
    ]);
    exit;
}

// Check if email already exists
$check = $conn->prepare(
    "SELECT user_id FROM users WHERE email = ?"
);
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();

    http_response_code(409);
    echo json_encode([
        "success" => false,
        "message" => "This email is already registered."
    ]);
    exit;
}

$check->close();

// Securely hash the password
$hashedPassword = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// Public registration always creates a resident account
$role = "resident";

$stmt = $conn->prepare(
    "INSERT INTO users
    (full_name, email, phone, password, role)
    VALUES (?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssss",
    $fullname,
    $email,
    $phone,
    $hashedPassword,
    $role
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Your resident account was created successfully!"
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Registration failed. Please try again."
    ]);
}

$stmt->close();
$conn->close();

?>
