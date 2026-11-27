<?php
session_start();

header("Content-Type: application/json");

require_once "db_connect.php";

$method = $_SERVER["REQUEST_METHOD"];

// Published announcements are public. Only administrators may change them.
if ($method !== "GET" && (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
)) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Admin access required."
    ]);
    exit;
}


// GET: Load published announcements
if ($method === "GET") {

    $sql = "SELECT announcement_id, title, content, published_at, created_at
            FROM announcements
            WHERE status = 'published'
            ORDER BY created_at DESC";

    $result = $conn->query($sql);

    if (!$result) {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to load announcements."
        ]);
        exit;
    }

    $announcements = [];

    while ($row = $result->fetch_assoc()) {
        $announcements[] = $row;
    }

    echo json_encode([
        "success" => true,
        "announcements" => $announcements
    ]);
    exit;
}

// Read JSON request
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request data."
    ]);
    exit;
}

// POST: Create or update announcement
if ($method === "POST") {

    $announcement_id = $data["announcement_id"] ?? "";
    $title = trim($data["title"] ?? "");
    $content = trim($data["content"] ?? "");

    if ($title === "" || $content === "") {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please complete all required fields."
        ]);
        exit;
    }

    if (mb_strlen($title) > 200) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Title must not exceed 200 characters."
        ]);
        exit;
    }

    // Update existing announcement
    if ($announcement_id !== null && $announcement_id !== "") {

        $announcement_id = filter_var(
            $announcement_id,
            FILTER_VALIDATE_INT
        );

        if (!$announcement_id) {
            http_response_code(400);

            echo json_encode([
                "success" => false,
                "message" => "Invalid announcement ID."
            ]);
            exit;
        }

        $stmt = $conn->prepare(
            "UPDATE announcements
             SET title = ?,
                 content = ?,
                 status = 'published',
                 published_at = COALESCE(published_at, NOW())
             WHERE announcement_id = ?"
        );

        if (!$stmt) {
            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => "Unable to prepare update."
            ]);
            exit;
        }

        $stmt->bind_param(
            "ssi",
            $title,
            $content,
            $announcement_id
        );

        $message = "Announcement updated successfully.";

    } else {

        // Create new announcement
        $admin_id = $_SESSION["user_id"];

        $stmt = $conn->prepare(
            "INSERT INTO announcements
             (title, content, status, published_at, created_by)
             VALUES (?, ?, 'published', NOW(), ?)"
        );

        if (!$stmt) {
            http_response_code(500);

            echo json_encode([
                "success" => false,
                "message" => "Unable to prepare announcement."
            ]);
            exit;
        }

        $stmt->bind_param(
            "ssi",
            $title,
            $content,
            $admin_id
        );

        $message = "Announcement published successfully.";
    }

    if (!$stmt->execute()) {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to save announcement."
        ]);
        exit;
    }

    if (
        isset($announcement_id) &&
        $announcement_id !== "" &&
        $stmt->affected_rows === 0
    ) {
        $stmt->close();

        echo json_encode([
            "success" => false,
            "message" => "Announcement not found or unchanged."
        ]);
        exit;
    }

    $stmt->close();

    echo json_encode([
        "success" => true,
        "message" => $message
    ]);
    exit;
}

// DELETE: Delete announcement
if ($method === "DELETE") {

    $announcement_id = filter_var(
        $data["announcement_id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if (!$announcement_id) {
        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Invalid announcement ID."
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "DELETE FROM announcements
         WHERE announcement_id = ?"
    );

    if (!$stmt) {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to prepare delete request."
        ]);
        exit;
    }

    $stmt->bind_param("i", $announcement_id);

    if (!$stmt->execute()) {
        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Unable to delete announcement."
        ]);
        exit;
    }

    if ($stmt->affected_rows === 0) {
        $stmt->close();

        echo json_encode([
            "success" => false,
            "message" => "Announcement not found."
        ]);
        exit;
    }

    $stmt->close();

    echo json_encode([
        "success" => true,
        "message" => "Announcement deleted successfully."
    ]);
    exit;
}

// Unsupported method
http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Method not allowed."
]);
?>
