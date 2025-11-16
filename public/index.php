<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Home';
include __DIR__ . '/../includes/header.php';

// Get open tenders count
$tenders = getCollection('tenders');
$openTendersCount = $tenders->countDocuments(['status' => TENDER_OPEN]);
?>

<div class="hero-section bg-primary text-white py-5 mb-5 rounded">
    <div class="container text-center">
        <h1 class="display-4 mb-3">
            <i class="bi bi-briefcase"></i> Smart e-Procurement System
        </h1>
        <p class="lead">Streamlining procurement processes with intelligent vendor scoring and transparent bidding</p>
        <?php if (!isLoggedIn()): ?>
            <div class="mt-4">
                <a href="<?php echo BASE_URL; ?>/vendor/register.php" class="btn btn-light btn-lg me-2">Vendor Registration</a>
                <a href="<?php echo BASE_URL; ?>/login.php" class="btn btn-outline-light btn-lg">Login</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-file-earmark-text display-4 text-primary mb-3"></i>
                <h5 class="card-title">Tender Management</h5>
                <p class="card-text">Create, manage, and track procurement tenders with ease.</p>
                <?php if (hasRole(ROLE_ADMIN)): ?>
                    <a href="<?php echo BASE_URL; ?>/admin/tenders.php" class="btn btn-primary">Manage Tenders</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-clipboard-check display-4 text-success mb-3"></i>
                <h5 class="card-title">Vendor Scoring</h5>
                <p class="card-text">Objective scoring system based on price, compliance, quality, and delivery.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-shield-check display-4 text-warning mb-3"></i>
                <h5 class="card-title">Transparent Process</h5>
                <p class="card-text">Fair, transparent, and auditable procurement process for all stakeholders.</p>
            </div>
        </div>
    </div>
</div>

<?php if ($openTendersCount > 0): ?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Open Tenders</h5>
            </div>
            <div class="card-body">
                <p class="lead">There are currently <strong><?php echo $openTendersCount; ?></strong> open tenders available for bidding.</p>
                <?php if (!isLoggedIn() || hasRole(ROLE_VENDOR)): ?>
                    <a href="<?php echo BASE_URL; ?>/vendor/tenders.php" class="btn btn-primary">Browse Tenders</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row mt-5">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> How It Works</h5>
            </div>
            <div class="card-body">
                <ol>
                    <li class="mb-2"><strong>Vendors Register:</strong> Create an account and complete your vendor profile</li>
                    <li class="mb-2"><strong>Browse Tenders:</strong> View available procurement opportunities</li>
                    <li class="mb-2"><strong>Submit Bids:</strong> Submit competitive bids for tenders</li>
                    <li class="mb-2"><strong>Scoring:</strong> Bids are objectively scored on multiple criteria</li>
                    <li><strong>Award:</strong> Best-scoring vendors are awarded contracts</li>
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
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> <strong>Administrators:</strong> Manage tenders, review bids, and score vendors</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> <strong>Vendors:</strong> Register, browse tenders, and submit bids</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> <strong>Transparency:</strong> All processes are auditable and traceable</li>
                    <li class="mb-2"><i class="bi bi-check-circle text-success"></i> <strong>Fair Scoring:</strong> Objective criteria ensure fair evaluation</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

