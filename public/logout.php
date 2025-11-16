<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Log audit if user is logged in
if (isLoggedIn()) {
    logAudit('logout', ['email' => $_SESSION['email'] ?? '']);
}

// Destroy session
session_destroy();

// Redirect to login
header('Location: ' . BASE_URL . '/login.php?message=logged_out');
exit();
?>

