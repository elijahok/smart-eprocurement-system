<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_ADMIN);

$conn = getDBConnection();

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM vehicles WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        redirectWithMessage(BASE_URL . '/admin/vehicles.php', 'success', 'Vehicle deleted successfully');
    }
    $stmt->close();
}

// Get all vehicles
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);

$pageTitle = 'Manage Vehicles';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-truck"></i> Manage Vehicles</h2>
    <a href="<?php echo BASE_URL; ?>/admin/vehicle-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Vehicle
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Registration #</th>
                        <th>Type</th>
                        <th>Make & Model</th>
                        <th>Year</th>
                        <th>Capacity (kg)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($vehicles)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No vehicles found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($vehicles as $vehicle): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($vehicle['registration_number']); ?></strong></td>
                                <td><?php echo ucfirst(str_replace('_', ' ', $vehicle['vehicle_type'])); ?></td>
                                <td><?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?></td>
                                <td><?php echo $vehicle['year']; ?></td>
                                <td><?php echo $vehicle['capacity_kg']; ?></td>
                                <td><?php echo getStatusBadge($vehicle['status']); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/admin/vehicle-edit.php?id=<?php echo $vehicle['id']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/admin/vehicles.php?delete=<?php echo $vehicle['id']; ?>" class="btn btn-sm btn-danger confirm-delete">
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

