<?php include 'includes/header.php'; ?>

<?php
// Handle Delete
if (isset($_POST['delete_contact'])) {
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
    if ($stmt->execute([$id])) {
        echo "<script>window.location.href='contacts.php';</script>";
        exit;
    }
}

// Get all contacts
$stmt = $pdo->query("SELECT * FROM contacts ORDER BY submitted_at DESC");
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">Inbound Inquiries</h1>
    </div>
</div>

<div class="data-card">
    <div class="card-header">
        <h6 class="card-title">Messages</h6>
    </div>
    <div class="p-0">
        <?php if (empty($contacts)): ?>
        <div class="text-center py-5">
            <i class="bi bi-inbox display-1 text-muted"></i>
            <p class="mt-3 text-muted">No messages found.</p>
        </div>
        <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($contacts as $contact): ?>
            <div class="list-group-item p-4">
                <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                    <h5 class="mb-1 fw-bold text-primary"><?php echo htmlspecialchars($contact['subject']); ?></h5>
                    <small class="text-muted"><i class="bi bi-clock"></i> <?php echo date('M d, Y H:i', strtotime($contact['submitted_at'])); ?></small>
                </div>
                <div class="mb-2">
                    <span class="badge bg-light text-dark border me-2"><i class="bi bi-person"></i> <?php echo htmlspecialchars($contact['name']); ?></span>
                    <span class="badge bg-light text-dark border me-2"><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($contact['email']); ?></span>
                    <span class="badge bg-light text-dark border"><i class="bi bi-phone"></i> <?php echo htmlspecialchars($contact['phone']); ?></span>
                </div>
                <p class="mb-3 text-secondary bg-light p-3 rounded">
                    <?php echo nl2br(htmlspecialchars($contact['message'])); ?>
                </p>
                
                <div class="d-flex gap-2">
                    <a href="mailto:<?php echo htmlspecialchars($contact['email']); ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-reply"></i> Reply</a>
                    <form method="POST" onsubmit="return confirm('Delete this message permanently?');">
                        <input type="hidden" name="id" value="<?php echo $contact['id']; ?>">
                        <button type="submit" name="delete_contact" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>