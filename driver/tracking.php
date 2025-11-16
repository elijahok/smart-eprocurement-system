<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_DRIVER);

$conn = getDBConnection();
$userId = $_SESSION['user_id'];
$tripId = intval($_GET['trip'] ?? 0);

// Get driver ID
$stmt = $conn->prepare("SELECT id FROM drivers WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$driver = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$driver) {
    redirectWithMessage(BASE_URL . '/driver/dashboard.php', 'error', 'Driver profile not found');
}

$driverId = $driver['id'];

// Get trip details
$stmt = $conn->prepare("SELECT t.*, b.booking_number, b.pickup_location, b.delivery_location, b.produce_type, v.registration_number, v.make, v.model FROM trips t JOIN bookings b ON t.booking_id = b.id JOIN vehicles v ON t.vehicle_id = v.id WHERE t.id = ? AND t.driver_id = ?");
$stmt->bind_param("ii", $tripId, $driverId);
$stmt->execute();
$trip = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$trip) {
    redirectWithMessage(BASE_URL . '/driver/dashboard.php', 'error', 'Trip not found');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $latitude = floatval($_POST['latitude'] ?? 0);
    $longitude = floatval($_POST['longitude'] ?? 0);
    $locationName = sanitizeInput($_POST['location_name'] ?? '');
    
    if ($action === 'start_trip') {
        $stmt = $conn->prepare("UPDATE trips SET status = 'in_progress', actual_start_time = NOW() WHERE id = ?");
        $stmt->bind_param("i", $tripId);
        if ($stmt->execute()) {
            $success = 'Trip started successfully';
        } else {
            $error = 'Failed to start trip';
        }
        $stmt->close();
    } elseif ($action === 'update_location') {
        if ($latitude && $longitude) {
            // Update trip location
            $stmt = $conn->prepare("UPDATE trips SET current_location = ? WHERE id = ?");
            $stmt->bind_param("si", $locationName, $tripId);
            $stmt->execute();
            $stmt->close();
            
            // Add to tracking history
            $stmt = $conn->prepare("INSERT INTO tracking_history (trip_id, latitude, longitude, location_name) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("idds", $tripId, $latitude, $longitude, $locationName);
            $stmt->execute();
            $stmt->close();
            
            $success = 'Location updated successfully';
        } else {
            $error = 'Invalid location coordinates';
        }
    } elseif ($action === 'complete_trip') {
        $stmt = $conn->prepare("UPDATE trips SET status = 'completed', actual_end_time = NOW() WHERE id = ?");
        $stmt->bind_param("i", $tripId);
        if ($stmt->execute()) {
            // Update booking status
            $conn->query("UPDATE bookings SET status = 'delivered' WHERE id = {$trip['booking_id']}");
            // Update vehicle and driver status
            $conn->query("UPDATE vehicles SET status = 'available' WHERE id = {$trip['vehicle_id']}");
            $conn->query("UPDATE drivers SET status = 'available' WHERE id = $driverId");
            
            redirectWithMessage(BASE_URL . '/driver/dashboard.php', 'success', 'Trip completed successfully!');
        } else {
            $error = 'Failed to complete trip';
        }
        $stmt->close();
    }
    
    // Refresh trip data
    $stmt = $conn->prepare("SELECT * FROM trips WHERE id = ?");
    $stmt->bind_param("i", $tripId);
    $stmt->execute();
    $trip = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Get tracking history
$trackingHistory = $conn->query("SELECT * FROM tracking_history WHERE trip_id = $tripId ORDER BY timestamp DESC LIMIT 10")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);

$pageTitle = 'Trip Tracking';
include __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Trip Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Trip #:</strong> <?php echo htmlspecialchars($trip['trip_number']); ?></p>
                        <p><strong>Booking #:</strong> <?php echo htmlspecialchars($trip['booking_number']); ?></p>
                        <p><strong>Produce:</strong> <?php echo htmlspecialchars($trip['produce_type']); ?></p>
                        <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($trip['registration_number'] . ' - ' . $trip['make'] . ' ' . $trip['model']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Pickup:</strong> <?php echo htmlspecialchars($trip['pickup_location']); ?></p>
                        <p><strong>Delivery:</strong> <?php echo htmlspecialchars($trip['delivery_location']); ?></p>
                        <p><strong>Distance:</strong> <?php echo $trip['distance_km']; ?> km</p>
                        <p><strong>Status:</strong> <?php echo getStatusBadge($trip['status']); ?></p>
                    </div>
                </div>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Trip Actions</h5>
            </div>
            <div class="card-body">
                <?php if ($trip['status'] === 'scheduled'): ?>
                    <form method="POST" class="mb-3">
                        <input type="hidden" name="action" value="start_trip">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-play-circle"></i> Start Trip
                        </button>
                    </form>
                <?php elseif ($trip['status'] === 'in_progress'): ?>
                    <form method="POST" class="mb-3">
                        <input type="hidden" name="action" value="update_location">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <input type="number" step="0.000001" class="form-control" name="latitude" placeholder="Latitude" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="number" step="0.000001" class="form-control" name="longitude" placeholder="Longitude" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class="form-control" name="location_name" placeholder="Location name">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-geo-alt"></i> Update Location
                        </button>
                    </form>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="complete_trip">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <button type="submit" class="btn btn-success" onclick="return confirm('Mark trip as completed?')">
                            <i class="bi bi-check-circle"></i> Complete Trip
                        </button>
                    </form>
                <?php else: ?>
                    <p class="text-muted">Trip is <?php echo $trip['status']; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Location Updates</h5>
            </div>
            <div class="card-body">
                <?php if (empty($trackingHistory)): ?>
                    <p class="text-muted">No location updates yet</p>
                <?php else: ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($trackingHistory as $track): ?>
                            <li class="list-group-item">
                                <small class="text-muted"><?php echo formatDate($track['timestamp'], 'H:i:s'); ?></small><br>
                                <?php echo htmlspecialchars($track['location_name'] ?: $track['latitude'] . ', ' . $track['longitude']); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

