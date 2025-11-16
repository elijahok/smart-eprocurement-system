<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

requireRole(ROLE_ADMIN);

$tenderId = $_GET['id'] ?? '';
if (!$tenderId) {
    redirectWithMessage(BASE_URL . '/admin/tenders.php', 'error', 'Tender ID required');
}

$tenders = getCollection('tenders');
$bids = getCollection('bids');
$vendorProfiles = getCollection('vendor_profiles');
$scores = getCollection('scores');

$tender = $tenders->findOne(['_id' => getObjectId($tenderId)]);
if (!$tender) {
    redirectWithMessage(BASE_URL . '/admin/tenders.php', 'error', 'Tender not found');
}

$tenderArray = mongoToArray($tender);

// Get all bids for this tender
$tenderBids = $bids->find(['tender_id' => $tenderId])->toArray();

$pageTitle = 'View Tender';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><?php echo htmlspecialchars($tenderArray['title']); ?></h4>
            </div>
            <div class="card-body">
                <p><strong>Status:</strong> <?php echo getStatusBadge($tenderArray['status'] ?? TENDER_DRAFT, 'tender'); ?></p>
                <p><strong>Deadline:</strong> <?php echo formatDate($tenderArray['deadline'] ?? $tenderArray['created_at'], 'Y-m-d H:i'); ?></p>
                <p><strong>Created:</strong> <?php echo formatDate($tenderArray['created_at'], 'Y-m-d H:i:s'); ?></p>
                <hr>
                <h5>Description</h5>
                <p><?php echo nl2br(htmlspecialchars($tenderArray['description'] ?? '')); ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Actions</h5>
            </div>
            <div class="card-body">
                <a href="<?php echo BASE_URL; ?>/admin/tender-edit.php?id=<?php echo $tenderId; ?>" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-pencil"></i> Edit Tender
                </a>
                <a href="<?php echo BASE_URL; ?>/admin/tenders.php" class="btn btn-secondary w-100">
                    <i class="bi bi-arrow-left"></i> Back to Tenders
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Bids for this Tender (<?php echo count($tenderBids); ?>)</h5>
    </div>
    <div class="card-body">
        <?php if (empty($tenderBids)): ?>
            <p class="text-muted">No bids submitted yet for this tender.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Score</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tenderBids as $bid): ?>
                            <?php 
                            $bidArray = mongoToArray($bid);
                            $vendor = $vendorProfiles->findOne(['user_id' => $bidArray['vendor_id']]);
                            $vendorArray = $vendor ? mongoToArray($vendor) : null;
                            
                            $score = $scores->findOne(['bid_id' => (string) $bidArray['_id']]);
                            $scoreArray = $score ? mongoToArray($score) : null;
                            ?>
                            <tr>
                                <td><?php echo $vendorArray ? htmlspecialchars($vendorArray['company_name']) : 'Unknown'; ?></td>
                                <td><?php echo formatCurrency($bidArray['amount'] ?? 0); ?></td>
                                <td><?php echo getStatusBadge($bidArray['status'] ?? BID_PENDING, 'bid'); ?></td>
                                <td>
                                    <?php if ($scoreArray): ?>
                                        <strong><?php echo number_format($scoreArray['total_score'], 2); ?></strong>
                                    <?php else: ?>
                                        <span class="text-muted">Not scored</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo formatDate($bidArray['created_at'], 'Y-m-d'); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/admin/bids.php?id=<?php echo (string) $bidArray['_id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> Review
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

