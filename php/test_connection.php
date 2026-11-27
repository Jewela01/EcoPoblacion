<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/db_connect.php";

echo json_encode([
    "success" => true,
    "message" => "EcoPoblacion database connected successfully!"
]);