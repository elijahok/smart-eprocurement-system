<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

requireRole(ROLE_ADMIN);

$tenders = getCollection('tenders');
$bids = getCollection('bids');
$users = getCollection('users');
$vendorProfiles = getCollection('vendor_profiles');

// Get statistics
$stats = [
    'total_tenders' => $tenders->countDocuments(),
    'open_tenders' => $tenders->countDocuments(['status' => TENDER_OPEN]),
    'total_bids' => $bids->countDocuments(),
    'pending_bids' => $bids->countDocuments(['status' => BID_PENDING]),
    'total_vendors' => $vendorProfiles->countDocuments(),
    'active_vendors' => $vendorProfiles->countDocuments(['status' => 'active'])
];

// Get recent tenders
$recentTenders = $tenders->find(
    [],
    ['sort' => ['created_at' => -1], 'limit' => 5]
)->toArray();

// Get pending bids
$pendingBids = $bids->find(
    ['status' => BID_PENDING],
    ['sort' => ['created_at' => -1], 'limit' => 5]
)->toArray();

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Admin Dashboard</h2>
    <a href="<?php echo BASE_URL; ?>/admin/tender-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create Tender
    </a>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Tenders</h6>
                <h2 class="card-title"><?php echo $stats['total_tenders']; ?></h2>
                <small>Open: <?php echo $stats['open_tenders']; ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Bids</h6>
                <h2 class="card-title"><?php echo $stats['total_bids']; ?></h2>
                <small>Pending: <?php echo $stats['pending_bids']; ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Total Vendors</h6>
                <h2 class="card-title"><?php echo $stats['total_vendors']; ?></h2>
                <small>Active: <?php echo $stats['active_vendors']; ?></small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="card-subtitle mb-2">Pending Reviews</h6>
                <h2 class="card-title"><?php echo $stats['pending_bids']; ?></h2>
                <small>Bids to review</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-file-earmark-text"></i> Recent Tenders</h5>
            </div>
            <div class="card-body">
                <?php if (empty($recentTenders)): ?>
                    <p class="text-muted">No tenders yet. <a href="<?php echo BASE_URL; ?>/admin/tender-add.php">Create your first tender</a></p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentTenders as $tender): ?>
                            <?php $tenderArray = mongoToArray($tender); ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($tenderArray['title']); ?></h6>
                                        <small class="text-muted">Deadline: <?php echo formatDate($tenderArray['deadline'] ?? $tenderArray['created_at'], 'Y-m-d'); ?></small>
                                    </div>
                                    <div>
                                        <?php echo getStatusBadge($tenderArray['status'], 'tender'); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?php echo BASE_URL; ?>/admin/tenders.php" class="btn btn-outline-primary">View All Tenders</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> Pending Bids</h5>
            </div>
            <div class="card-body">
                <?php if (empty($pendingBids)): ?>
                    <p class="text-muted">No pending bids</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($pendingBids as $bid): ?>
                            <?php 
                            $bidArray = mongoToArray($bid);
                            $tender = $tenders->findOne(['_id' => getObjectId($bidArray['tender_id'])]);
                            $tenderArray = $tender ? mongoToArray($tender) : null;
                            ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1"><?php echo $tenderArray ? htmlspecialchars($tenderArray['title']) : 'Tender #' . $bidArray['tender_id']; ?></h6>
                                        <small class="text-muted">Amount: <?php echo formatCurrency($bidArray['amount'] ?? 0); ?></small>
                                    </div>
                                    <div>
                                        <a href="<?php echo BASE_URL; ?>/admin/bids.php?id=<?php echo (string) $bidArray['_id']; ?>" class="btn btn-sm btn-primary">Review</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="<?php echo BASE_URL; ?>/admin/bids.php" class="btn btn-outline-primary">View All Bids</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

