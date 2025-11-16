<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_ADMIN);

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM drivers WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        redirectWithMessage(BASE_URL . '/admin/drivers.php', 'success', 'Driver deleted successfully');
    }
    $stmt->close();
}

// Get all drivers
$drivers = $conn->query("SELECT d.*, u.full_name, u.email, u.phone FROM drivers d JOIN users u ON d.user_id = u.id ORDER BY d.created_at DESC")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);

$pageTitle = 'Manage Drivers';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge"></i> Manage Drivers</h2>
    <a href="<?php echo BASE_URL; ?>/admin/driver-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Driver
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>License #</th>
                        <th>Experience</th>
                        <th>Rating</th>
                        <th>Total Trips</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($drivers)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">No drivers found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($drivers as $driver): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($driver['full_name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($driver['email']); ?></td>
                                <td><?php echo htmlspecialchars($driver['phone']); ?></td>
                                <td><?php echo htmlspecialchars($driver['license_number']); ?></td>
                                <td><?php echo $driver['experience_years']; ?> years</td>
                                <td><?php echo number_format($driver['rating'], 1); ?> ⭐</td>
                                <td><?php echo $driver['total_trips']; ?></td>
                                <td><?php echo getStatusBadge($driver['status']); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/admin/driver-edit.php?id=<?php echo $driver['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/admin/drivers.php?delete=<?php echo $driver['id']; ?>" class="btn btn-sm btn-danger confirm-delete">
                                        <i class="bi bi-trash"></i> Delete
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

