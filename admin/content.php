<?php include 'includes/header.php'; ?>

<?php
$message = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM content WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Content record deleted successfully.";
    } catch (PDOException $e) {
        $error = "Error deleting content: " . $e->getMessage();
    }
}

// Handle Add / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nepali_content = $_POST['nepali_content'] ?? '';
    $english_content = $_POST['english_content'] ?? '';
    $related = sanitize_input($_POST['related'] ?? '');
    $page = sanitize_input($_POST['page'] ?? '');
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    try {
        if ($id > 0) {
            $stmt = $pdo->prepare("UPDATE content SET nepali_content = ?, english_content = ?, related = ?, page = ? WHERE id = ?");
            $stmt->execute([$nepali_content, $english_content, $related, $page, $id]);
            $message = "Content updated successfully.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO content (nepali_content, english_content, related, page) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nepali_content, $english_content, $related, $page]);
            $message = "New content entry created.";
        }
    } catch (PDOException $e) {
        $error = "Error saving content: " . $e->getMessage();
    }
}

// Fetch single record for editing
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM content WHERE id = ?");
    $stmt->execute([$id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch all content
$stmt = $pdo->query("SELECT * FROM content ORDER BY page ASC, related ASC");
$contents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get unique pages for the filter dropdown
$pages_stmt = $pdo->query("SELECT DISTINCT page FROM content ORDER BY page ASC");
$distinct_pages = $pages_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<style>
    .content-card { border: none; border-radius: 12px; transition: all 0.3s ease; }
    .content-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    .table thead th { background: #f8f9fa; border-top: none; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; color: #6c757d; }
    .badge-page { background: #e3f2fd; color: #0d47a1; font-weight: 600; padding: 0.5em 0.8em; border-radius: 6px; }
    .related-key { font-family: 'Courier New', Courier, monospace; color: #d63384; background: #fff0f6; padding: 2px 6px; border-radius: 4px; font-size: 0.85rem; }
    .content-preview { font-size: 0.9rem; color: #495057; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: all 0.2s; }
    .btn-edit { background: #e7f3ff; color: #007bff; border: none; text-decoration: none; }
    .btn-edit:hover { background: #007bff; color: white; }
    .btn-delete { background: #fff1f0; color: #ff4d4f; border: none; text-decoration: none; }
    .btn-delete:hover { background: #ff4d4f; color: white; }
    .search-group .input-group-text { background: white; border-right: none; color: #adb5bd; }
    .search-group .form-control { border-left: none; }
    .search-group .form-control:focus { box-shadow: none; border-color: #dee2e6; }
    .sticky-form { position: sticky; top: 1rem; }
    .lang-label { font-size: 0.7rem; font-weight: 700; color: #999; margin-bottom: 3px; display: block; }
    .x-small { font-size: 0.75rem; }
</style>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h2 class="h3 mb-1 text-dark fw-bold">Content Architecture</h2>
            <p class="text-muted small mb-0">Manage multi-language translations across the entire platform.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button class="btn btn-primary d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#editFormCollapse">
                <i class="bi bi-plus-lg me-1"></i> New Entry
            </button>
        </div>
    </div>

    <!-- Status Messages -->
    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div><?php echo $message; ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?php echo $error; ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Main Form (Left on Desktop) -->
        <div class="col-lg-4 mb-4">
            <div class="collapse d-lg-block" id="editFormCollapse">
                <div class="card content-card shadow-sm sticky-form">
                    <div class="card-header bg-white py-3 border-0">
                        <h5 class="fw-bold mb-0 text-primary">
                            <i class="bi <?php echo $edit_data ? 'bi-pencil-square' : 'bi-plus-circle-dotted'; ?> me-2"></i>
                            <?php echo $edit_data ? 'Update Translation' : 'New Content Item'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="contentForm">
                            <?php if ($edit_data): ?>
                                <input type="hidden" name="id" value="<?php echo $edit_data['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Scope / Page</label>
                                <input type="text" class="form-control form-control-sm" name="page" list="pageOptions" placeholder="e.g. index, about, static" value="<?php echo htmlspecialchars($edit_data['page'] ?? ''); ?>" required>
                                <datalist id="pageOptions">
                                    <option value="index">
                                    <option value="about">
                                    <option value="contact">
                                    <option value="services">
                                    <option value="header">
                                    <option value="footer">
                                </datalist>
                                <div class="form-text x-small">Where does this content appear?</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Unique Identifer (Related Key)</label>
                                <input type="text" class="form-control form-control-sm font-monospace" name="related" placeholder="e.g. hero_banner_title" value="<?php echo htmlspecialchars($edit_data['related'] ?? ''); ?>" required>
                                <div class="form-text x-small">Unique key used in code to fetch this text.</div>
                            </div>

                            <hr class="my-3 opacity-50">

                            <div class="mb-3">
                                <label class="form-label lang-label">NEPALI TRANSLATION</label>
                                <textarea class="form-control small" name="nepali_content" rows="4" placeholder="नेपाली सामग्री यहाँ लेख्नुहोस्..." required><?php echo htmlspecialchars($edit_data['nepali_content'] ?? ''); ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label lang-label">ENGLISH TRANSLATION</label>
                                <textarea class="form-control small" name="english_content" rows="4" placeholder="Write English content here..." required><?php echo htmlspecialchars($edit_data['english_content'] ?? ''); ?></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save2 me-1"></i> <?php echo $edit_data ? 'Sync Changes' : 'Create Entry'; ?>
                                </button>
                                <?php if ($edit_data): ?>
                                    <a href="content.php" class="btn btn-light border text-muted">Discard Edit</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Table (Right on Desktop) -->
        <div class="col-lg-8">
            <div class="card content-card shadow-sm border-0">
                <div class="card-header bg-white py-3 border-0 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <h5 class="fw-bold mb-0">Translation Repository</h5>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm w-auto" id="pageFilter">
                            <option value="">All Pages</option>
                            <?php foreach ($distinct_pages as $p): ?>
                                <option value="<?php echo htmlspecialchars($p); ?>"><?php echo ucfirst(htmlspecialchars($p)); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="input-group input-group-sm search-group" style="max-width: 250px;">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" id="contentSearch" class="form-control" placeholder="Search keys or text...">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 700px; overflow-y: auto;">
                        <table class="table table-hover align-middle mb-0" id="contentTable">
                            <thead>
                                <tr>
                                    <th class="ps-4">Scope & Key</th>
                                    <th>Content Bundles (NE/EN)</th>
                                    <th width="120" class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($contents)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="bi bi-folder-x fs-1 opacity-25 d-block mb-3"></i>
                                                <p>No translations found in the database.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($contents as $c): ?>
                                        <tr class="content-row" data-page="<?php echo htmlspecialchars($c['page']); ?>">
                                            <td class="ps-4">
                                                <div class="mb-1"><span class="badge-page small shadow-xs"><?php echo htmlspecialchars($c['page']); ?></span></div>
                                                <span class="related-key small"><?php echo htmlspecialchars($c['related']); ?></span>
                                            </td>
                                            <td>
                                                <div class="mb-2">
                                                    <span class="lang-label">NEPALI</span>
                                                    <div class="content-preview mb-1" title="<?php echo htmlspecialchars($c['nepali_content']); ?>">
                                                        <?php echo htmlspecialchars($c['nepali_content']); ?>
                                                    </div>
                                                </div>
                                                <div>
                                                    <span class="lang-label">ENGLISH</span>
                                                    <div class="content-preview text-muted" title="<?php echo htmlspecialchars($c['english_content']); ?>">
                                                        <?php echo htmlspecialchars($c['english_content']); ?>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center pe-4">
                                                <div class="d-flex justify-content-center gap-2">
                                                    <a href="?edit=<?php echo $c['id']; ?>" class="action-btn btn-edit" title="Edit Translation">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo $c['id']; ?>" class="action-btn btn-delete" 
                                                       onclick="return confirm('Permanently delete this key-value bundle?')" title="Remove">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-2 px-4 text-muted small">
                    <span id="recordCount"><?php echo count($contents); ?></span> total content keys managed.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('contentSearch');
    const filterSelect = document.getElementById('pageFilter');
    const tableRows = document.querySelectorAll('.content-row');
    const recordCountDisplay = document.getElementById('recordCount');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const filterPage = filterSelect.value;
        let visibleCount = 0;

        tableRows.forEach(row => {
            const page = row.getAttribute('data-page');
            const rowText = row.innerText.toLowerCase();
            
            const matchesSearch = rowText.includes(searchTerm);
            const matchesFilter = !filterPage || page === filterPage;

            if (matchesSearch && matchesFilter) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        recordCountDisplay.innerText = visibleCount;
    }

    searchInput.addEventListener('input', filterTable);
    filterSelect.addEventListener('change', filterTable);
});
</script>

<?php include 'includes/footer.php'; ?>