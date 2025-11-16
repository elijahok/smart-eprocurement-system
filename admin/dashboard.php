<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_ADMIN);

$conn = getDBConnection();

// Get statistics
$stats = [
    'total_users' => 0,
    'total_bookings' => 0,
    'pending_bookings' => 0,
    'active_trips' => 0,
    'total_vehicles' => 0,
    'available_vehicles' => 0,
    'total_drivers' => 0,
    'available_drivers' => 0,
    'total_revenue' => 0
];

$result = $conn->query("SELECT COUNT(*) as total FROM users WHERE role != 'admin'");
$stats['total_users'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM bookings");
$stats['total_bookings'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'");
$stats['pending_bookings'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM trips WHERE status = 'in_progress'");
$stats['active_trips'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM vehicles");
$stats['total_vehicles'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM vehicles WHERE status = 'available'");
$stats['available_vehicles'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM drivers");
$stats['total_drivers'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM drivers WHERE status = 'available'");
$stats['available_drivers'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COALESCE(SUM(total_amount), 0) as total FROM billing WHERE payment_status = 'paid'");
$stats['total_revenue'] = $result->fetch_assoc()['total'];

// Get pending bookings
$pendingBookings = $conn->query("SELECT b.*, u.full_name as farmer_name FROM bookings b JOIN users u ON b.farmer_id = u.id WHERE b.status = 'pending' ORDER BY b.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Users</h6>
                <h2 class="card-title"><?php echo $stats['total_users']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Bookings</h6>
                <h2 class="card-title"><?php echo $stats['total_bookings']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Pending Bookings</h6>
                <h2 class="card-title"><?php echo $stats['pending_bookings']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Active Trips</h6>
                <h2 class="card-title"><?php echo $stats['active_trips']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-secondary text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Vehicles</h6>
                <h2 class="card-title"><?php echo $stats['total_vehicles']; ?></h2>
                <small>Available: <?php echo $stats['available_vehicles']; ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-dark text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Drivers</h6>
                <h2 class="card-title"><?php echo $stats['total_drivers']; ?></h2>
                <small>Available: <?php echo $stats['available_drivers']; ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Revenue</h6>
                <h2 class="card-title"><?php echo formatCurrency($stats['total_revenue']); ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="<?php echo BASE_URL; ?>/admin/bookings.php" class="btn btn-primary me-2">
                    <i class="bi bi-list-ul"></i> Manage Bookings
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/vehicles.php" class="btn btn-info me-2">
                    <i class="bi bi-truck"></i> Manage Vehicles
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/drivers.php" class="btn btn-warning me-2">
                    <i class="bi bi-person-badge"></i> Manage Drivers
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/users.php" class="btn btn-secondary me-2">
                    <i class="bi bi-people"></i> Manage Users
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Pending Bookings -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Pending Bookings</h5>
    </div>
    <div class="card-body">
        <?php if (empty($pendingBookings)): ?>
            <p class="text-muted">No pending bookings</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Booking #</th>
                            <th>Farmer</th>
                            <th>Produce</th>
                            <th>Pickup Location</th>
                            <th>Delivery Location</th>
                            <th>Pickup Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingBookings as $booking): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($booking['booking_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($booking['farmer_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['produce_type']); ?></td>
                                <td><?php echo htmlspecialchars($booking['pickup_location']); ?></td>
                                <td><?php echo htmlspecialchars($booking['delivery_location']); ?></td>
                                <td><?php echo formatDate($booking['pickup_date'], 'Y-m-d H:i'); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/admin/assign-booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-check-circle"></i> Assign
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-3">
                <a href="<?php echo BASE_URL; ?>/admin/bookings.php" class="btn btn-outline-primary">View All Bookings</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

