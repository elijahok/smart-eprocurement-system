<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_FARMER);

$conn = getDBConnection();
$userId = $_SESSION['user_id'];

// Get all bookings for this farmer
$stmt = $conn->prepare("SELECT b.*, t.id as trip_id, t.status as trip_status, t.trip_number, v.registration_number, d.user_id as driver_user_id, u.full_name as driver_name, bill.total_amount, bill.payment_status FROM bookings b LEFT JOIN trips t ON b.id = t.booking_id LEFT JOIN vehicles v ON t.vehicle_id = v.id LEFT JOIN drivers d ON t.driver_id = d.id LEFT JOIN users u ON d.user_id = u.id LEFT JOIN billing bill ON b.id = bill.booking_id WHERE b.farmer_id = ? ORDER BY b.created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

closeDBConnection($conn);

$pageTitle = 'My Bookings';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-list-ul"></i> My Bookings</h2>
    <a href="<?php echo BASE_URL; ?>/farmer/booking.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> New Booking
    </a>
</div>

<div class="card">
    <div class="card-body">
        <?php if (empty($bookings)): ?>
            <p class="text-muted text-center py-5">No bookings found. <a href="<?php echo BASE_URL; ?>/farmer/booking.php">Create your first booking</a></p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Booking #</th>
                            <th>Produce</th>
                            <th>Pickup</th>
                            <th>Delivery</th>
                            <th>Distance</th>
                            <th>Pickup Date</th>
                            <th>Status</th>
                            <th>Driver</th>
                            <th>Vehicle</th>
                            <th>Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($booking['booking_number']); ?></strong></td>
                                <td>
                                    <?php echo htmlspecialchars($booking['produce_type']); ?>
                                    <?php if ($booking['weight_kg']): ?>
                                        <br><small class="text-muted"><?php echo $booking['weight_kg']; ?> kg</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($booking['pickup_location']); ?></td>
                                <td><?php echo htmlspecialchars($booking['delivery_location']); ?></td>
                                <td><?php echo $booking['distance_km']; ?> km</td>
                                <td><?php echo formatDate($booking['pickup_date'], 'Y-m-d H:i'); ?></td>
                                <td><?php echo getStatusBadge($booking['status']); ?></td>
                                <td>
                                    <?php if ($booking['driver_name']): ?>
                                        <?php echo htmlspecialchars($booking['driver_name']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Not assigned</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($booking['registration_number']): ?>
                                        <?php echo htmlspecialchars($booking['registration_number']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($booking['total_amount']): ?>
                                        <?php echo formatCurrency($booking['total_amount']); ?>
                                        <br><?php echo getStatusBadge($booking['payment_status']); ?>
                                    <?php else: ?>
                                        <span class="text-muted">Pending</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/farmer/booking-details.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <?php if ($booking['trip_id'] && $booking['trip_status'] === 'in_progress'): ?>
                                        <a href="<?php echo BASE_URL; ?>/farmer/tracking.php?trip=<?php echo $booking['trip_id']; ?>" class="btn btn-sm btn-success">
                                            <i class="bi bi-geo-alt"></i> Track
                                        </a>
                                    <?php endif; ?>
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

