<?php include 'includes/header.php'; ?>

<?php
$action = $_GET['action'] ?? 'list';
$edit_id = $_GET['id'] ?? null;
$edit_data = null;
$success_msg = '';
$error_msg = '';

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // === CREATE or UPDATE ===
    if (isset($_POST['save_member'])) {
        $name_ne = sanitize_input($_POST['name_ne']);
        $name_en = sanitize_input($_POST['name_en']);
        $position_ne = sanitize_input($_POST['position_ne']);
        $position_en = sanitize_input($_POST['position_en']);
        $type = sanitize_input($_POST['type']);
        $email = sanitize_input($_POST['email'] ?? '');
        $phone = sanitize_input($_POST['phone'] ?? '');
        $display_order = intval($_POST['display_order'] ?? 0);
        $member_id = $_POST['member_id'] ?? null;


        // Handle Photo Upload
        $photo_path = $_POST['existing_photo'] ?? '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploaded = upload_image($_FILES['photo'], '../uploads/team/');
            if ($uploaded) {
                // Delete old photo if replacing
                if (!empty($photo_path) && file_exists('../' . $photo_path)) {
                    @unlink('../' . $photo_path);
                }
                $photo_path = str_replace('../', '', $uploaded);
            }
        }

        if ($member_id) {
            // UPDATE
            $stmt = $pdo->prepare("UPDATE teams SET name_ne=?, name_en=?, position_ne=?, position_en=?, type=?, email=?, phone=?, photo=?, display_order=? WHERE id=?");
            $stmt->execute([$name_ne, $name_en, $position_ne, $position_en, $type, $email, $phone, $photo_path, $display_order, $member_id]);
            $success_msg = 'Member updated successfully!';
        } else {
            // CREATE
            $stmt = $pdo->prepare("INSERT INTO teams (name_ne, name_en, position_ne, position_en, type, email, phone, photo, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name_ne, $name_en, $position_ne, $position_en, $type, $email, $phone, $photo_path, $display_order]);
            $success_msg = 'Member added successfully!';
        }
        echo "<script>window.location.href='teams.php?msg=" . urlencode($success_msg) . "';</script>";
        exit;
    }

    // === DELETE ===
    if (isset($_POST['delete_member'])) {
        $id = intval($_POST['id']);
        // Get photo path to delete file
        $stmt = $pdo->prepare("SELECT photo FROM teams WHERE id=?");
        $stmt->execute([$id]);
        $member = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($member && !empty($member['photo']) && file_exists('../' . $member['photo'])) {
            @unlink('../' . $member['photo']);
        }
        $stmt = $pdo->prepare("DELETE FROM teams WHERE id=?");
        $stmt->execute([$id]);
        echo "<script>window.location.href='teams.php?msg=" . urlencode('Member deleted successfully!') . "';</script>";
        exit;
    }
}

// Fetch for Edit
if ($action === 'edit' && $edit_id) {
    $stmt = $pdo->prepare("SELECT * FROM teams WHERE id=?");
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$edit_data) {
        echo "<script>window.location.href='teams.php?msg=" . urlencode('Member not found!') . "';</script>";
        exit;
    }
}

// Check for success message
if (isset($_GET['msg'])) {
    $success_msg = htmlspecialchars($_GET['msg']);
}

// Position presets for dropdown
$position_presets = [
    'अध्यक्ष' => 'Chairperson (अध्यक्ष)',
    'उपाध्यक्ष' => 'Vice Chairperson (उपाध्यक्ष)',
    'कोषाध्यक्ष' => 'Treasurer (कोषाध्यक्ष)',
    'सचिव' => 'Secretary (सचिव)',
    'सदस्य' => 'Member (सदस्य)',
    'प्रबन्धक' => 'Manager (प्रबन्धक)',
    'लेखापाल' => 'Accountant (लेखापाल)',
    'सहायक' => 'Assistant (सहायक)',
];

/**
 * Reusable table renderer function
 * Defined here at the top level so it is available everywhere.
 */
