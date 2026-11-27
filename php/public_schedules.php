<?php
require_once "db_connect.php";

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

$sql = "SELECT schedule_id, area, waste_type, collection_days,
               collection_time, collection_end_time, notes
        FROM schedules
        ORDER BY area ASC, waste_type ASC, collection_time ASC";

$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to load collection schedules."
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

$conn->close();
?>
