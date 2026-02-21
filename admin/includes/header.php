<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Ensure functions is loaded (assuming parent dir)
if (!defined('FUNCTIONS_LOADED')) {
    // Attempt to load functions if not already loaded
    $funcs = __DIR__ . '/../../functions.php';
    if (file_exists($funcs)) {
        require_once $funcs;
    }
}
require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Ekta Cooperative</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>
        <div class="admin-content">
            <header class="top-header">
                <div class="toggle-btn" id="sidebarToggle"><i class="bi bi-list"></i></div>
                <div class="user-profile">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Admin'); ?></span>
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['admin_username'] ?? 'Admin'); ?>&background=0a8d9a&color=fff" alt="Admin">
                </div>
            </header>
            <main class="main-body">
