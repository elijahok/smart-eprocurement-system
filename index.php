<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>

<div class="hero-section bg-primary text-white py-5 mb-5 rounded">
    <div class="container text-center">
        <h1 class="display-4 mb-3">
            <i class="bi bi-truck"></i> Smart Transport Management System
        </h1>
        <p class="lead">Connecting rural farmers with urban markets through efficient transport management</p>
        <?php if (!isLoggedIn()): ?>
            <a href="<?php echo BASE_URL; ?>/auth/register.php" class="btn btn-light btn-lg mt-3">Get Started</a>
        <?php endif; ?>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-truck-flatbed display-4 text-primary mb-3"></i>
                <h5 class="card-title">Easy Booking</h5>
                <p class="card-text">Farmers can easily request transport for their produce with just a few clicks.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-geo-alt display-4 text-success mb-3"></i>
                <h5 class="card-title">Real-Time Tracking</h5>
                <p class="card-text">Track your produce in real-time and monitor its condition during transit.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-shield-check display-4 text-warning mb-3"></i>
                <h5 class="card-title">Secure & Reliable</h5>
                <p class="card-text">Secure transactions and reliable service for all stakeholders.</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> How It Works</h5>
            </div>
            <div class="card-body">
                <ol>
                    <li class="mb-2">Register as a farmer or customer</li>
                    <li class="mb-2">Create a transport booking request</li>
                    <li class="mb-2">Admin assigns vehicle and driver</li>
                    <li class="mb-2">Track your produce in real-time</li>
                    <li>Receive and pay your bill</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="bi bi-people"></i> For Stakeholders</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Farmers - Request transport easily</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Drivers - Manage your trips</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Customers - Track deliveries</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> Administrators - Full system control</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

