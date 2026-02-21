<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-box">
             <i class="bi bi-shield-lock-fill logo-icon"></i>
             <span>Ekta Admin</span>
        </div>
    </div>
    <ul class="sidebar-menu">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
            <a href="index.php"><i class="bi bi-speedometer2"></i> <span>Dashboard</span></a>
        </li>
        
        <li class="menu-header">Applications & Users</li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'members.php' ? 'active' : ''; ?>">
            <a href="members.php" class="d-flex justify-content-between align-items-center w-100">
                <span><i class="bi bi-people-fill"></i> <span>KYC Applications</span></span>
                <?php 
                $pending_kyc = count_pending_kyc();
                if ($pending_kyc > 0): 
                ?>
                <span class="badge bg-danger rounded-pill"><?php echo $pending_kyc; ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
            <a href="users.php"><i class="bi bi-person-gear"></i> <span>Admin Users</span></a>
        </li>

        <li class="menu-header">Organization</li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'teams.php' ? 'active' : ''; ?>">
            <a href="teams.php"><i class="bi bi-person-badge"></i> <span>Team & Board</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'content.php' ? 'active' : ''; ?>">
            <a href="content.php"><i class="bi bi-layout-text-window-reverse"></i> <span>Page Content</span></a>
        </li>

        <li class="menu-header">Media & News</li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : ''; ?>">
            <a href="news.php"><i class="bi bi-newspaper"></i> <span>News & Notices</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'gallery.php' ? 'active' : ''; ?>">
            <a href="gallery.php"><i class="bi bi-images"></i> <span>Photo Gallery</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'popup-notice.php' ? 'active' : ''; ?>">
            <a href="popup-notice.php"><i class="bi bi-megaphone-fill"></i> <span>Popup Notice</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'videos.php' ? 'active' : ''; ?>">
            <a href="videos.php"><i class="bi bi-play-circle-fill"></i> <span>Video Gallery</span></a>
        </li>

        <li class="menu-header">Communication</li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : ''; ?>">
            <a href="contacts.php" class="d-flex justify-content-between align-items-center w-100">
                <span><i class="bi bi-envelope-fill"></i> <span>Inquiries</span></span>
                <?php 
                $new_inquiries = count_new_inquiries();
                if ($new_inquiries > 0): 
                ?>
                <span class="badge bg-info rounded-pill text-dark"><?php echo $new_inquiries; ?></span>
                <?php endif; ?>
            </a>
        </li>
        
        <li class="menu-header">System</li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
            <a href="settings.php"><i class="bi bi-gear-fill"></i> <span>Global Settings</span></a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'reset-password.php' ? 'active' : ''; ?>">
            <a href="reset-password.php"><i class="bi bi-key-fill"></i> <span>Change Password</span></a>
        </li>
        <li>
            <a href="logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> <span>Logout</span></a>
        </li>
    </ul>
</div>
