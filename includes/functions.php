<?php
/**
 * Utility Functions
 * 
 * Common functions used throughout the application
 */

/**
 * Sanitize input data
 * 
 * @param string $data Input data to sanitize
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Hash password securely
 * 
 * @param string $password Plain text password
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * Verify password
 * 
 * @param string $password Plain text password
 * @param string $hash Hashed password
 * @return bool True if password matches
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if user is logged in
 * 
 * @return bool True if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user has specific role
 * 
 * @param string $role Required role
 * @return bool True if user has the role
 */
function hasRole($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

/**
 * Require login - redirect to login if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit();
    }
}

/**
 * Require specific role - redirect if user doesn't have role
 * 
 * @param string $role Required role
 */
function requireRole($role) {
    requireLogin();
    if (!hasRole($role)) {
        header('Location: ' . BASE_URL . '/index.php?error=access_denied');
        exit();
    }
}

/**
 * Generate CSRF token
 * 
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * 
 * @param string $token Token to verify
 * @return bool True if token is valid
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Calculate trip cost
 * 
 * @param float $distance Distance in kilometers
 * @param string $vehicleType Type of vehicle
 * @param string $produceType Type of produce
 * @return float Total cost
 */
function calculateTripCost($distance, $vehicleType, $produceType = '') {
    $baseCost = 0;
    
    switch ($vehicleType) {
        case VEHICLE_PICKUP:
            $baseCost = COST_PER_KM_PICKUP;
            break;
        case VEHICLE_REFRIGERATED:
            $baseCost = COST_PER_KM_REFRIGERATED;
            break;
        case VEHICLE_LORRY:
            $baseCost = COST_PER_KM_LORRY;
            break;
        default:
            $baseCost = COST_PER_KM_PICKUP;
    }
    
    // Add premium for refrigerated produce
    if ($produceType === 'perishable' && $vehicleType !== VEHICLE_REFRIGERATED) {
        $baseCost *= 1.2; // 20% premium
    }
    
    return $baseCost * $distance;
}

/**
 * Format currency
 * 
 * @param float $amount Amount to format
 * @return string Formatted currency string
 */
function formatCurrency($amount) {
    return 'KES ' . number_format($amount, 2);
}

/**
 * Format date
 * 
 * @param string $date Date string
 * @param string $format Date format
 * @return string Formatted date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    return date($format, strtotime($date));
}

/**
 * Get status badge HTML
 * 
 * @param string $status Status value
 * @return string HTML badge
 */
function getStatusBadge($status) {
    $badges = [
        STATUS_PENDING => '<span class="badge bg-warning">Pending</span>',
        STATUS_ASSIGNED => '<span class="badge bg-info">Assigned</span>',
        STATUS_IN_TRANSIT => '<span class="badge bg-primary">In Transit</span>',
        STATUS_DELIVERED => '<span class="badge bg-success">Delivered</span>',
        STATUS_CANCELLED => '<span class="badge bg-danger">Cancelled</span>',
        PAYMENT_PENDING => '<span class="badge bg-warning">Pending</span>',
        PAYMENT_PAID => '<span class="badge bg-success">Paid</span>',
        PAYMENT_OVERDUE => '<span class="badge bg-danger">Overdue</span>',
    ];
    
    return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
}

/**
 * Redirect with message
 * 
 * @param string $url URL to redirect to
 * @param string $type Message type (success, error, info)
 * @param string $message Message to display
 */
function redirectWithMessage($url, $type, $message) {
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type'] = $type;
    header('Location: ' . $url);
    exit();
}

/**
 * Get and clear flash message
 * 
 * @return array|null Flash message array or null
 */
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $message = [
            'type' => $_SESSION['flash_type'] ?? 'info',
            'text' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
        return $message;
    }
    return null;
}

/**
 * Validate email
 * 
 * @param string $email Email address
 * @return bool True if valid
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (Kenyan format)
 * 
 * @param string $phone Phone number
 * @return bool True if valid
 */
function isValidPhone($phone) {
    // Remove spaces and dashes
    $phone = preg_replace('/[\s\-]/', '', $phone);
    // Check if it's a valid Kenyan phone number
    return preg_match('/^(?:\+254|0)[17]\d{8}$/', $phone);
}

/**
 * Generate random string
 * 
 * @param int $length Length of string
 * @return string Random string
 */
function generateRandomString($length = 10) {
    return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
}

?>

