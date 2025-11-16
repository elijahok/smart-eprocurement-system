<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_ADMIN);

$conn = getDBConnection();
$bookingId = intval($_GET['id'] ?? 0);

// Get booking details
$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->bind_param("i", $bookingId);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$booking) {
    redirectWithMessage(BASE_URL . '/admin/bookings.php', 'error', 'Booking not found');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $vehicleId = intval($_POST['vehicle_id'] ?? 0);
    $driverId = intval($_POST['driver_id'] ?? 0);
    
    if (!$vehicleId || !$driverId) {
        $error = 'Please select both vehicle and driver';
    } else {
        // Check if vehicle and driver are available
        $stmt = $conn->prepare("SELECT status FROM vehicles WHERE id = ? AND status = 'available'");
        $stmt->bind_param("i", $vehicleId);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            $error = 'Selected vehicle is not available';
            $stmt->close();
        } else {
            $stmt->close();
            
            $stmt = $conn->prepare("SELECT status FROM drivers WHERE id = ? AND status = 'available'");
            $stmt->bind_param("i", $driverId);
            $stmt->execute();
            if ($stmt->get_result()->num_rows === 0) {
                $error = 'Selected driver is not available';
                $stmt->close();
            } else {
                $stmt->close();
                
                // Create trip
                $tripNumber = 'TR' . date('Ymd') . strtoupper(substr(uniqid(), -6));
                $stmt = $conn->prepare("INSERT INTO trips (booking_id, vehicle_id, driver_id, trip_number, start_location, end_location, distance_km, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'scheduled')");
                $stmt->bind_param("iiisssd", $bookingId, $vehicleId, $driverId, $tripNumber, $booking['pickup_location'], $booking['delivery_location'], $booking['distance_km']);
                
                if ($stmt->execute()) {
                    // Update booking status
                    $updateStmt = $conn->prepare("UPDATE bookings SET status = 'assigned' WHERE id = ?");
                    $updateStmt->bind_param("i", $bookingId);
                    $updateStmt->execute();
                    $updateStmt->close();
                    
                    // Update vehicle and driver status
                    $conn->query("UPDATE vehicles SET status = 'in_use' WHERE id = $vehicleId");
                    $conn->query("UPDATE drivers SET status = 'on_trip' WHERE id = $driverId");
                    
                    // Create billing record
                    $totalCost = calculateTripCost($booking['distance_km'], $booking['preferred_vehicle_type'], $booking['produce_type']);
                    $invoiceNumber = 'INV' . date('Ymd') . strtoupper(substr(uniqid(), -6));
                    $dueDate = date('Y-m-d', strtotime('+7 days'));
                    
                    $billStmt = $conn->prepare("INSERT INTO billing (booking_id, trip_id, invoice_number, customer_id, base_cost, distance_cost, vehicle_cost, total_amount, due_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $tripId = $conn->insert_id;
                    $baseCost = $totalCost * 0.7;
                    $distanceCost = $totalCost * 0.2;
                    $vehicleCost = $totalCost * 0.1;
                    $billStmt->bind_param("iissddddds", $bookingId, $tripId, $invoiceNumber, $booking['farmer_id'], $baseCost, $distanceCost, $vehicleCost, $totalCost, $dueDate);
                    $billStmt->execute();
                    $billStmt->close();
                    
                    $stmt->close();
                    redirectWithMessage(BASE_URL . '/admin/bookings.php', 'success', 'Booking assigned successfully! Trip #: ' . $tripNumber);
                } else {
                    $error = 'Failed to assign booking. Please try again.';
                    $stmt->close();
                }
            }
        }
    }
}

// Get available vehicles
$availableVehicles = $conn->query("SELECT * FROM vehicles WHERE status = 'available' AND vehicle_type = '{$booking['preferred_vehicle_type']}'")->fetch_all(MYSQLI_ASSOC);

// Get available drivers
$availableDrivers = $conn->query("SELECT d.*, u.full_name FROM drivers d JOIN users u ON d.user_id = u.id WHERE d.status = 'available'")->fetch_all(MYSQLI_ASSOC);

closeDBConnection($conn);

$pageTitle = 'Assign Booking';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-check-circle"></i> Assign Booking: <?php echo htmlspecialchars($booking['booking_number']); ?></h4>
            </div>
            <div class="card-body">
                <!-- Booking Details -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Booking Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Produce Type:</strong> <?php echo htmlspecialchars($booking['produce_type']); ?></p>
                                <p><strong>Pickup Location:</strong> <?php echo htmlspecialchars($booking['pickup_location']); ?></p>
                                <p><strong>Delivery Location:</strong> <?php echo htmlspecialchars($booking['delivery_location']); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Distance:</strong> <?php echo $booking['distance_km']; ?> km</p>
                                <p><strong>Weight:</strong> <?php echo $booking['weight_kg']; ?> kg</p>
                                <p><strong>Pickup Date:</strong> <?php echo formatDate($booking['pickup_date'], 'Y-m-d H:i'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_id" class="form-label">Select Vehicle <span class="text-danger">*</span></label>
                            <select class="form-select" id="vehicle_id" name="vehicle_id" required>
                                <option value="">Choose vehicle...</option>
                                <?php foreach ($availableVehicles as $vehicle): ?>
                                    <option value="<?php echo $vehicle['id']; ?>">
                                        <?php echo htmlspecialchars($vehicle['registration_number']); ?> - 
                                        <?php echo htmlspecialchars($vehicle['make'] . ' ' . $vehicle['model']); ?> 
                                        (Capacity: <?php echo $vehicle['capacity_kg']; ?> kg)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($availableVehicles)): ?>
                                <small class="text-danger">No available vehicles of this type</small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="driver_id" class="form-label">Select Driver <span class="text-danger">*</span></label>
                            <select class="form-select" id="driver_id" name="driver_id" required>
                                <option value="">Choose driver...</option>
                                <?php foreach ($availableDrivers as $driver): ?>
                                    <option value="<?php echo $driver['id']; ?>">
                                        <?php echo htmlspecialchars($driver['full_name']); ?> 
                                        (License: <?php echo htmlspecialchars($driver['license_number']); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($availableDrivers)): ?>
                                <small class="text-danger">No available drivers</small>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Estimated Cost:</strong> <?php echo formatCurrency(calculateTripCost($booking['distance_km'], $booking['preferred_vehicle_type'], $booking['produce_type'])); ?>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo BASE_URL; ?>/admin/bookings.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary" <?php echo (empty($availableVehicles) || empty($availableDrivers)) ? 'disabled' : ''; ?>>Assign Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

