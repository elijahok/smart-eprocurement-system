<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/functions.php';

requireRole(ROLE_ADMIN);

$tenders = getCollection('tenders');
$allTenders = $tenders->find([], ['sort' => ['created_at' => -1]])->toArray();

$pageTitle = 'Manage Tenders';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-file-earmark-text"></i> Manage Tenders</h2>
    <a href="<?php echo BASE_URL; ?>/admin/tender-add.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Create Tender
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($allTenders)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No tenders found. <a href="<?php echo BASE_URL; ?>/admin/tender-add.php">Create your first tender</a></td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($allTenders as $tender): ?>
                            <?php $tenderArray = mongoToArray($tender); ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($tenderArray['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars(substr($tenderArray['description'] ?? '', 0, 100)); ?><?php echo strlen($tenderArray['description'] ?? '') > 100 ? '...' : ''; ?></td>
                                <td><?php echo formatDate($tenderArray['deadline'] ?? $tenderArray['created_at'], 'Y-m-d H:i'); ?></td>
                                <td><?php echo getStatusBadge($tenderArray['status'] ?? TENDER_DRAFT, 'tender'); ?></td>
                                <td><?php echo formatDate($tenderArray['created_at'], 'Y-m-d'); ?></td>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/admin/tender-edit.php?id=<?php echo (string) $tenderArray['_id']; ?>" class="btn btn-sm btn-info">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/admin/tender-view.php?id=<?php echo (string) $tenderArray['_id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i> View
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