function render_team_table($members, $type_badges) {
    if (empty($members)):
?>
    <div class="text-center py-5">
        <i class="bi bi-people" style="font-size: 3rem; color: #ccc;"></i>
        <p class="text-muted mt-2">No members found in this category.</p>
        <a href="teams.php?action=create" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Add First Member
        </a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Type</th>
                    <th>Contact</th>
                    <th style="width: 80px;">Order</th>
                    <th style="width: 130px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($members as $member):
                    $badge = $type_badges[$member['type']] ?? ['bg' => 'secondary', 'icon' => 'bi-person', 'label' => $member['type']];
                ?>
                <tr>
                    <td>
                        <?php if (!empty($member['photo']) && file_exists('../' . $member['photo'])): ?>
                            <img src="../<?php echo htmlspecialchars($member['photo']); ?>"
                             class="rounded-circle" width="45" height="45" style="object-fit: cover;">
                        <?php else: ?>
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($member['name_en'] ?: $member['name_ne']); ?>&background=077A85&color=fff&size=45"
                                 class="rounded-circle" width="45" height="45">
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="fw-bold"><?php echo htmlspecialchars($member['name_en'] ?: $member['name_ne']); ?></span>
                        <div class="small text-muted"><?php echo htmlspecialchars($member['name_ne']); ?></div>
                    </td>
                    <td>
                        <span class="text-muted"><?php echo htmlspecialchars($member['position_en'] ?: $member['position_ne']); ?></span>
                        <div class="small text-muted"><?php echo htmlspecialchars($member['position_ne']); ?></div>
                    </td>
                    <td>
                        <span class="badge bg-<?php echo $badge['bg']; ?>">
                            <i class="bi <?php echo $badge['icon']; ?> me-1"></i>
                            <?php echo $badge['label']; ?>
                        </span>
                    </td>
                    <td>
                        <div class="small">
                            <?php if (!empty($member['email'])): ?>
                                <div><i class="bi bi-envelope text-muted me-1"></i><?php echo htmlspecialchars($member['email']); ?></div>
                            <?php endif; ?>
                            <?php if (!empty($member['phone'])): ?>
                                <div><i class="bi bi-phone text-muted me-1"></i><?php echo htmlspecialchars($member['phone']); ?></div>
                            <?php endif; ?>
                            <?php if (empty($member['email']) && empty($member['phone'])): ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark"><?php echo intval($member['display_order']); ?></span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="teams.php?action=edit&id=<?php echo $member['id']; ?>"
                               class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete <?php echo htmlspecialchars(addslashes($member['name_en'] ?: $member['name_ne'])); ?>? This action cannot be undone.');" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                <button type="submit" name="delete_member"
                                        class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif;
}
?>

<!-- Page Header Overlay -->
<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">Team & Board Management</h1>
        <p class="text-muted small mb-0">Manage board of directors, account committee & staff members</p>
    </div>
    <div class="col-sm-6 text-end">
        <?php if ($action === 'list'): ?>
            <a href="teams.php?action=create" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New Member
            </a>
        <?php else: ?>
            <a href="teams.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Success / Error Messages -->
