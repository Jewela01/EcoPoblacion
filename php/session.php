<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Not logged in."
    ]);

    exit;
}

echo json_encode([
    "success" => true,
    "user" => [
        "user_id" => $_SESSION["user_id"],
        "full_name" => $_SESSION["full_name"],
        "email" => $_SESSION["email"],
        "role" => $_SESSION["role"]
    ]
]);

?>
