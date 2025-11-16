<?php
/**
 * Application Configuration
 * Smart e-Procurement & Vendor Scoring System
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application settings
define('APP_NAME', 'Smart e-Procurement System');
define('APP_VERSION', '1.0.0');

// Base URL - Update this to match your installation
define('BASE_URL', 'http://localhost/eprocurement_system/public');

// Timezone
date_default_timezone_set('UTC');

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// User roles
define('ROLE_ADMIN', 'admin');
define('ROLE_VENDOR', 'vendor');

// Tender statuses
define('TENDER_DRAFT', 'draft');
define('TENDER_OPEN', 'open');
define('TENDER_CLOSED', 'closed');
define('TENDER_AWARDED', 'awarded');
define('TENDER_CANCELLED', 'cancelled');

// Bid statuses
define('BID_PENDING', 'pending');
define('BID_UNDER_REVIEW', 'under_review');
define('BID_ACCEPTED', 'accepted');
define('BID_REJECTED', 'rejected');

// Scoring weights (editable in admin panel)
define('SCORE_WEIGHT_PRICE', 40);
define('SCORE_WEIGHT_COMPLIANCE', 20);
define('SCORE_WEIGHT_QUALITY', 20);
define('SCORE_WEIGHT_DELIVERY', 20);

// MongoDB Configuration
define('MONGODB_HOST', getenv('MONGODB_HOST') ?: 'localhost');
define('MONGODB_PORT', getenv('MONGODB_PORT') ?: 27017);
define('MONGODB_DB', getenv('MONGODB_DB') ?: 'eprocure');
define('MONGODB_USER', getenv('MONGODB_USER') ?: '');
define('MONGODB_PASS', getenv('MONGODB_PASS') ?: '');

// File upload settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Pagination
define('ITEMS_PER_PAGE', 10);

// Include MongoDB connection
require_once __DIR__ . '/database.php';

?>
