<?php include 'includes/header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $updates = [];
    foreach ($_POST as $key => $value) {
        if ($key !== 'update_settings') {
            $updates[$key] = sanitize_input($value);
        }
    }
    foreach ($updates as $key => $value) {
        $stmt = $pdo->prepare("INSERT INTO settings (key_name, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value = ?");
        $stmt->execute([$key, $value, $value]);
    }
    echo "<div class='alert alert-success m-4'>Settings updated successfully!</div>";
}

// Get current settings
$settings = [];
$setting_keys = ['phone', 'email', 'address_ne', 'address_en', 'org_name_ne', 'org_name_en', 'tagline_ne', 'tagline_en'];
foreach ($setting_keys as $key) {
    $settings[$key] = get_setting($key);
}
?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">Global Settings</h1>
    </div>
</div>

<form method="POST">
    <div class="row">
        <!-- Organization Info -->
        <div class="col-md-6 mb-4">
            <div class="data-card h-100 p-4">
                <h5 class="card-title mb-4 text-primary">Organization Identity</h5>
                <div class="mb-3">
                    <label class="form-label">Organization Name (English)</label>
                    <input type="text" class="form-control" name="org_name_en" value="<?php echo htmlspecialchars($settings['org_name_en']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Organization Name (Nepali)</label>
                    <input type="text" class="form-control" name="org_name_ne" value="<?php echo htmlspecialchars($settings['org_name_ne']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tagline (English)</label>
                    <input type="text" class="form-control" name="tagline_en" value="<?php echo htmlspecialchars($settings['tagline_en']); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Tagline (Nepali)</label>
                    <input type="text" class="form-control" name="tagline_ne" value="<?php echo htmlspecialchars($settings['tagline_ne']); ?>" required>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-md-6 mb-4">
            <div class="data-card h-100 p-4">
                <h5 class="card-title mb-4 text-primary">Contact Details</h5>
                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                        <input type="text" class="form-control" name="phone" value="<?php echo htmlspecialchars($settings['phone']); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($settings['email']); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address (English)</label>
                    <textarea class="form-control" name="address_en" rows="3" required><?php echo htmlspecialchars($settings['address_en']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Address (Nepali)</label>
                    <textarea class="form-control" name="address_ne" rows="3" required><?php echo htmlspecialchars($settings['address_ne']); ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="text-end">
        <button type="submit" name="update_settings" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> Save Changes</button>
    </div>
</form>

<?php include 'includes/footer.php'; ?>