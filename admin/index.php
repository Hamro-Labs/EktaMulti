<?php include 'includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="h3 mb-2 text-gray-800">Dashboard</h1>
        <p class="mb-4">Here's what's happening with your cooperative today.</p>

        <?php 
        $pending_count = count_pending_kyc();
        if ($pending_count > 0): 
        ?>
        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
            <div>
                <strong>Action Required:</strong> You have <strong><?php echo $pending_count; ?></strong> pending KYC application<?php echo $pending_count > 1 ? 's' : ''; ?> awaiting review.
                <a href="members.php" class="alert-link ms-2">View Applications &rarr;</a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php echo count(get_all_news()); ?></h3>
            <p>Recent News</p>
        </div>
        <div class="stat-icon" style="background: rgba(10, 141, 154, 0.1); color: var(--primary);">
            <i class="bi bi-newspaper"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php
            $stmt = $pdo->query("SELECT COUNT(*) FROM kyc_applications WHERE status='pending'");
            echo $stmt->fetchColumn();
            ?></h3>
            <p>Pending KYC</p>
        </div>
        <div class="stat-icon" style="background: rgba(255, 154, 60, 0.1); color: var(--secondary);">
            <i class="bi bi-person-exclamation"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php
            $stmt = $pdo->query("SELECT COUNT(*) FROM contacts");
            echo $stmt->fetchColumn();
            ?></h3>
            <p>New Messages</p>
        </div>
        <div class="stat-icon" style="background: rgba(46, 204, 113, 0.1); color: #2ecc71;">
            <i class="bi bi-envelope"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <h3><?php
            $stmt = $pdo->query("SELECT COUNT(*) FROM members");
            echo $stmt->fetchColumn();
            ?></h3>
            <p>Total Members</p>
        </div>
        <div class="stat-icon" style="background: rgba(156, 39, 176, 0.1); color: #9c27b0;">
            <i class="bi bi-people"></i>
        </div>
    </div>
</div>

<div class="row">
    <!-- Recent Applications -->
    <div class="col-lg-8 mb-4">
        <div class="data-card h-100">
            <div class="card-header">
                <h6 class="card-title">Recent KYC Applications</h6>
                <a href="members.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM kyc_applications ORDER BY submitted_at DESC LIMIT 5");
                        $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        
                        if(count($applications) > 0):
                            foreach($applications as $app):
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($app['name']); ?>&background=random" class="rounded-circle" width="30" height="30" alt="">
                                    <span class="fw-medium"><?php echo htmlspecialchars($app['name']); ?></span>
                                </div>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($app['submitted_at'])); ?></td>
                            <td><?php echo htmlspecialchars($app['mobile']); ?></td>
                            <td>
                                <span class="badge bg-warning text-dark"><?php echo ucfirst($app['status']); ?></span>
                            </td>
                            <td>
                                <a href="view_kyc.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-light"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                        <?php 
                            endforeach;
                        else:
                        ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No pending applications</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-4 mb-4">
        <div class="data-card h-100">
            <div class="card-header">
                <h6 class="card-title">Quick Actions</h6>
            </div>
            <div class="p-3">
                <a href="news.php?action=create" class="d-flex align-items-center gap-3 p-3 bg-light rounded mb-3 text-decoration-none text-dark">
                    <div class="bg-primary text-white rounded p-2"><i class="bi bi-pencil-square"></i></div>
                    <div>
                        <h6 class="m-0 fw-bold">Post News</h6>
                        <small class="text-muted">Share updates with members</small>
                    </div>
                </a>
                <a href="gallery.php" class="d-flex align-items-center gap-3 p-3 bg-light rounded mb-3 text-decoration-none text-dark">
                    <div class="bg-success text-white rounded p-2"><i class="bi bi-camera-fill"></i></div>
                    <div>
                        <h6 class="m-0 fw-bold">Upload Photos</h6>
                        <small class="text-muted">Update project gallery</small>
                    </div>
                </a>
                <a href="backup.php" class="d-flex align-items-center gap-3 p-3 bg-light rounded text-decoration-none text-dark">
                    <div class="bg-danger text-white rounded p-2"><i class="bi bi-database-fill-down"></i></div>
                    <div>
                        <h6 class="m-0 fw-bold">Backup Data</h6>
                        <small class="text-muted">Secure system database</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>