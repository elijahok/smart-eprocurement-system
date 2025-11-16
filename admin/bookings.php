<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_ADMIN);

$conn = getDBConnection();

// Get all bookings
$bookings = $conn->query("SELECT b.*, u.full_name as farmer_name, t.trip_number, t.status as trip_status, v.registration_number, d.user_id as driver_user_id, u2.full_name as driver_name FROM bookings b LEFT JOIN users u ON b.farmer_id = u.id LEFT JOIN trips t ON b.id = t.booking_id LEFT JOIN vehicles v ON t.vehicle_id = v.id LEFT JOIN drivers d ON t.driver_id = d.id LEFT JOIN users u2 ON d.user_id = u2.id ORDER BY b.created_at DESC")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);

$pageTitle = 'Manage Bookings';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-list-ul"></i> Manage Bookings</h2>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Farmer</th>
                        <th>Produce</th>
                        <th>Pickup</th>
                        <th>Delivery</th>
                        <th>Distance</th>
                        <th>Pickup Date</th>
                        <th>Status</th>
                        <th>Driver</th>
                        <th>Vehicle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">No bookings found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($booking['booking_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($booking['farmer_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['produce_type']); ?></td>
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
                                    <?php if ($booking['status'] === 'pending'): ?>
                                        <a href="<?php echo BASE_URL; ?>/admin/assign-booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-primary">
                                            <i class="bi bi-check-circle"></i> Assign
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo BASE_URL; ?>/admin/booking-details.php?id=<?php echo $booking['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

