<?php
require 'config.php';
define('FUNCTIONS_LOADED', true);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * CSRF Protection Helpers
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// Initialize language and current page
$lang = isset($_GET['lang']) && in_array($_GET['lang'], ['ne', 'en']) ? $_GET['lang'] : 'ne';
$current_page = basename($_SERVER['PHP_SELF']);

function get_content($page, $related, $lang = 'ne') {
    global $pdo;
    $column = ($lang === 'ne') ? 'nepali_content' : 'english_content';
    $stmt = $pdo->prepare("SELECT $column FROM content WHERE page = ? AND related = ?");
    $stmt->execute([$page, $related]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result[$column] : '';
}

function get_setting($key) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE key_name = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['value'] : '';
}

function get_all_news($limit = 10) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM news ORDER BY date_posted DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_gallery($limit = 9) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM gallery ORDER BY uploaded_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_teams() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM teams ORDER BY display_order ASC, id ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_member_by_position($position, $type = null) {
    global $pdo;
    if ($type) {
        $stmt = $pdo->prepare("SELECT * FROM teams WHERE (position_ne = ? OR position_ne LIKE ?) AND type = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$position, '%' . $position . '%', $type]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM teams WHERE position_ne = ? OR position_ne LIKE ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$position, '%' . $position . '%']);
    }
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function get_videos($limit = 6) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM videos ORDER BY created_at DESC LIMIT ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function save_contact($name, $email, $phone, $subject, $message) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$name, $email, $phone, $subject, $message]);
}

function is_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function upload_image($file, $target_dir = 'uploads/') {
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return false;
    }

    // Check file size (5MB max)
    if ($file["size"] > 5000000) {
        return false;
    }

    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return false;
    }

    // Generate unique filename
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;

    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $target_file;
    } else {
        return false;
    }
}
function get_active_notices() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT * FROM popup_notices WHERE status = 'enabled' ORDER BY created_at DESC");
        $notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Filter out notices where the image file is missing
        return array_values(array_filter($notices, function($notice) {
            if (empty($notice['image_path'])) return false;
            
            // Paths are stored relative to the project root
            $full_path = __DIR__ . '/' . $notice['image_path'];
            return file_exists($full_path);
        }));
    } catch (PDOException $e) {
        // Table might not exist yet if admin hasn't visited popup-notice.php
        return [];
    }
}

/**
 * Admin Notification Helpers
 */
function count_pending_kyc() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM kyc_applications WHERE status = 'pending'");
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

function count_new_inquiries() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM contacts");
        return (int)$stmt->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}
?>