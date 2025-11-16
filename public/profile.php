<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$users = getCollection('users');
$user = $users->findOne(['_id' => getObjectId($_SESSION['user_id'])]);
$userArray = $user ? mongoToArray($user) : null;

if (!$userArray) {
    redirectWithMessage(BASE_URL . '/index.php', 'error', 'User not found');
}

$pageTitle = 'My Profile';
include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="bi bi-person"></i> My Profile</h4>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Full Name:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($userArray['full_name'] ?? 'N/A'); ?></dd>
                    
                    <dt class="col-sm-3">Email:</dt>
                    <dd class="col-sm-9"><?php echo htmlspecialchars($userArray['email']); ?></dd>
                    
                    <dt class="col-sm-3">Role:</dt>
                    <dd class="col-sm-9"><span class="badge bg-secondary"><?php echo ucfirst($userArray['role']); ?></span></dd>
                    
                    <?php if (!empty($userArray['phone'])): ?>
                        <dt class="col-sm-3">Phone:</dt>
                        <dd class="col-sm-9"><?php echo htmlspecialchars($userArray['phone']); ?></dd>
                    <?php endif; ?>
                    
                    <dt class="col-sm-3">Member Since:</dt>
                    <dd class="col-sm-9"><?php echo formatDate($userArray['created_at'], 'Y-m-d'); ?></dd>
                </dl>
                
                <?php if (hasRole(ROLE_VENDOR)): ?>
                    <?php
                    $vendorProfiles = getCollection('vendor_profiles');
                    $vendorProfile = $vendorProfiles->findOne(['user_id' => $_SESSION['user_id']]);
                    if ($vendorProfile):
                        $vendorArray = mongoToArray($vendorProfile);
                    ?>
                        <hr>
                        <h5>Company Information</h5>
                        <dl class="row">
                            <dt class="col-sm-3">Company Name:</dt>
                            <dd class="col-sm-9"><?php echo htmlspecialchars($vendorArray['company_name'] ?? 'N/A'); ?></dd>
                            
                            <?php if (!empty($vendorArray['company_address'])): ?>
                                <dt class="col-sm-3">Address:</dt>
                                <dd class="col-sm-9"><?php echo nl2br(htmlspecialchars($vendorArray['company_address'])); ?></dd>
                            <?php endif; ?>
                            
                            <?php if (!empty($vendorArray['tax_id'])): ?>
                                <dt class="col-sm-3">Tax ID:</dt>
                                <dd class="col-sm-9"><?php echo htmlspecialchars($vendorArray['tax_id']); ?></dd>
                            <?php endif; ?>
                        </dl>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

