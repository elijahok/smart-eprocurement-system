<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $fullName = sanitizeInput($_POST['full_name'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $role = sanitizeInput($_POST['role'] ?? ROLE_CUSTOMER);
    $address = sanitizeInput($_POST['address'] ?? '');
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($fullName)) {
        $error = 'Please fill in all required fields';
    } elseif (!isValidEmail($email)) {
        $error = 'Invalid email address';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($phone && !isValidPhone($phone)) {
        $error = 'Invalid phone number format';
    } else {
        $conn = getDBConnection();
        
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Username or email already exists';
            $stmt->close();
        } else {
            $hashedPassword = hashPassword($password);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, role, address, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')");
            $stmt->bind_param("sssssss", $username, $email, $hashedPassword, $fullName, $phone, $role, $address);
            
            if ($stmt->execute()) {
                // If role is driver, create driver record
                if ($role === ROLE_DRIVER) {
                    $userId = $conn->insert_id;
                    $licenseNumber = sanitizeInput($_POST['license_number'] ?? '');
                    if ($licenseNumber) {
                        $driverStmt = $conn->prepare("INSERT INTO drivers (user_id, license_number, status) VALUES (?, ?, 'available')");
                        $driverStmt->bind_param("is", $userId, $licenseNumber);
                        $driverStmt->execute();
                        $driverStmt->close();
                    }
                }
                
                redirectWithMessage(BASE_URL . '/auth/login.php', 'success', 'Registration successful! Please login.');
            } else {
                $error = 'Registration failed. Please try again.';
            }
            
            $stmt->close();
        }
        
        closeDBConnection($conn);
    }
}

$pageTitle = 'Register';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-person-plus"></i> Register</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="full_name" name="full_name" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" name="phone" placeholder="0712345678">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label">Register as <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="<?php echo ROLE_FARMER; ?>">Farmer</option>
                            <option value="<?php echo ROLE_CUSTOMER; ?>">Customer/Urban Consumer</option>
                            <option value="<?php echo ROLE_DRIVER; ?>">Driver</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="license_field" style="display: none;">
                        <label for="license_number" class="form-label">License Number</label>
                        <input type="text" class="form-control" id="license_number" name="license_number">
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Register</button>
                </form>
                
                <hr>
                <p class="text-center mb-0">
                    Already have an account? <a href="<?php echo BASE_URL; ?>/auth/login.php">Login here</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('role').addEventListener('change', function() {
    const licenseField = document.getElementById('license_field');
    if (this.value === 'driver') {
        licenseField.style.display = 'block';
        document.getElementById('license_number').required = true;
    } else {
        licenseField.style.display = 'none';
        document.getElementById('license_number').required = false;
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

