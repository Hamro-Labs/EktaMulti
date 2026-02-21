<?php include 'includes/header.php'; ?>

<?php
// Migration: Ensure the popup_notices table exists
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS popup_notices (
        id INT AUTO_INCREMENT PRIMARY KEY,
        image_path VARCHAR(255) NOT NULL,
        status ENUM('enabled', 'disabled') DEFAULT 'enabled',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Migration failed: " . $e->getMessage() . "</div>";
}

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete Notice
    if (isset($_POST['delete_notice'])) {
        $id = $_POST['notice_id'];
        $stmt = $pdo->prepare("SELECT image_path FROM popup_notices WHERE id = ?");
        $stmt->execute([$id]);
        $notice = $stmt->fetch();
        if ($notice) {
            if (file_exists('../' . $notice['image_path'])) {
                unlink('../' . $notice['image_path']);
            }
            $pdo->prepare("DELETE FROM popup_notices WHERE id = ?")->execute([$id]);
            echo "<div class='alert alert-success m-3'>Notice deleted successfully!</div>";
        }
    }

    // Toggle Status
    if (isset($_POST['toggle_status'])) {
        $id = $_POST['notice_id'];
        $new_status = $_POST['current_status'] === 'enabled' ? 'disabled' : 'enabled';
        $pdo->prepare("UPDATE popup_notices SET status = ? WHERE id = ?")->execute([$new_status, $id]);
        echo "<div class='alert alert-success m-3'>Notice status updated!</div>";
    }

    // Handle Image Upload (Multiple)
    if (isset($_POST['upload_notices'])) {
        if (isset($_FILES['notices']) && !empty($_FILES['notices']['name'][0])) {
            $files = $_FILES['notices'];
            $success_count = 0;
            $error_count = 0;

            for ($i = 0; $i < count($files['name']); $i++) {
                $file = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                ];

                if ($file['error'] === UPLOAD_ERR_OK) {
                    $image_path = upload_image($file, '../uploads/notices/');
                    if ($image_path) {
                        $db_path = str_replace('../', '', $image_path);
                        $stmt = $pdo->prepare("INSERT INTO popup_notices (image_path, status) VALUES (?, ?)");
                        $stmt->execute([$db_path, 'enabled']);
                        $success_count++;
                    } else {
                        $error_count++;
                    }
                } else {
                    $error_count++;
                }
            }

            if ($success_count > 0) {
                echo "<div class='alert alert-success m-3'>$success_count notice(s) uploaded successfully!</div>";
            }
            if ($error_count > 0) {
                echo "<div class='alert alert-danger m-3'>$error_count file(s) failed to upload.</div>";
            }
        }
    }
}

// Fetch all notices
$stmt = $pdo->query("SELECT * FROM popup_notices ORDER BY created_at DESC");
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">Popup Notices</h1>
        <p class="text-muted">Manage multiple notices that appear as popups on the website.</p>
    </div>
</div>

<div class="row">
    <!-- Upload Section -->
    <div class="col-lg-4 mb-4">
        <div class="data-card p-4">
            <h5 class="card-title mb-4 text-primary"><i class="bi bi-cloud-upload"></i> Upload New Notices</h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-4">
                    <label class="form-label fw-bold">Select Images</label>
                    <input type="file" class="form-control" name="notices[]" accept="image/*" multiple required>
                    <div class="form-text mt-2">
                        You can select multiple images at once. Recommended: High resolution JPG/PNG.
                    </div>
                </div>
                <button type="submit" name="upload_notices" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-plus-circle"></i> Upload Notices
                </button>
            </form>
        </div>
    </div>

    <!-- Notices List -->
    <div class="col-lg-8 mb-4">
        <div class="data-card p-4">
            <h5 class="card-title mb-4 text-primary"><i class="bi bi-images"></i> Manage Existing Notices</h5>
            
            <?php if (empty($notices)): ?>
                <div class="text-center py-5 bg-light rounded border border-dashed">
                    <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No notices uploaded yet.</p>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($notices as $notice): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="notice-card position-relative border rounded overflow-hidden shadow-sm bg-white h-100">
                                <div class="notice-thumb" style="height: 180px; position: relative;">
                                    <img src="../<?php echo $notice['image_path']; ?>" class="w-100 h-100" style="object-fit: cover;">
                                    <div class="notice-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center opacity-0 transition-all" style="background: rgba(0,0,0,0.5);">
                                        <a href="../<?php echo $notice['image_path']; ?>" target="_blank" class="btn btn-sm btn-light"><i class="bi bi-eye"></i> View Full</a>
                                    </div>
                                </div>
                                <div class="p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge <?php echo $notice['status'] === 'enabled' ? 'bg-success' : 'bg-secondary'; ?>">
                                            <?php echo strtoupper($notice['status']); ?>
                                        </span>
                                        <span class="text-muted small"><?php echo date('M d, Y', strtotime($notice['created_at'])); ?></span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <form method="POST" class="flex-grow-1">
                                            <input type="hidden" name="notice_id" value="<?php echo $notice['id']; ?>">
                                            <input type="hidden" name="current_status" value="<?php echo $notice['status']; ?>">
                                            <button type="submit" name="toggle_status" class="btn btn-sm <?php echo $notice['status'] === 'enabled' ? 'btn-outline-warning' : 'btn-outline-success'; ?> w-100">
                                                <i class="bi <?php echo $notice['status'] === 'enabled' ? 'bi-toggle-on' : 'bi-toggle-off'; ?>"></i> 
                                                <?php echo $notice['status'] === 'enabled' ? 'Disable' : 'Enable'; ?>
                                            </button>
                                        </form>
                                        <form method="POST" onsubmit="return confirm('Do you really want to delete this notice?');">
                                            <input type="hidden" name="notice_id" value="<?php echo $notice['id']; ?>">
                                            <button type="submit" name="delete_notice" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.notice-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0,0,0,0.08) !important;
}
.notice-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
}
.notice-card:hover .notice-overlay {
    opacity: 1 !important;
}
.notice-thumb img {
    transition: transform 0.5s ease;
}
.notice-card:hover .notice-thumb img {
    transform: scale(1.05);
}
.transition-all {
    transition: all 0.3s ease;
}
.border-dashed {
    border-style: dashed !important;
    border-width: 2px !important;
    background-color: #f8f9fc;
}
.data-card {
    border-radius: 15px;
    border: none;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
}
</style>

<?php include 'includes/footer.php'; ?>

