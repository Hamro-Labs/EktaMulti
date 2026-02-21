<?php include 'includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">Video Gallery</h1>
    </div>
    <div class="col-sm-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addVideoModal">
            <i class="bi bi-plus-lg"></i> Add New Video
        </button>
    </div>
</div>

<div class="row">
    <?php
    $stmt = $pdo->query("SELECT * FROM videos ORDER BY created_at DESC");
    $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($videos) > 0):
        foreach($videos as $video):
            // Simple logic to extract youtube ID for thumbnail
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video['video_url'], $matches);
            $thumbnail = isset($matches[1]) ? "https://img.youtube.com/vi/{$matches[1]}/mqdefault.jpg" : 'https://via.placeholder.com/320x180?text=No+Thumbnail';
    ?>
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="data-card h-100">
            <div class="position-relative">
                <img src="<?php echo $thumbnail; ?>" class="w-100" style="height: 200px; object-fit: cover;">
                <a href="<?php echo htmlspecialchars($video['video_url']); ?>" target="_blank" class="position-absolute top-50 start-50 translate-middle btn btn-light rounded-circle p-3">
                    <i class="bi bi-play-fill fs-4 text-danger"></i>
                </a>
            </div>
            <div class="p-3">
                <h5 class="fw-bold mb-2"><?php echo htmlspecialchars($video['title']); ?></h5>
                <p class="text-muted small mb-3"><?php echo htmlspecialchars(substr($video['description'], 0, 100)) . '...'; ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted"><i class="bi bi-calendar"></i> <?php echo date('M d, Y', strtotime($video['created_at'])); ?></small>
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; else: ?>
    <div class="col-12 text-center py-5">
        <div class="text-muted">
            <i class="bi bi-film display-1"></i>
            <p class="mt-3">No videos added yet.</p>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Add Video Modal -->
<div class="modal fade" id="addVideoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Video</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="process_video.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label class="form-label">Video Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Video URL (YouTube)</label>
                        <input type="url" class="form-control" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Video</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
