<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireRole(ROLE_ADMIN);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $registrationNumber = sanitizeInput($_POST['registration_number'] ?? '');
    $vehicleType = sanitizeInput($_POST['vehicle_type'] ?? '');
    $make = sanitizeInput($_POST['make'] ?? '');
    $model = sanitizeInput($_POST['model'] ?? '');
    $year = intval($_POST['year'] ?? 0);
    $capacity = floatval($_POST['capacity_kg'] ?? 0);
    $fuelType = sanitizeInput($_POST['fuel_type'] ?? 'diesel');
    
    if (empty($registrationNumber) || empty($vehicleType) || empty($make) || empty($model)) {
        $error = 'Please fill in all required fields';
    } else {
        $conn = getDBConnection();
        
        // Check if registration number already exists
        $stmt = $conn->prepare("SELECT id FROM vehicles WHERE registration_number = ?");
        $stmt->bind_param("s", $registrationNumber);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = 'Registration number already exists';
            $stmt->close();
        } else {
            $stmt->close();
            $stmt = $conn->prepare("INSERT INTO vehicles (registration_number, vehicle_type, make, model, year, capacity_kg, fuel_type, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'available')");
            $stmt->bind_param("ssssids", $registrationNumber, $vehicleType, $make, $model, $year, $capacity, $fuelType);
            
            if ($stmt->execute()) {
                redirectWithMessage(BASE_URL . '/admin/vehicles.php', 'success', 'Vehicle added successfully');
            } else {
                $error = 'Failed to add vehicle. Please try again.';
            }
            $stmt->close();
        }
        closeDBConnection($conn);
    }
}

$pageTitle = 'Add Vehicle';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Add New Vehicle</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="registration_number" class="form-label">Registration Number <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="registration_number" name="registration_number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_type" class="form-label">Vehicle Type <span class="text-danger">*</span></label>
                            <select class="form-select" id="vehicle_type" name="vehicle_type" required>
                                <option value="">Select type...</option>
                                <option value="<?php echo VEHICLE_PICKUP; ?>">Pickup</option>
                                <option value="<?php echo VEHICLE_REFRIGERATED; ?>">Refrigerated Truck</option>
                                <option value="<?php echo VEHICLE_LORRY; ?>">Lorry</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="make" class="form-label">Make <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="make" name="make" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="model" name="model" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="year" class="form-label">Year</label>
                            <input type="number" class="form-control" id="year" name="year" min="1900" max="<?php echo date('Y') + 1; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="capacity_kg" class="form-label">Capacity (kg)</label>
                            <input type="number" class="form-control" id="capacity_kg" name="capacity_kg" step="0.01" min="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fuel_type" class="form-label">Fuel Type</label>
                            <select class="form-select" id="fuel_type" name="fuel_type">
                                <option value="diesel">Diesel</option>
                                <option value="petrol">Petrol</option>
                                <option value="electric">Electric</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo BASE_URL; ?>/admin/vehicles.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Add Vehicle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

