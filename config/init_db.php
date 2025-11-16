<?php
/**
 * Database Initialization Script
 * 
 * Run this file once to initialize the MongoDB database
 * Creates collections, indexes, and default admin user
 * 
 * Access: http://your-domain/config/init_db.php
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Security: Only allow in development or with proper authentication
$allowed = false;

// Check if running from command line
if (php_sapi_name() === 'cli') {
    $allowed = true;
}

// Check for secret key in URL (change this in production)
$secretKey = $_GET['key'] ?? '';
if ($secretKey === 'init_2024_secure') {
    $allowed = true;
}

// Check if already initialized
try {
    $users = getCollection('users');
    $adminExists = $users->countDocuments(['role' => ROLE_ADMIN]) > 0;
    
    if ($adminExists && !$allowed) {
        die('Database already initialized. To re-initialize, use: ?key=init_2024_secure');
    }
} catch (Exception $e) {
    // Database not connected, allow initialization
    $allowed = true;
}

if (!$allowed) {
    die('Access denied. Use secret key: ?key=init_2024_secure');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Initialization</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4>Database Initialization</h4>
            </div>
            <div class="card-body">
                <?php
                $errors = [];
                $success = [];
                
                try {
                    // Test MongoDB connection
                    $db = getMongoDB();
                    $success[] = 'MongoDB connection successful';
                    
                    // Create indexes
                    if (createIndexes()) {
                        $success[] = 'Indexes created successfully';
                    } else {
                        $errors[] = 'Failed to create some indexes';
                    }
                    
                    // Create default admin user
                    $users = getCollection('users');
                    $adminExists = $users->countDocuments(['email' => 'admin@example.com']);
                    
                    if (!$adminExists) {
                        $adminUser = [
                            'email' => 'admin@example.com',
                            'password_hash' => hashPassword('Admin@123'),
                            'full_name' => 'System Administrator',
                            'role' => ROLE_ADMIN,
                            'status' => 'active',
                            'created_at' => new MongoDB\BSON\UTCDateTime(),
                            'updated_at' => new MongoDB\BSON\UTCDateTime()
                        ];
                        
                        $result = $users->insertOne($adminUser);
                        if ($result->getInsertedCount() > 0) {
                            $success[] = 'Default admin user created';
                            $success[] = 'Email: admin@example.com';
                            $success[] = 'Password: Admin@123';
                            $success[] = '<strong>Please change the password after first login!</strong>';
                        } else {
                            $errors[] = 'Failed to create admin user';
                        }
                    } else {
                        $success[] = 'Admin user already exists';
                    }
                    
                    // Verify collections exist
                    $collections = ['users', 'vendor_profiles', 'tenders', 'bids', 'scores', 'audit_log'];
                    foreach ($collections as $collectionName) {
                        try {
                            $collection = getCollection($collectionName);
                            $count = $collection->countDocuments();
                            $success[] = "Collection '$collectionName' exists ($count documents)";
                        } catch (Exception $e) {
                            $errors[] = "Collection '$collectionName' error: " . $e->getMessage();
                        }
                    }
                    
                } catch (Exception $e) {
                    $errors[] = 'Database error: ' . $e->getMessage();
                }
                
                // Display results
                if (!empty($success)) {
                    echo '<div class="alert alert-success"><h5>Success:</h5><ul class="mb-0">';
                    foreach ($success as $msg) {
                        echo '<li>' . htmlspecialchars($msg) . '</li>';
                    }
                    echo '</ul></div>';
                }
                
                if (!empty($errors)) {
                    echo '<div class="alert alert-danger"><h5>Errors:</h5><ul class="mb-0">';
                    foreach ($errors as $msg) {
                        echo '<li>' . htmlspecialchars($msg) . '</li>';
                    }
                    echo '</ul></div>';
                }
                
                if (empty($errors)) {
                    echo '<div class="alert alert-info">';
                    echo '<h5>Next Steps:</h5>';
                    echo '<ol>';
                    echo '<li>Change the default admin password after first login</li>';
                    echo '<li>Update BASE_URL in config/config.php if needed</li>';
                    echo '<li>Configure MongoDB credentials in config/database.php</li>';
                    echo '<li>Start using the system!</li>';
                    echo '</ol>';
                    echo '<a href="' . BASE_URL . '/login.php" class="btn btn-primary">Go to Login</a>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>

