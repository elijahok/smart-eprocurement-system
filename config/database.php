<?php
/**
 * MongoDB Database Connection
 * 
 * This file handles MongoDB connection using the MongoDB PHP Library
 * Requires: composer require mongodb/mongodb
 * Or use the legacy MongoDB extension
 */

use MongoDB\Client;
use MongoDB\Driver\Manager;

/**
 * Get MongoDB connection
 * 
 * @return MongoDB\Database
 */
function getMongoDB() {
    static $db = null;
    
    if ($db === null) {
        try {
            // Build connection string
            $connectionString = 'mongodb://';
            
            if (!empty(MONGODB_USER) && !empty(MONGODB_PASS)) {
                $connectionString .= MONGODB_USER . ':' . MONGODB_PASS . '@';
            }
            
            $connectionString .= MONGODB_HOST . ':' . MONGODB_PORT;
            
            // Try using MongoDB PHP Library (composer)
            if (class_exists('MongoDB\Client')) {
                $client = new Client($connectionString);
                $db = $client->selectDatabase(MONGODB_DB);
            }
            // Fallback to legacy MongoDB extension
            elseif (class_exists('MongoDB')) {
                $mongo = new MongoDB(new MongoClient($connectionString));
                $db = $mongo->selectDB(MONGODB_DB);
            }
            // Fallback to legacy Mongo extension
            elseif (class_exists('MongoClient')) {
                $mongo = new MongoClient($connectionString);
                $db = $mongo->selectDB(MONGODB_DB);
            }
            else {
                throw new Exception('MongoDB extension or library not found. Please install mongodb/mongodb via Composer or enable the MongoDB extension.');
            }
        } catch (Exception $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    
    return $db;
}

/**
 * Get a MongoDB collection
 * 
 * @param string $collectionName
 * @return MongoDB\Collection|MongoCollection
 */
function getCollection($collectionName) {
    $db = getMongoDB();
    
    // MongoDB PHP Library
    if (method_exists($db, 'selectCollection')) {
        return $db->selectCollection($collectionName);
    }
    // Legacy extensions
    elseif (method_exists($db, 'selectCollection')) {
        return $db->selectCollection($collectionName);
    }
    else {
        return $db->$collectionName;
    }
}

/**
 * Create indexes for collections (run once during setup)
 */
function createIndexes() {
    try {
        $db = getMongoDB();
        
        // Users collection indexes
        $users = getCollection('users');
        $users->createIndex(['email' => 1], ['unique' => true]);
        $users->createIndex(['role' => 1]);
        
        // Vendor profiles indexes
        $vendorProfiles = getCollection('vendor_profiles');
        $vendorProfiles->createIndex(['user_id' => 1], ['unique' => true]);
        $vendorProfiles->createIndex(['company_name' => 1]);
        
        // Tenders indexes
        $tenders = getCollection('tenders');
        $tenders->createIndex(['status' => 1]);
        $tenders->createIndex(['deadline' => 1]);
        $tenders->createIndex(['created_at' => -1]);
        
        // Bids indexes
        $bids = getCollection('bids');
        $bids->createIndex(['tender_id' => 1, 'vendor_id' => 1], ['unique' => true]);
        $bids->createIndex(['tender_id' => 1]);
        $bids->createIndex(['vendor_id' => 1]);
        $bids->createIndex(['status' => 1]);
        
        // Scores indexes
        $scores = getCollection('scores');
        $scores->createIndex(['bid_id' => 1], ['unique' => true]);
        
        // Audit log indexes
        $auditLog = getCollection('audit_log');
        $auditLog->createIndex(['user_id' => 1]);
        $auditLog->createIndex(['created_at' => -1]);
        $auditLog->createIndex(['action' => 1]);
        
        return true;
    } catch (Exception $e) {
        error_log('Index creation failed: ' . $e->getMessage());
        return false;
    }
}

?>
