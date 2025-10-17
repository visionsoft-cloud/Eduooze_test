<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    // If not logged in, redirect to login page
    header("Location: login.php");
    exit();
}

// Optional: You can also restrict inactive sessions (auto logout)
$inactive = 1800; // 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $inactive) {
    // Session expired
    session_unset();
    session_destroy();
    header("Location: login.php?session=expired");
    exit();
}
$_SESSION['last_activity'] = time(); // Update activity time
?>
