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
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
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
        header('Location: ' . BASE_URL . '/login.php');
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
 * Format currency
 * 
 * @param float $amount Amount to format
 * @param string $currency Currency symbol
 * @return string Formatted currency string
 */
function formatCurrency($amount, $currency = 'KES') {
    return $currency . ' ' . number_format($amount, 2);
}

/**
 * Format date
 * 
 * @param mixed $date Date (MongoDB date, timestamp, or string)
 * @param string $format Date format
 * @return string Formatted date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    if ($date instanceof MongoDB\BSON\UTCDateTime) {
        $date = $date->toDateTime();
    } elseif (is_array($date) && isset($date['$date'])) {
        $date = new DateTime('@' . ($date['$date'] / 1000));
    } elseif (is_numeric($date)) {
        $date = new DateTime('@' . $date);
    } else {
        $date = new DateTime($date);
    }
    
    if ($date instanceof DateTime) {
        return $date->format($format);
    }
    
    return date($format, strtotime($date));
}

/**
 * Get status badge HTML
 * 
 * @param string $status Status value
 * @param string $type Type of status (tender, bid, etc.)
 * @return string HTML badge
 */
function getStatusBadge($status, $type = 'default') {
    $badges = [
        'tender' => [
            TENDER_DRAFT => '<span class="badge bg-secondary">Draft</span>',
            TENDER_OPEN => '<span class="badge bg-success">Open</span>',
            TENDER_CLOSED => '<span class="badge bg-warning">Closed</span>',
            TENDER_AWARDED => '<span class="badge bg-primary">Awarded</span>',
            TENDER_CANCELLED => '<span class="badge bg-danger">Cancelled</span>',
        ],
        'bid' => [
            BID_PENDING => '<span class="badge bg-warning">Pending</span>',
            BID_UNDER_REVIEW => '<span class="badge bg-info">Under Review</span>',
            BID_ACCEPTED => '<span class="badge bg-success">Accepted</span>',
            BID_REJECTED => '<span class="badge bg-danger">Rejected</span>',
        ],
        'default' => [
            'active' => '<span class="badge bg-success">Active</span>',
            'inactive' => '<span class="badge bg-secondary">Inactive</span>',
        ]
    ];
    
    $typeBadges = $badges[$type] ?? $badges['default'];
    return $typeBadges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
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
 * Log audit action
 * 
 * @param string $action Action performed
 * @param array $details Additional details
 * @param string|null $userId User ID (defaults to current user)
 */
function logAudit($action, $details = [], $userId = null) {
    try {
        $auditLog = getCollection('audit_log');
        $userId = $userId ?? $_SESSION['user_id'] ?? null;
        
        $logEntry = [
            'user_id' => $userId,
            'action' => $action,
            'details' => $details,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        $auditLog->insertOne($logEntry);
    } catch (Exception $e) {
        error_log('Audit logging failed: ' . $e->getMessage());
    }
}

/**
 * Calculate weighted score
 * 
 * @param float $priceScore Price score (0-100)
 * @param float $complianceScore Compliance score (0-100)
 * @param float $qualityScore Quality score (0-100)
 * @param float $deliveryScore Delivery score (0-100)
 * @return float Total weighted score
 */
function calculateWeightedScore($priceScore, $complianceScore, $qualityScore, $deliveryScore) {
    $total = (
        ($priceScore * SCORE_WEIGHT_PRICE / 100) +
        ($complianceScore * SCORE_WEIGHT_COMPLIANCE / 100) +
        ($qualityScore * SCORE_WEIGHT_QUALITY / 100) +
        ($deliveryScore * SCORE_WEIGHT_DELIVERY / 100)
    );
    
    return round($total, 2);
}

/**
 * Convert MongoDB document to array
 * 
 * @param mixed $document MongoDB document
 * @return array Array representation
 */
function mongoToArray($document) {
    if ($document instanceof MongoDB\Model\BSONDocument) {
        return $document->toArray();
    } elseif (is_array($document)) {
        return $document;
    } else {
        return (array) $document;
    }
}

/**
 * Get MongoDB ObjectId from string or ObjectId
 * 
 * @param mixed $id ID value
 * @return MongoDB\BSON\ObjectId
 */
function getObjectId($id) {
    if ($id instanceof MongoDB\BSON\ObjectId) {
        return $id;
    }
    try {
        return new MongoDB\BSON\ObjectId($id);
    } catch (Exception $e) {
        return null;
    }
}

?>
