<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_DRIVER);

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Get driver ID
$stmt = $conn->prepare("SELECT id FROM drivers WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$driver = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$driver) {
    redirectWithMessage(BASE_URL . '/index.php', 'error', 'Driver profile not found');
}

$driverId = $driver['id'];

// Get driver statistics
$stats = [
    'total_trips' => 0,
    'active_trips' => 0,
    'completed_trips' => 0,
    'rating' => 0
];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM trips WHERE driver_id = ?");
$stmt->bind_param("i", $driverId);
$stmt->execute();
$stats['total_trips'] = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM trips WHERE driver_id = ? AND status = 'in_progress'");
$stmt->bind_param("i", $driverId);
$stmt->execute();
$stats['active_trips'] = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM trips WHERE driver_id = ? AND status = 'completed'");
$stmt->bind_param("i", $driverId);
$stmt->execute();
$stats['completed_trips'] = $stmt->get_result()->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT rating FROM drivers WHERE id = ?");
$stmt->bind_param("i", $driverId);
$stmt->execute();
$driverData = $stmt->get_result()->fetch_assoc();
$stats['rating'] = $driverData['rating'] ?? 0;
$stmt->close();

// Get active trips
$stmt = $conn->prepare("SELECT t.*, b.booking_number, b.pickup_location, b.delivery_location, b.produce_type, v.registration_number FROM trips t JOIN bookings b ON t.booking_id = b.id JOIN vehicles v ON t.vehicle_id = v.id WHERE t.driver_id = ? AND t.status IN ('scheduled', 'in_progress') ORDER BY t.created_at DESC");
$stmt->bind_param("i", $driverId);
$stmt->execute();
$activeTrips = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

closeDBConnection($conn);

$pageTitle = 'Driver Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Driver Dashboard</h2>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Trips</h6>
                <h2 class="card-title"><?php echo $stats['total_trips']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Active Trips</h6>
                <h2 class="card-title"><?php echo $stats['active_trips']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Completed</h6>
                <h2 class="card-title"><?php echo $stats['completed_trips']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Rating</h6>
                <h2 class="card-title"><?php echo number_format($stats['rating'], 1); ?> ⭐</h2>
            </div>
        </div>
    </div>
</div>

<!-- Active Trips -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Active Trips</h5>
    </div>
    <div class="card-body">
        <?php if (empty($activeTrips)): ?>
            <p class="text-muted">No active trips assigned</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Trip #</th>
                            <th>Booking #</th>
                            <th>Produce</th>
                            <th>Pickup</th>
                            <th>Delivery</th>
                            <th>Vehicle</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activeTrips as $trip): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($trip['trip_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($trip['booking_number']); ?></td>
                                <td><?php echo htmlspecialchars($trip['produce_type']); ?></td>
                                <td><?php echo htmlspecialchars($trip['pickup_location']); ?></td>
                                <td><?php echo htmlspecialchars($trip['delivery_location']); ?></td>
                                <td><?php echo htmlspecialchars($trip['registration_number']); ?></td>
                                <td><?php echo getStatusBadge($trip['status']); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/driver/tracking.php?trip=<?php echo $trip['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-geo-alt"></i> Manage
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

