<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_FARMER);

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Get farmer statistics
$stats = [
    'total_bookings' => 0,
    'pending_bookings' => 0,
    'in_transit' => 0,
    'delivered' => 0,
    'total_spent' => 0
];

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE farmer_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['total_bookings'] = $result->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE farmer_id = ? AND status = 'pending'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['pending_bookings'] = $result->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE farmer_id = ? AND status = 'in_transit'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['in_transit'] = $result->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) as total FROM bookings WHERE farmer_id = ? AND status = 'delivered'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['delivered'] = $result->fetch_assoc()['total'];
$stmt->close();

$stmt = $conn->prepare("SELECT COALESCE(SUM(total_amount), 0) as total FROM billing WHERE customer_id = ? AND payment_status = 'paid'");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stats['total_spent'] = $result->fetch_assoc()['total'];
$stmt->close();

// Get recent bookings
$stmt = $conn->prepare("SELECT b.*, t.status as trip_status FROM bookings b LEFT JOIN trips t ON b.id = t.booking_id WHERE b.farmer_id = ? ORDER BY b.created_at DESC LIMIT 5");
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentBookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

closeDBConnection($conn);

$pageTitle = 'Farmer Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
    <a href="<?php echo BASE_URL; ?>/farmer/booking.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Booking
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Bookings</h6>
                <h2 class="card-title"><?php echo $stats['total_bookings']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Pending</h6>
                <h2 class="card-title"><?php echo $stats['pending_bookings']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">In Transit</h6>
                <h2 class="card-title"><?php echo $stats['in_transit']; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Spent</h6>
                <h2 class="card-title"><?php echo formatCurrency($stats['total_spent']); ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-ul"></i> Recent Bookings</h5>
    </div>
    <div class="card-body">
        <?php if (empty($recentBookings)): ?>
            <p class="text-muted">No bookings yet. <a href="<?php echo BASE_URL; ?>/farmer/booking.php">Create your first booking</a></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Booking #</th>
                            <th>Produce Type</th>
                            <th>Pickup Location</th>
                            <th>Delivery Location</th>
                            <th>Pickup Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentBookings as $booking): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['booking_number']); ?></td>
                                <td><?php echo htmlspecialchars($booking['produce_type']); ?></td>
                                <td><?php echo htmlspecialchars($booking['pickup_location']); ?></td>
                                <td><?php echo htmlspecialchars($booking['delivery_location']); ?></td>
                                <td><?php echo formatDate($booking['pickup_date'], 'Y-m-d'); ?></td>
                                <td><?php echo getStatusBadge($booking['status']); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/farmer/bookings.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-3">
                <a href="<?php echo BASE_URL; ?>/farmer/bookings.php" class="btn btn-outline-primary">View All Bookings</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

