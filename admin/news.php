<?php include 'includes/header.php'; ?>

<?php
$action = $_GET['action'] ?? 'list';
$edit_id = $_GET['id'] ?? null;
$edit_data = null;

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_news'])) {
        $title_ne = sanitize_input($_POST['title_ne']);
        $title_en = sanitize_input($_POST['title_en']);
        $content_ne = sanitize_input($_POST['content_ne']);
        $content_en = sanitize_input($_POST['content_en']);
        
        // Handle Image Upload
        $image_path = $_POST['existing_image'] ?? '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploaded = upload_image($_FILES['image'], '../uploads/');
            if($uploaded) {
                $image_path = str_replace('../', '', $uploaded);
            }
        }

        if ($edit_id) {
            $stmt = $pdo->prepare("UPDATE news SET title_ne=?, title_en=?, content_ne=?, content_en=?, image=? WHERE id=?");
            $stmt->execute([$title_ne, $title_en, $content_ne, $content_en, $image_path, $edit_id]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO news (title_ne, title_en, content_ne, content_en, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title_ne, $title_en, $content_ne, $content_en, $image_path]);
        }
        echo "<script>window.location.href='news.php';</script>";
        exit;
    }
    
    if (isset($_POST['delete_news'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM news WHERE id=?");
        $stmt->execute([$id]);
        echo "<script>window.location.href='news.php';</script>";
        exit;
    }
}

// Fetch for Edit
if ($action === 'edit' && $edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE id=?");
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">News & Notices</h1>
    </div>
    <div class="col-sm-6 text-end">
        <?php if($action === 'list'): ?>
        <a href="news.php?action=create" class="btn btn-primary"><i class="bi bi-pencil-square"></i> Post New Article</a>
        <?php else: ?>
        <a href="news.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Back to List</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($action === 'create' || $action === 'edit'): ?>
<div class="data-card p-4">
    <h5 class="card-title text-primary mb-4"><?php echo $action === 'edit' ? 'Edit Article' : 'Create New Article'; ?></h5>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="existing_image" value="<?php echo $edit_data['image'] ?? ''; ?>">
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Title (English)</label>
                <input type="text" class="form-control" name="title_en" value="<?php echo htmlspecialchars($edit_data['title_en'] ?? ''); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Title (Nepali)</label>
                <input type="text" class="form-control" name="title_ne" value="<?php echo htmlspecialchars($edit_data['title_ne'] ?? ''); ?>" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Content (English)</label>
                <textarea class="form-control" name="content_en" rows="6" required><?php echo htmlspecialchars($edit_data['content_en'] ?? ''); ?></textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Content (Nepali)</label>
                <textarea class="form-control" name="content_ne" rows="6" required><?php echo htmlspecialchars($edit_data['content_ne'] ?? ''); ?></textarea>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Featured Image</label>
            <input type="file" class="form-control" name="image" accept="image/*">
            <?php if(!empty($edit_data['image'])): ?>
            <div class="mt-2">
                <img src="<?php echo '../' . $edit_data['image']; ?>" height="100" class="rounded border">
                <small class="d-block text-muted">Current Image</small>
            </div>
            <?php endif; ?>
        </div>

        <button type="submit" name="save_news" class="btn btn-primary btn-lg px-5">Publish Article</button>
    </form>
</div>
<?php else: ?>

<div class="row">
    <?php
    $news_items = get_all_news(50);
    if(empty($news_items)):
    ?>
    <div class="col-12 text-center py-5">
        <p class="text-muted">No news articles found.</p>
    </div>
    <?php else: foreach($news_items as $news): ?>
    <div class="col-md-6 col-xl-4 mb-4">
        <div class="data-card h-100">
            <?php if(!empty($news['image'])): ?>
            <div style="height: 200px; background: url('../<?php echo $news['image']; ?>') center/cover;"></div>
            <?php endif; ?>
            <div class="p-3">
                <div class="d-flex justify-content-between text-muted small mb-2">
                    <span><?php echo date('M d, Y', strtotime($news['date_posted'])); ?></span>
                </div>
                <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($news['title_en']); ?></h5>
                <p class="text-muted small"><?php echo htmlspecialchars(substr($news['content_en'], 0, 100)) . '...'; ?></p>
                
                <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                    <a href="news.php?action=edit&id=<?php echo $news['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form method="POST" onsubmit="return confirm('Delete this article?');">
                        <input type="hidden" name="id" value="<?php echo $news['id']; ?>">
                        <button type="submit" name="delete_news" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; endif; ?>
</div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>