<?php
session_start();
require '../functions.php';
require_login();

$action = $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        $title = sanitize_input($_POST['title']);
        $video_url = sanitize_input($_POST['video_url']);
        $description = sanitize_input($_POST['description']);
        
        $stmt = $pdo->prepare("INSERT INTO videos (title, video_url, description) VALUES (?, ?, ?)");
        $stmt->execute([$title, $video_url, $description]);
    }
}

header('Location: videos.php');
exit;
?>
