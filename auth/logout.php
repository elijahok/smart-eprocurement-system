<?php
require_once __DIR__ . '/../config/config.php';

// Destroy session
session_destroy();

// Redirect to login
header('Location: ' . BASE_URL . '/auth/login.php?message=logged_out');
exit();
?>

