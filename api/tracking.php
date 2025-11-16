<?php
/**
 * Tracking API
 * Handles real-time tracking updates
 */

header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$method = $_SERVER['REQUEST_METHOD'];
$response = ['success' => false, 'message' => ''];

if ($method === 'POST') {
    $tripId = intval($_POST['trip_id'] ?? 0);
    $status = sanitizeInput($_POST['status'] ?? '');
    $latitude = floatval($_POST['latitude'] ?? 0);
    $longitude = floatval($_POST['longitude'] ?? 0);
    $locationName = sanitizeInput($_POST['location_name'] ?? '');
    
    if (!$tripId) {
        $response['message'] = 'Trip ID is required';
        echo json_encode($response);
        exit();
    }
    
    $conn = getDBConnection();
    
    // Verify user has access to this trip
    if (hasRole(ROLE_DRIVER)) {
        $stmt = $conn->prepare("SELECT d.id FROM drivers d JOIN trips t ON d.id = t.driver_id WHERE t.id = ? AND d.user_id = ?");
        $stmt->bind_param("ii", $tripId, $_SESSION['user_id']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $response['message'] = 'Access denied';
            echo json_encode($response);
            exit();
        }
        $stmt->close();
    }
    
    if ($status) {
        $stmt = $conn->prepare("UPDATE trips SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $tripId);
        if ($stmt->execute()) {
            $response['success'] = true;
            $response['message'] = 'Status updated successfully';
        } else {
            $response['message'] = 'Failed to update status';
        }
        $stmt->close();
    }
    
    if ($latitude && $longitude) {
        $stmt = $conn->prepare("UPDATE trips SET current_location = ? WHERE id = ?");
        $location = $locationName ?: "$latitude, $longitude";
        $stmt->bind_param("si", $location, $tripId);
        $stmt->execute();
        $stmt->close();
        
        // Add to tracking history
        $stmt = $conn->prepare("INSERT INTO tracking_history (trip_id, latitude, longitude, location_name) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("idds", $tripId, $latitude, $longitude, $locationName);
        $stmt->execute();
        $stmt->close();
        
        $response['success'] = true;
        $response['message'] = 'Location updated successfully';
    }
    
    closeDBConnection($conn);
} elseif ($method === 'GET') {
    $tripId = intval($_GET['trip_id'] ?? 0);
    
    if (!$tripId) {
        $response['message'] = 'Trip ID is required';
        echo json_encode($response);
        exit();
    }
    
    $conn = getDBConnection();
    
    // Get trip current location
    $stmt = $conn->prepare("SELECT current_location, status FROM trips WHERE id = ?");
    $stmt->bind_param("i", $tripId);
    $stmt->execute();
    $trip = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    // Get recent tracking history
    $history = $conn->query("SELECT * FROM tracking_history WHERE trip_id = $tripId ORDER BY timestamp DESC LIMIT 20")->fetch_all(MYSQLI_ASSOC);
    
    $response['success'] = true;
    $response['data'] = [
        'current_location' => $trip['current_location'] ?? '',
        'status' => $trip['status'] ?? '',
        'history' => $history
    ];
    
    closeDBConnection($conn);
}

echo json_encode($response);
?>

