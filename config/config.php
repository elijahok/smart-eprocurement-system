<?php
/**
 * General Configuration File
 * 
 * This file contains general application settings
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Smart Transport Management System');
define('APP_VERSION', '1.0.0');
define('BASE_URL', 'http://localhost/smart-eprocurement-system');

// Timezone
date_default_timezone_set('Africa/Nairobi');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_FARMER', 'farmer');
define('ROLE_DRIVER', 'driver');
define('ROLE_CUSTOMER', 'customer');
define('ROLE_LOADER', 'loader');

// Booking statuses
define('STATUS_PENDING', 'pending');
define('STATUS_ASSIGNED', 'assigned');
define('STATUS_IN_TRANSIT', 'in_transit');
define('STATUS_DELIVERED', 'delivered');
define('STATUS_CANCELLED', 'cancelled');

// Payment statuses
define('PAYMENT_PENDING', 'pending');
define('PAYMENT_PAID', 'paid');
define('PAYMENT_OVERDUE', 'overdue');

// Vehicle types
define('VEHICLE_PICKUP', 'pickup');
define('VEHICLE_REFRIGERATED', 'refrigerated_truck');
define('VEHICLE_LORRY', 'lorry');

// Cost per kilometer (can be configured per vehicle type)
define('COST_PER_KM_PICKUP', 50);
define('COST_PER_KM_REFRIGERATED', 80);
define('COST_PER_KM_LORRY', 100);

// File upload settings
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Pagination
define('ITEMS_PER_PAGE', 10);

// Include database configuration
require_once __DIR__ . '/database.php';

?>