<?php if ($success_msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-2"></i><?php echo $success_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error_msg): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i><?php echo $error_msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>


<?php if ($action === 'create' || $action === 'edit'): ?>
<!-- ===================== CREATE / EDIT FORM ===================== -->
<div class="data-card p-4">
    <h5 class="card-title mb-4" style="color: var(--primary);">
        <i class="bi bi-<?php echo $action === 'edit' ? 'pencil-square' : 'person-plus'; ?> me-2"></i>
        <?php echo $action === 'edit' ? 'Edit Member' : 'Add New Member'; ?>
    </h5>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="member_id" value="<?php echo $edit_data['id'] ?? ''; ?>">
        <input type="hidden" name="existing_photo" value="<?php echo $edit_data['photo'] ?? ''; ?>">

        <!-- Row 1: Names -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Full Name (English) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name_en"
                       value="<?php echo htmlspecialchars($edit_data['name_en'] ?? ''); ?>"
                       placeholder="e.g. Ram Bahadur Shrestha" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Full Name (Nepali) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name_ne"
                       value="<?php echo htmlspecialchars($edit_data['name_ne'] ?? ''); ?>"
                       placeholder="e.g. राम बहादुर श्रेष्ठ" required>
            </div>
        </div>

        <!-- Row 2: Position + Type -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Position <span class="text-danger">*</span></label>
                <select class="form-select" id="positionSelect" onchange="handlePositionChange(this)">
                    <option value="">-- Select or type below --</option>
                    <?php foreach ($position_presets as $val => $label): ?>
                        <option value="<?php echo $val; ?>" <?php echo (($edit_data['position_ne'] ?? '') === $val) ? 'selected' : ''; ?>>
                            <?php echo $label; ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="__custom__">✏️ Custom position...</option>
                </select>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-semibold">Position (En) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="position_en" id="positionInputEn"
                       value="<?php echo htmlspecialchars($edit_data['position_en'] ?? ''); ?>"
                       placeholder="Position in English" required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label fw-semibold">Position (Ne) <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="position_ne" id="positionInputNe"
                       value="<?php echo htmlspecialchars($edit_data['position_ne'] ?? ''); ?>"
                       placeholder="Position in Nepali" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Member Type <span class="text-danger">*</span></label>
                <select class="form-select" name="type" required>
                    <option value="board" <?php echo (($edit_data['type'] ?? '') === 'board') ? 'selected' : ''; ?>>
                        🏛️ Board of Directors (सञ्चालक समिति)
                    </option>
                    <option value="account_committee" <?php echo (($edit_data['type'] ?? '') === 'account_committee') ? 'selected' : ''; ?>>
                        📊 Account Committee (लेखा समिति)
                    </option>
                    <option value="staff" <?php echo (($edit_data['type'] ?? '') === 'staff') ? 'selected' : ''; ?>>
                        👤 Staff / Employee (कर्मचारी)
                    </option>
                </select>
            </div>
        </div>

        <!-- Row 3: Photo -->
        <div class="mb-3">
            <label class="form-label fw-semibold">Profile Photo</label>
            <input type="file" class="form-control" name="photo" accept="image/*" id="photoInput">
            <div class="form-text">Recommended: Square image, at least 200×200px. Max 5MB.</div>

            <div class="d-flex align-items-center gap-3 mt-2" id="photoPreviewArea">
                <?php if (!empty($edit_data['photo'])): ?>
                    <div>
                        <img src="../<?php echo htmlspecialchars($edit_data['photo']); ?>"
                             class="rounded-circle border" width="80" height="80"
                             style="object-fit: cover;" id="currentPhoto">
                        <small class="d-block text-muted mt-1">Current photo</small>
                    </div>
                <?php endif; ?>
                <div id="newPhotoPreview" style="display:none;">
                    <img src="" class="rounded-circle border" width="80" height="80"
                         style="object-fit: cover;" id="previewImg">
                    <small class="d-block text-muted mt-1">New photo</small>
                </div>
            </div>
        </div>

        <!-- Row 4: Contact Info -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control" name="email"
                           value="<?php echo htmlspecialchars($edit_data['email'] ?? ''); ?>"
                           placeholder="email@example.com">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Phone</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                    <input type="text" class="form-control" name="phone"
                           value="<?php echo htmlspecialchars($edit_data['phone'] ?? ''); ?>"
                           placeholder="98XXXXXXXX">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Display Order</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-sort-numeric-down"></i></span>
                    <input type="number" class="form-control" name="display_order"
                           value="<?php echo intval($edit_data['display_order'] ?? 0); ?>"
                           min="0" placeholder="0">
                </div>
                <div class="form-text">Lower number = appears first</div>
            </div>
        </div>

        <!-- Submit -->
        <div class="d-flex gap-2 mt-3">
            <button type="submit" name="save_member" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-check-lg me-2"></i>
                <?php echo $action === 'edit' ? 'Update Member' : 'Save Member'; ?>
            </button>
            <a href="teams.php" class="btn btn-outline-secondary btn-lg px-4">Cancel</a>
        </div>
    </form>
</div>

<script>
// Position dropdown → input sync
function handlePositionChange(select) {
    const inputNe = document.getElementById('positionInputNe');
    const inputEn = document.getElementById('positionInputEn');
    
    const presets = {
        'अध्यक्ष': 'Chairperson',
        'उपाध्यक्ष': 'Vice Chairperson',
        'कोषाध्यक्ष': 'Treasurer',
        'सचिव': 'Secretary',
        'सदस्य': 'Member',
        'प्रबन्धक': 'Manager',
        'लेखापाल': 'Accountant',
        'सहायक': 'Assistant'
    };

    if (select.value === '__custom__') {
        inputNe.value = '';
        inputEn.value = '';
        inputNe.focus();
    } else if (select.value) {
        inputNe.value = select.value;
        inputEn.value = presets[select.value] || '';
    }
}

// Photo preview
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('newPhotoPreview');
    const previewImg = document.getElementById('previewImg');
    if (file) {
        const reader = new FileReader();
        reader.onload = function(ev) {
            previewImg.src = ev.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
});

// Auto-set position input from select on page load (for edit)
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('positionSelect');
    const inputNe = document.getElementById('positionInputNe');
    if (inputNe.value && !select.value) {
        // Position exists but not in presets — keep it as custom
        select.value = '__custom__';
    }
});
</script>

