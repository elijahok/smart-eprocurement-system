<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . '/index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } elseif (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token. Please try again.';
    } elseif (!isValidEmail($email)) {
        $error = 'Invalid email address';
    } else {
        $users = getCollection('users');
        $user = $users->findOne(['email' => $email]);
        
        if ($user && verifyPassword($password, $user['password_hash'])) {
            $userArray = mongoToArray($user);
            
            if (isset($userArray['status']) && $userArray['status'] !== 'active') {
                $error = 'Your account is not active. Please contact administrator.';
            } else {
                // Set session variables
                $_SESSION['user_id'] = (string) $userArray['_id'];
                $_SESSION['email'] = $userArray['email'];
                $_SESSION['role'] = $userArray['role'];
                $_SESSION['full_name'] = $userArray['full_name'] ?? $userArray['email'];
                
                // Log audit
                logAudit('login', ['email' => $email]);
                
                // Redirect based on role
                switch ($userArray['role']) {
                    case ROLE_ADMIN:
                        header('Location: ' . BASE_URL . '/admin/dashboard.php');
                        break;
                    case ROLE_VENDOR:
                        header('Location: ' . BASE_URL . '/vendor/dashboard.php');
                        break;
                    default:
                        header('Location: ' . BASE_URL . '/index.php');
                }
                exit();
            }
        } else {
            $error = 'Invalid email or password';
        }
    }
}

$pageTitle = 'Login';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-box-arrow-in-right"></i> Login</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required autofocus autocomplete="email">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password">
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Remember me</label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>
                
                <hr>
                <p class="text-center mb-0">
                    Don't have an account? <a href="<?php echo BASE_URL; ?>/vendor/register.php">Register as Vendor</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

