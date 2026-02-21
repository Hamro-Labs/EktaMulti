<?php include 'includes/header.php'; ?>

<?php
$id = $_GET['id'] ?? null;
if(!$id) {
    echo "<script>window.location='members.php';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM kyc_applications WHERE id = ?");
$stmt->execute([$id]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$app) {
    echo "<div class='alert alert-danger'>Application not found.</div>";
} else {
?>

<div class="row align-items-center mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">KYC Details: #<?php echo str_pad($app['id'], 5, '0', STR_PAD_LEFT); ?></h1>
    </div>
    <div class="col-sm-6 text-end">
        <a href="members.php" class="btn btn-outline-secondary me-2">Back to List</a>
        
        <?php if($app['status'] == 'pending'): ?>
        <form method="POST" action="process_kyc.php" class="d-inline">
            <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
            <button type="submit" name="action" value="approve" class="btn btn-success"><i class="bi bi-check-lg"></i> Approve</button>
            <button type="submit" name="action" value="reject" class="btn btn-danger"><i class="bi bi-x-lg"></i> Reject</button>
        </form>
        <?php else: ?>
        <span class="badge bg-<?php echo ($app['status'] == 'approved' ? 'success' : 'danger'); ?> fs-6">
            <?php echo ucfirst($app['status']); ?>
        </span>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="data-card text-center p-4">
            <img src="<?php echo !empty($app['photo']) ? '../' . $app['photo'] : 'https://ui-avatars.com/api/?name='.urlencode($app['name']); ?>" 
                 class="img-fluid rounded border mb-3" style="max-height: 200px;">
            <h4><?php echo htmlspecialchars($app['name']); ?></h4>
            <div class="text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($app['municipality'] . ', ' . $app['district']); ?></div>
            <hr>
            <div class="text-start">
                <p><strong>DOB:</strong> <?php echo $app['dob']; ?></p>
                <p><strong>Citizenship:</strong> <?php echo $app['citizen_number']; ?></p>
                <p><strong>Phone:</strong> <?php echo $app['mobile']; ?></p>
                <p><strong>Email:</strong> <?php echo $app['email']; ?></p>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="data-card p-4">
            <h5 class="text-primary mb-3">Full Application Data</h5>
            
            <?php 
            // Try to decode the full json blob if it exists
            $fullData = json_decode($app['full_data'] ?? '{}', true); 
            if($fullData && is_array($fullData)):
            ?>
            <div class="row">
                <?php foreach($fullData as $key => $value): ?>
                    <?php if(!empty($value) && !is_array($value)): ?>
                    <div class="col-md-6 mb-2">
                        <strong class="text-muted small text-uppercase"><?php echo str_replace('_', ' ', $key); ?></strong>
                        <div class="border-bottom pb-1"><?php echo htmlspecialchars($value); ?></div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p>No extended data available.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
}
include 'includes/footer.php'; 
?>