<?php else: ?>
<!-- ===================== LIST VIEW ===================== -->

<?php
// Fetch all members grouped by type
$stmt = $pdo->query("SELECT * FROM teams ORDER BY display_order ASC, id ASC");
$all_members = $stmt->fetchAll(PDO::FETCH_ASSOC);

$board = array_filter($all_members, function($m) { return $m['type'] === 'board'; });
$account = array_filter($all_members, function($m) { return $m['type'] === 'account_committee'; });
$staff = array_filter($all_members, function($m) { return $m['type'] === 'staff'; });

// Type badge styles
$type_badges = [
    'board' => ['bg' => 'primary', 'icon' => 'bi-building', 'label' => 'Board of Directors'],
    'account_committee' => ['bg' => 'info', 'icon' => 'bi-calculator', 'label' => 'Account Committee'],
    'staff' => ['bg' => 'success', 'icon' => 'bi-person-workspace', 'label' => 'Staff'],
];
?>

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="data-card p-3 d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: rgba(7,122,133,0.1); color: var(--primary);">
                <i class="bi bi-building"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold"><?php echo count($board); ?></h4>
                <small class="text-muted">Board Members</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="data-card p-3 d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: rgba(13,202,240,0.1); color: #0dcaf0;">
                <i class="bi bi-calculator"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold"><?php echo count($account); ?></h4>
                <small class="text-muted">Account Committee</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="data-card p-3 d-flex align-items-center gap-3">
            <div class="stat-icon" style="background: rgba(27,155,75,0.1); color: var(--success, #1B9B4B);">
                <i class="bi bi-person-workspace"></i>
            </div>
            <div>
                <h4 class="mb-0 fw-bold"><?php echo count($staff); ?></h4>
                <small class="text-muted">Staff Members</small>
            </div>
        </div>
    </div>
</div>

<!-- Filter Tabs -->
<ul class="nav nav-tabs mb-0" id="teamTabs" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-all" type="button">
            All <span class="badge bg-secondary ms-1"><?php echo count($all_members); ?></span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-board" type="button">
            🏛️ Board <span class="badge bg-primary ms-1"><?php echo count($board); ?></span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-account" type="button">
            📊 Account <span class="badge bg-info ms-1"><?php echo count($account); ?></span>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-staff" type="button">
            👤 Staff <span class="badge bg-success ms-1"><?php echo count($staff); ?></span>
        </button>
    </li>
</ul>

<div class="data-card" style="border-top-left-radius: 0;">
    <div class="tab-content">
        <!-- All Members Tab -->
        <div class="tab-pane fade show active" id="tab-all">
            <?php render_team_table($all_members, $type_badges); ?>
        </div>
        <!-- Board Tab -->
        <div class="tab-pane fade" id="tab-board">
            <?php render_team_table($board, $type_badges); ?>
        </div>
        <!-- Account Tab -->
        <div class="tab-pane fade" id="tab-account">
            <?php render_team_table($account, $type_badges); ?>
        </div>
        <!-- Staff Tab -->
        <div class="tab-pane fade" id="tab-staff">
            <?php render_team_table($staff, $type_badges); ?>
        </div>
    </div>
</div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
