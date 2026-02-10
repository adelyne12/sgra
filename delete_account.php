<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Load database connection (make sure this file exists)
require_once __DIR__ . '/conn.php';

$username = $_SESSION['username'];

// Prepare and execute delete query
$stmt = $conn->prepare("DELETE FROM users WHERE username = ?");
$stmt->bind_param("s", $username);

if ($stmt->execute()) {
    // Clean up session and redirect
    $stmt->close();
    session_unset();
    session_destroy();
    header("Location: register.php?message=Account+deleted+successfully.");
    exit;
} else {
    echo "Error deleting account: " . $conn->error;
}

$conn->close();
?>
