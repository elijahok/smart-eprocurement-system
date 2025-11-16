<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

requireRole(ROLE_ADMIN);

$tenderId = $_GET['id'] ?? '';
if (!$tenderId) {
    redirectWithMessage(BASE_URL . '/admin/tenders.php', 'error', 'Tender ID required');
}

$tenders = getCollection('tenders');
$tender = $tenders->findOne(['_id' => getObjectId($tenderId)]);
if (!$tender) {
    redirectWithMessage(BASE_URL . '/admin/tenders.php', 'error', 'Tender not found');
}

$tenderArray = mongoToArray($tender);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    $deadline = $_POST['deadline'] ?? '';
    $status = sanitizeInput($_POST['status'] ?? TENDER_DRAFT);
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (empty($title) || empty($description)) {
        $error = 'Please fill in all required fields';
    } elseif (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $updateData = [
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        if ($deadline) {
            $updateData['deadline'] = new MongoDB\BSON\UTCDateTime(strtotime($deadline) * 1000);
        }
        
        $tenders->updateOne(
            ['_id' => getObjectId($tenderId)],
            ['$set' => $updateData]
        );
        
        logAudit('tender_updated', ['tender_id' => $tenderId, 'title' => $title]);
        redirectWithMessage(BASE_URL . '/admin/tenders.php', 'success', 'Tender updated successfully!');
    }
}

$pageTitle = 'Edit Tender';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-pencil"></i> Edit Tender</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Tender Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($tenderArray['title']); ?>" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="6" required><?php echo htmlspecialchars($tenderArray['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="datetime-local" class="form-control" id="deadline" name="deadline" value="<?php echo $tenderArray['deadline'] ? formatDate($tenderArray['deadline'], 'Y-m-d\TH:i') : ''; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="<?php echo TENDER_DRAFT; ?>" <?php echo ($tenderArray['status'] ?? '') === TENDER_DRAFT ? 'selected' : ''; ?>>Draft</option>
                                <option value="<?php echo TENDER_OPEN; ?>" <?php echo ($tenderArray['status'] ?? '') === TENDER_OPEN ? 'selected' : ''; ?>>Open</option>
                                <option value="<?php echo TENDER_CLOSED; ?>" <?php echo ($tenderArray['status'] ?? '') === TENDER_CLOSED ? 'selected' : ''; ?>>Closed</option>
                                <option value="<?php echo TENDER_AWARDED; ?>" <?php echo ($tenderArray['status'] ?? '') === TENDER_AWARDED ? 'selected' : ''; ?>>Awarded</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo BASE_URL; ?>/admin/tenders.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Update Tender</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

