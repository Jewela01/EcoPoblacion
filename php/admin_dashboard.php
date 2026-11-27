<?php
session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Access denied. Admin only."
    ]);
    exit;
}

require_once "db_connect.php";

// Count reports
$reportQuery = $conn->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'pending') AS pending,
        SUM(status = 'in_progress') AS in_progress,
        SUM(status = 'resolved') AS resolved
    FROM reports
");

$reportStats = $reportQuery->fetch_assoc();

// Count residents and drivers
$residentQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'resident'
");

$driverQuery = $conn->query("
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'driver'
");

// Get recent reports
$recentQuery = $conn->query("
    SELECT
        reports.report_id,
        reports.report_type,
        reports.location,
        reports.status,
        reports.created_at,
        users.full_name
    FROM reports
    INNER JOIN users
        ON reports.user_id = users.user_id
    ORDER BY reports.created_at DESC
    LIMIT 5
");

$recentReports = [];

while ($row = $recentQuery->fetch_assoc()) {
    $recentReports[] = $row;
}

echo json_encode([
    "success" => true,
    "statistics" => [
        "total_reports" => (int)$reportStats["total"],
        "pending_reports" => (int)$reportStats["pending"],
        "in_progress_reports" => (int)$reportStats["in_progress"],
        "resolved_reports" => (int)$reportStats["resolved"],
        "total_residents" => (int)$residentQuery->fetch_assoc()["total"],
        "total_drivers" => (int)$driverQuery->fetch_assoc()["total"]
    ],
    "recent_reports" => $recentReports
]);

$conn->close();
?>
