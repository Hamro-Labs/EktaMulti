<?php include 'includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">KYC Applications</h1>
    </div>
</div>

<div class="data-card">
    <div class="card-header">
        <div class="d-flex justify-content-between w-100">
            <h6 class="card-title my-auto">Membership Requests</h6>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm" style="width: 150px;">
                    <option value="all">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Applicant Name</th>
                    <th>Citizenship No</th>
                    <th>Submitted On</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM kyc_applications ORDER BY submitted_at DESC");
                $apps = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if(count($apps) > 0):
                    foreach($apps as $app):
                ?>
                <tr>
                    <td>#<?php echo str_pad($app['id'], 5, '0', STR_PAD_LEFT); ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                             <img src="<?php echo !empty($app['photo']) ? '../' . $app['photo'] : 'https://ui-avatars.com/api/?name='.urlencode($app['name']); ?>" 
                             class="rounded-circle border" width="35" height="35">
                            <span class="fw-bold"><?php echo htmlspecialchars($app['name']); ?></span>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($app['citizen_number']); ?></td>
                    <td><?php echo date('M d, Y', strtotime($app['submitted_at'])); ?></td>
                    <td>
                        <div><i class="bi bi-phone"></i> <?php echo $app['mobile']; ?></div>
                        <small class="text-muted"><?php echo $app['district']; ?>, <?php echo $app['municipality']; ?></small>
                    </td>
                    <td>
                        <?php 
                        $statusClass = 'warning';
                        if($app['status'] == 'approved') $statusClass = 'success';
                        if($app['status'] == 'rejected') $statusClass = 'danger';
                        ?>
                        <span class="badge bg-<?php echo $statusClass; ?> text-uppercase"><?php echo $app['status']; ?></span>
                    </td>
                    <td>
                        <a href="view_kyc.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary" title="View Details"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="7" class="text-center py-5 text-muted">No KYC applications found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
