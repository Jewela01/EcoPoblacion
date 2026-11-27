<?php
session_start();

header("Content-Type: application/json");

require_once "db_connect.php";

// Check if the user is logged in
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Please log in first."
    ]);
    exit;
}

// Only residents can submit and view their own reports
if ($_SESSION["role"] !== "resident") {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "Access denied."
    ]);
    exit;
}

$user_id = (int) $_SESSION["user_id"];

// GET: Display the resident's report history
if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $stmt = $conn->prepare("
        SELECT report_id, report_type, description, location,
               photo, status, admin_remarks, created_at
        FROM reports
        WHERE user_id = ?
        ORDER BY created_at DESC
    ");

    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $reports = [];

    while ($row = $result->fetch_assoc()) {
        $reports[] = $row;
    }

    echo json_encode([
        "success" => true,
        "reports" => $reports
    ]);

    $stmt->close();
    $conn->close();
    exit;
}

// POST: Submit a new report
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

$report_type = trim($_POST["report_type"] ?? "");
$description = trim($_POST["description"] ?? "");
$location = trim($_POST["location"] ?? "");

$allowed_types = [
    "Uncollected Garbage",
    "Illegal Dumping",
    "Overflowing Trash Bin",
    "Missed Collection",
    "Other Waste Concern"
];

if (
    !in_array($report_type, $allowed_types, true) ||
    $description === "" ||
    $location === "" ||
    strlen($location) > 255
) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please complete all required fields correctly."
    ]);
    exit;
}

if (strlen($description) > 5000) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Description is too long."
    ]);
    exit;
}

// Handle optional photo upload
$photo_path = null;

if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Photo upload failed."
        ]);
        exit;
    }

    $max_size = 5 * 1024 * 1024;

    if ($_FILES["photo"]["size"] > $max_size) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Photo must not exceed 5 MB."
        ]);
        exit;
    }

    $file_info = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $file_info->file($_FILES["photo"]["tmp_name"]);

    $allowed_images = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!isset($allowed_images[$mime_type])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Only JPG, PNG, and WEBP images are allowed."
        ]);
        exit;
    }

    $upload_directory = dirname(__DIR__) . "/uploads/reports/";

    if (!is_dir($upload_directory) || !is_writable($upload_directory)) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "The report upload folder is not available."
        ]);
        exit;
    }

    $filename = bin2hex(random_bytes(16)) . "." . $allowed_images[$mime_type];

    if (!move_uploaded_file(
        $_FILES["photo"]["tmp_name"],
        $upload_directory . $filename
    )) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Unable to save the uploaded photo."
        ]);
        exit;
    }

    $photo_path = "uploads/reports/" . $filename;
}

// Save report in MySQL
$stmt = $conn->prepare("
    INSERT INTO reports
    (user_id, report_type, description, location, photo)
    VALUES (?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "issss",
    $user_id,
    $report_type,
    $description,
    $location,
    $photo_path
);

if ($stmt->execute()) {

    echo json_encode([
        "success" => true,
        "message" => "Your report has been submitted successfully!",
        "report_id" => $stmt->insert_id
    ]);

} else {

    // Remove uploaded photo if database insertion fails
    if ($photo_path !== null) {
        $saved_file = dirname(__DIR__) . "/" . $photo_path;

        if (file_exists($saved_file)) {
            unlink($saved_file);
        }
    }

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save your report. Please try again."
    ]);
}

$stmt->close();
$conn->close();
?>
