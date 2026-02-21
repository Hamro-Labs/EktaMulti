<?php include 'includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-sm-6">
        <h1 class="h3 mb-0 text-gray-800">Admin Users</h1>
    </div>
    <div class="col-sm-6 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="bi bi-person-plus-fill"></i> Add New Admin
        </button>
    </div>
</div>

<div class="data-card">
    <div class="card-header">
        <h6 class="card-title">System Administrators</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM users ORDER BY id ASC");
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($users as $user):
                ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="bg-light rounded-circle p-2 text-primary"><i class="bi bi-person-fill"></i></span>
                            <span class="fw-bold"><?php echo htmlspecialchars($user['username']); ?></span>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></td>
                    <td><span class="badge bg-info text-dark"><?php echo isset($user['role']) ? ucfirst($user['role']) : 'Admin'; ?></span></td>
                    <td><span class="text-muted small">Never</span></td> <!-- Placeholder for now -->
                    <td>
                        <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#resetPassModal<?php echo $user['id']; ?>" title="Reset Password"><i class="bi bi-key"></i></button>
                        <?php if($user['username'] !== 'admin'): // Prevent deleting main admin ?>
                        <a href="users.php?delete=<?php echo $user['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash"></i></a>
                        <?php endif; ?>

                        <!-- Reset Password Modal -->
                        <div class="modal fade" id="resetPassModal<?php echo $user['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Reset Password for <?php echo htmlspecialchars($user['username']); ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">New Password</label>
                                                <input type="password" class="form-control" name="new_password" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" name="reset_user_pass" class="btn btn-warning">Reset Password</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Admin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="password-wrapper-admin">
                            <input type="password" class="form-control" name="password" id="adminPassword" required>
                            <i class="bi bi-eye toggle-password-admin" id="toggleAdminPassword"></i>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select" name="role">
                            <option value="admin">Administrator</option>
                            <option value="editor">Editor</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="add_user" class="btn btn-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
// Inline Logic for simplicity in this turn
if(isset($_POST['add_user'])){
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo "<script>alert('Security token mismatch'); window.location.href='users.php';</script>";
        exit;
    }
    $u = sanitize_input($_POST['username']);
    $e = sanitize_input($_POST['email']);
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $r = sanitize_input($_POST['role']);
    
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    if($stmt->execute([$u, $e, $p, $r])) {
        echo "<script>window.location.href='users.php';</script>";
    }
}

if(isset($_POST['reset_user_pass'])){
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        echo "<script>alert('Security token mismatch'); window.location.href='users.php';</script>";
        exit;
    }
    $id = $_POST['user_id'];
    $p = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
    if($stmt->execute([$p, $id])) {
        echo "<script>alert('Password reset successfully'); window.location.href='users.php';</script>";
    }
}

if(isset($_GET['delete'])) {
    if (!verify_csrf_token($_GET['csrf_token'] ?? '')) {
        echo "<script>alert('Security token mismatch'); window.location.href='users.php';</script>";
        exit;
    }
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND username != 'admin'");
    $stmt->execute([$id]);
    echo "<script>window.location.href='users.php';</script>";
}
?>

<script>
    document.getElementById('toggleAdminPassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('adminPassword');
        const icon = this;
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>

<?php include 'includes/footer.php'; ?>
