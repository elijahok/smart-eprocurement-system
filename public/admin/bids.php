<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

requireRole(ROLE_ADMIN);

$bids = getCollection('bids');
$tenders = getCollection('tenders');
$users = getCollection('users');
$vendorProfiles = getCollection('vendor_profiles');
$scores = getCollection('scores');

// Handle scoring submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['score_bid'])) {
    $bidId = $_POST['bid_id'] ?? '';
    $priceScore = floatval($_POST['price_score'] ?? 0);
    $complianceScore = floatval($_POST['compliance_score'] ?? 0);
    $qualityScore = floatval($_POST['quality_score'] ?? 0);
    $deliveryScore = floatval($_POST['delivery_score'] ?? 0);
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $totalScore = calculateWeightedScore($priceScore, $complianceScore, $qualityScore, $deliveryScore);
        
        $scoreData = [
            'bid_id' => $bidId,
            'price_score' => $priceScore,
            'compliance_score' => $complianceScore,
            'quality_score' => $qualityScore,
            'delivery_score' => $deliveryScore,
            'total_score' => $totalScore,
            'scored_by' => $_SESSION['user_id'],
            'created_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        // Update or insert score
        $existingScore = $scores->findOne(['bid_id' => $bidId]);
        if ($existingScore) {
            $scores->updateOne(
                ['bid_id' => $bidId],
                ['$set' => $scoreData]
            );
        } else {
            $scores->insertOne($scoreData);
        }
        
        // Update bid status
        $bids->updateOne(
            ['_id' => getObjectId($bidId)],
            ['$set' => ['status' => BID_UNDER_REVIEW, 'updated_at' => new MongoDB\BSON\UTCDateTime()]]
        );
        
        logAudit('bid_scored', ['bid_id' => $bidId, 'total_score' => $totalScore]);
        redirectWithMessage(BASE_URL . '/admin/bids.php', 'success', 'Bid scored successfully!');
    }
}

