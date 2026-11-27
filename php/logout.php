<?php
session_start();

require_once "db_connect.php";

// Record logout activity before destroying the session
if (isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];
    $activity = "Logged out";

    $log = $conn->prepare(
        "INSERT INTO activity_logs (user_id, activity) VALUES (?, ?)"
    );

    $log->bind_param("is", $user_id, $activity);
    $log->execute();
    $log->close();
}

// Close database connection
$conn->close();

// Clear all session data
$_SESSION = [];

// Destroy session
session_destroy();

// Redirect to login page
header("Location: ../login.html");
exit;
?>
