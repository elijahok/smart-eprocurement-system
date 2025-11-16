<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_FARMER);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickupLocation = sanitizeInput($_POST['pickup_location'] ?? '');
    $deliveryLocation = sanitizeInput($_POST['delivery_location'] ?? '');
    $distance = floatval($_POST['distance'] ?? 0);
    $produceType = sanitizeInput($_POST['produce_type'] ?? '');
    $produceDescription = sanitizeInput($_POST['produce_description'] ?? '');
    $weight = floatval($_POST['weight'] ?? 0);
    $preferredVehicleType = sanitizeInput($_POST['preferred_vehicle_type'] ?? '');
    $pickupDate = $_POST['pickup_date'] ?? '';
    $specialRequirements = sanitizeInput($_POST['special_requirements'] ?? '');
    
    if (empty($pickupLocation) || empty($deliveryLocation) || empty($produceType) || empty($pickupDate)) {
        $error = 'Please fill in all required fields';
    } else {
        $conn = getDBConnection();
        $farmerId = $_SESSION['user_id'];
        
        // Generate booking number
        $bookingNumber = 'BK' . date('Ymd') . strtoupper(substr(uniqid(), -6));
        
        $stmt = $conn->prepare("INSERT INTO bookings (booking_number, farmer_id, pickup_location, delivery_location, distance_km, produce_type, produce_description, weight_kg, preferred_vehicle_type, pickup_date, special_requirements, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->bind_param("sisssdsssss", $bookingNumber, $farmerId, $pickupLocation, $deliveryLocation, $distance, $produceType, $produceDescription, $weight, $preferredVehicleType, $pickupDate, $specialRequirements);
        
        if ($stmt->execute()) {
            redirectWithMessage(BASE_URL . '/farmer/dashboard.php', 'success', 'Booking request created successfully! Booking #: ' . $bookingNumber);
        } else {
            $error = 'Failed to create booking. Please try again.';
        }
        
        $stmt->close();
        closeDBConnection($conn);
    }
}

$pageTitle = 'New Booking';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Create New Booking</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <h5 class="mb-3">Location Information</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="pickup_location" class="form-label">Pickup Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="pickup_location" name="pickup_location" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="delivery_location" class="form-label">Delivery Location <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="delivery_location" name="delivery_location" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="distance" class="form-label">Distance (km) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="distance" name="distance" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="pickup_date" class="form-label">Pickup Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control" id="pickup_date" name="pickup_date" required>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    <h5 class="mb-3">Produce Information</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="produce_type" class="form-label">Produce Type <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="produce_type" name="produce_type" placeholder="e.g., Tomatoes, Maize, etc." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="weight" class="form-label">Weight (kg) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="weight" name="weight" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="produce_description" class="form-label">Produce Description</label>
                        <textarea class="form-control" id="produce_description" name="produce_description" rows="3"></textarea>
                    </div>
                    
                    <hr class="my-4">
                    <h5 class="mb-3">Transport Preferences</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="preferred_vehicle_type" class="form-label">Preferred Vehicle Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="preferred_vehicle_type" name="preferred_vehicle_type" required>
                                <option value="">Select vehicle type</option>
                                <option value="<?php echo VEHICLE_PICKUP; ?>">Pickup</option>
                                <option value="<?php echo VEHICLE_REFRIGERATED; ?>">Refrigerated Truck</option>
                                <option value="<?php echo VEHICLE_LORRY; ?>">Lorry</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="special_requirements" class="form-label">Special Requirements</label>
                        <textarea class="form-control" id="special_requirements" name="special_requirements" rows="3" placeholder="Any special handling requirements..."></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <strong>Estimated Cost:</strong> <span id="estimated_cost">KES 0.00</span>
                        <small class="d-block text-muted mt-1">Cost will be calculated based on distance and vehicle type</small>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo BASE_URL; ?>/farmer/dashboard.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('distance').addEventListener('input', calculateCost);
document.getElementById('preferred_vehicle_type').addEventListener('change', calculateCost);

function calculateCost() {
    const distance = parseFloat(document.getElementById('distance').value) || 0;
    const vehicleType = document.getElementById('preferred_vehicle_type').value;
    
    if (distance > 0 && vehicleType) {
        const costs = {
            'pickup': <?php echo COST_PER_KM_PICKUP; ?>,
            'refrigerated_truck': <?php echo COST_PER_KM_REFRIGERATED; ?>,
            'lorry': <?php echo COST_PER_KM_LORRY; ?>
        };
        
        const costPerKm = costs[vehicleType] || 0;
        const total = costPerKm * distance;
        document.getElementById('estimated_cost').textContent = 'KES ' + total.toFixed(2);
    } else {
        document.getElementById('estimated_cost').textContent = 'KES 0.00';
    }
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

