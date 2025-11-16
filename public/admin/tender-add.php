<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

requireRole(ROLE_ADMIN);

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
        $tenders = getCollection('tenders');
        
        $tenderData = [
            'title' => $title,
            'description' => $description,
            'deadline' => $deadline ? new MongoDB\BSON\UTCDateTime(strtotime($deadline) * 1000) : null,
            'status' => $status,
            'created_by' => $_SESSION['user_id'],
            'created_at' => new MongoDB\BSON\UTCDateTime(),
            'updated_at' => new MongoDB\BSON\UTCDateTime()
        ];
        
        try {
            $result = $tenders->insertOne($tenderData);
            logAudit('tender_created', ['tender_id' => (string) $result->getInsertedId(), 'title' => $title]);
            redirectWithMessage(BASE_URL . '/admin/tenders.php', 'success', 'Tender created successfully!');
        } catch (Exception $e) {
            $error = 'Failed to create tender: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Create Tender';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Create New Tender</h4>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    
                    <div class="mb-3">
                        <label for="title" class="form-label">Tender Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title" name="title" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="description" name="description" rows="6" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Deadline</label>
                            <input type="datetime-local" class="form-control" id="deadline" name="deadline">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <option value="<?php echo TENDER_DRAFT; ?>">Draft</option>
                                <option value="<?php echo TENDER_OPEN; ?>">Open</option>
                                <option value="<?php echo TENDER_CLOSED; ?>">Closed</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo BASE_URL; ?>/admin/tenders.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Create Tender</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

