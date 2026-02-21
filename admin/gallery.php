<?php include 'includes/header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_image'])) {
        $title_ne = sanitize_input($_POST['title_ne']);
        $title_en = sanitize_input($_POST['title_en']);
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image_path = upload_image($_FILES['image'], '../uploads/');
            if($image_path) {
                $db_path = str_replace('../', '', $image_path);
                $stmt = $pdo->prepare("INSERT INTO gallery (title_ne, title_en, image_path) VALUES (?, ?, ?)");
                $stmt->execute([$title_ne, $title_en, $db_path]);
                echo "<div class='alert alert-success m-3'>Image uploaded successfully!</div>";
            } else {
                echo "<div class='alert alert-danger m-3'>Upload failed.</div>";
            }
        }
    }
    
    if (isset($_POST['delete_image'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if($row && file_exists('../' . $row['image_path'])) {
            unlink('../' . $row['image_path']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
        $stmt->execute([$id]);
        echo "<div class='alert alert-success m-3'>Image deleted.</div>";
    }
}
?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">Photo Gallery</h1>
    </div>
    <div class="col-sm-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="bi bi-cloud-upload"></i> Upload Photo
        </button>
    </div>
</div>

<div class="row">
    <?php 
    $gallery = get_all_gallery(100);
    if(empty($gallery)): 
    ?>
    <div class="col-12 text-center py-5">
        <p class="text-muted">No photos in gallery.</p>
    </div>
    <?php else: foreach($gallery as $item): ?>
    <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="data-card h-100 group-hover">
            <div class="position-relative overflow-hidden" style="height: 200px;">
                <img src="../<?php echo $item['image_path']; ?>" class="w-100 h-100" style="object-fit: cover; transition: transform 0.3s;">
            </div>
            <div class="p-3">
                <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($item['title_en']); ?></h6>
                <small class="text-muted d-block mb-3"><?php echo htmlspecialchars($item['title_ne']); ?></small>
                
                <form method="POST" onsubmit="return confirm('Delete this photo?');">
                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                    <button type="submit" name="delete_image" class="btn btn-sm btn-outline-danger w-100">Delete</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; endif; ?>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Upload New Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Image File</label>
                        <input type="file" class="form-control" name="image" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Caption (English)</label>
                        <input type="text" class="form-control" name="title_en" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Caption (Nepali)</label>
                        <input type="text" class="form-control" name="title_ne" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_image" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>