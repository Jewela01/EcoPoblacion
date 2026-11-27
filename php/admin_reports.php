<?php
session_start();

header("Content-Type: application/json");

require_once "db_connect.php";

// Check administrator access
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "admin") {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Administrator access required."
    ]);
    exit;
}

// GET: Retrieve all resident reports
if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $sql = "
        SELECT
            r.report_id,
            r.report_type,
            r.description,
            r.location,
            r.photo,
            r.status,
            r.admin_remarks,
            r.created_at,
            u.full_name,
            u.email,
            u.phone
        FROM reports r
        INNER JOIN users u ON r.user_id = u.user_id
        ORDER BY r.created_at DESC
    ";

    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to retrieve reports."
        ]);
        exit;
    }

    $reports = [];

    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }

    echo json_encode([
        "success" => true,
        "reports" => $reports
    ]);

    $conn->close();
    exit;
}

// POST: Update report status and admin remarks
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $report_id = filter_input(INPUT_POST, "report_id", FILTER_VALIDATE_INT);
    $status = trim($_POST["status"] ?? "");
    $remarks = trim($_POST["admin_remarks"] ?? "");

    $allowed_statuses = [
        "pending",
        "in_progress",
        "resolved",
        "rejected"
    ];

    if (
        !$report_id ||
        !in_array($status, $allowed_statuses, true) ||
        strlen($remarks) > 5000
    ) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid report information."
        ]);
        exit;
    }

    $stmt = $conn->prepare("
        UPDATE reports
        SET status = ?, admin_remarks = ?
        WHERE report_id = ?
    ");

    $stmt->bind_param("ssi", $status, $remarks, $report_id);

    if ($stmt->execute()) {

        if ($stmt->affected_rows >= 0) {
            echo json_encode([
                "success" => true,
                "message" => "Report updated successfully!"
            ]);
        }

    } else {

        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to update report."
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
    "message" => "Invalid request method."
]);

$conn->close();
?>
