<?php

session_start();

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

$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

if ($email === "" || $password === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter your email and password."
    ]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT user_id, full_name, email, password, role
     FROM users
     WHERE email = ?
     LIMIT 1"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Incorrect email or password."
    ]);
    exit;
}

$user = $result->fetch_assoc();

$storedPassword = (string) $user["password"];
$passwordIsValid = password_verify($password, $storedPassword);

// Support older accounts that were saved before password hashing was added.
// If the legacy password matches, securely hash it immediately.
$isLegacyPassword = false;
if (!$passwordIsValid && hash_equals($storedPassword, $password)) {
    $passwordIsValid = true;
    $isLegacyPassword = true;
}

if (!$passwordIsValid) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Incorrect email or password."
    ]);
    $stmt->close();
    $conn->close();
    exit;
}

if ($isLegacyPassword || password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
    $newPasswordHash = password_hash($password, PASSWORD_DEFAULT);
    $updatePassword = $conn->prepare(
        "UPDATE users SET password = ? WHERE user_id = ?"
    );
    $updatePassword->bind_param("si", $newPasswordHash, $user["user_id"]);
    $updatePassword->execute();
    $updatePassword->close();
}

// Regenerate session ID after successful login
session_regenerate_id(true);

// Save authenticated user information
$_SESSION["user_id"] = $user["user_id"];
$_SESSION["full_name"] = $user["full_name"];
$_SESSION["email"] = $user["email"];
$_SESSION["role"] = $user["role"];

// Record login activity
$activity = "Logged in";

$log = $conn->prepare(
    "INSERT INTO activity_logs (user_id, activity) VALUES (?, ?)"
);

$log->bind_param("is", $user["user_id"], $activity);
$log->execute();
$log->close();

$dashboards = [
    "resident" => "resident/dashboard.html",
    "admin" => "admin/dashboard.html",
    "driver" => "driver/dashboard.html"
];

echo json_encode([
    "success" => true,
    "message" => "Login successful!",
    "redirect" => $dashboards[$user["role"]]
]);

$stmt->close();
$conn->close();

?>