// Get bid ID if viewing single bid
$bidId = $_GET['id'] ?? null;
if ($bidId) {
    $bid = $bids->findOne(['_id' => getObjectId($bidId)]);
    if (!$bid) {
        redirectWithMessage(BASE_URL . '/admin/bids.php', 'error', 'Bid not found');
    }
    $bidArray = mongoToArray($bid);
    
    // Get related data
    $tender = $tenders->findOne(['_id' => getObjectId($bidArray['tender_id'])]);
    $tenderArray = $tender ? mongoToArray($tender) : null;
    
    $vendor = $vendorProfiles->findOne(['user_id' => $bidArray['vendor_id']]);
    $vendorArray = $vendor ? mongoToArray($vendor) : null;
    
    $score = $scores->findOne(['bid_id' => $bidId]);
    $scoreArray = $score ? mongoToArray($score) : null;
    
    $pageTitle = 'Review Bid';
    include __DIR__ . '/../../includes/header.php';
    ?>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Bid Details</h5>
                </div>
                <div class="card-body">
                    <h4><?php echo $tenderArray ? htmlspecialchars($tenderArray['title']) : 'Tender #' . $bidArray['tender_id']; ?></h4>
                    <p><strong>Vendor:</strong> <?php echo $vendorArray ? htmlspecialchars($vendorArray['company_name']) : 'Unknown'; ?></p>
                    <p><strong>Bid Amount:</strong> <?php echo formatCurrency($bidArray['amount'] ?? 0); ?></p>
                    <p><strong>Status:</strong> <?php echo getStatusBadge($bidArray['status'] ?? BID_PENDING, 'bid'); ?></p>
                    <?php if (!empty($bidArray['notes'])): ?>
                        <div class="mt-3">
                            <strong>Notes:</strong>
                            <p><?php echo nl2br(htmlspecialchars($bidArray['notes'])); ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Score Bid</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                        <input type="hidden" name="bid_id" value="<?php echo htmlspecialchars($bidId); ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price_score" class="form-label">Price Score (0-100) - Weight: <?php echo SCORE_WEIGHT_PRICE; ?>%</label>
                                <input type="number" class="form-control" id="price_score" name="price_score" min="0" max="100" step="0.1" value="<?php echo $scoreArray['price_score'] ?? ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="compliance_score" class="form-label">Compliance Score (0-100) - Weight: <?php echo SCORE_WEIGHT_COMPLIANCE; ?>%</label>
                                <input type="number" class="form-control" id="compliance_score" name="compliance_score" min="0" max="100" step="0.1" value="<?php echo $scoreArray['compliance_score'] ?? ''; ?>" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quality_score" class="form-label">Quality Score (0-100) - Weight: <?php echo SCORE_WEIGHT_QUALITY; ?>%</label>
                                <input type="number" class="form-control" id="quality_score" name="quality_score" min="0" max="100" step="0.1" value="<?php echo $scoreArray['quality_score'] ?? ''; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="delivery_score" class="form-label">Delivery Score (0-100) - Weight: <?php echo SCORE_WEIGHT_DELIVERY; ?>%</label>
                                <input type="number" class="form-control" id="delivery_score" name="delivery_score" min="0" max="100" step="0.1" value="<?php echo $scoreArray['delivery_score'] ?? ''; ?>" required>
                            </div>
                        </div>
                        
                        <?php if ($scoreArray): ?>
                            <div class="alert alert-info">
                                <strong>Current Total Score:</strong> <span class="score-display"><?php echo number_format($scoreArray['total_score'] ?? 0, 2); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="alert alert-warning">
                            <strong>Calculated Total Score:</strong> <span id="calculated_score" class="score-display">0.00</span>
                        </div>
                        
                        <button type="submit" name="score_bid" class="btn btn-primary">Save Score</button>
                        <a href="<?php echo BASE_URL; ?>/admin/bids.php" class="btn btn-secondary">Back to Bids</a>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <?php if ($scoreArray): ?>
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Current Scores</h5>
                    </div>
                    <div class="card-body">
                        <ul class="score-breakdown">
                            <li>Price: <?php echo number_format($scoreArray['price_score'], 1); ?> (<?php echo SCORE_WEIGHT_PRICE; ?>%)</li>
                            <li>Compliance: <?php echo number_format($scoreArray['compliance_score'], 1); ?> (<?php echo SCORE_WEIGHT_COMPLIANCE; ?>%)</li>
                            <li>Quality: <?php echo number_format($scoreArray['quality_score'], 1); ?> (<?php echo SCORE_WEIGHT_QUALITY; ?>%)</li>
                            <li>Delivery: <?php echo number_format($scoreArray['delivery_score'], 1); ?> (<?php echo SCORE_WEIGHT_DELIVERY; ?>%)</li>
                            <li><strong>Total: <?php echo number_format($scoreArray['total_score'], 2); ?></strong></li>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
    // Calculate total score in real-time
    function calculateScore() {
        const price = parseFloat(document.getElementById('price_score').value) || 0;
        const compliance = parseFloat(document.getElementById('compliance_score').value) || 0;
        const quality = parseFloat(document.getElementById('quality_score').value) || 0;
        const delivery = parseFloat(document.getElementById('delivery_score').value) || 0;
        
        const total = (price * <?php echo SCORE_WEIGHT_PRICE; ?> / 100) +
                     (compliance * <?php echo SCORE_WEIGHT_COMPLIANCE; ?> / 100) +
                     (quality * <?php echo SCORE_WEIGHT_QUALITY; ?> / 100) +
                     (delivery * <?php echo SCORE_WEIGHT_DELIVERY; ?> / 100);
        
        document.getElementById('calculated_score').textContent = total.toFixed(2);
    }
    
    ['price_score', 'compliance_score', 'quality_score', 'delivery_score'].forEach(id => {
        document.getElementById(id).addEventListener('input', calculateScore);
    });
    calculateScore();
    </script>
    
    <?php
    include __DIR__ . '/../../includes/footer.php';
    exit();
}

// List all bids
$allBids = $bids->find([], ['sort' => ['created_at' => -1]])->toArray();

$pageTitle = 'Manage Bids';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-clipboard-check"></i> Manage Bids</h2>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tender</th>
                        <th>Vendor</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Score</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allBids)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No bids found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allBids as $bid): ?>
                            <?php 
                            $bidArray = mongoToArray($bid);
                            $tender = $tenders->findOne(['_id' => getObjectId($bidArray['tender_id'])]);
                            $tenderArray = $tender ? mongoToArray($tender) : null;
                            
                            $vendor = $vendorProfiles->findOne(['user_id' => $bidArray['vendor_id']]);
                            $vendorArray = $vendor ? mongoToArray($vendor) : null;
                            
                            $score = $scores->findOne(['bid_id' => (string) $bidArray['_id']]);
                            $scoreArray = $score ? mongoToArray($score) : null;
                            ?>
                            <tr>
                                <td><?php echo $tenderArray ? htmlspecialchars($tenderArray['title']) : 'Tender #' . $bidArray['tender_id']; ?></td>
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
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

