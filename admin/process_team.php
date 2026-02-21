<?php
/**
 * Legacy process_team.php — All CRUD operations are now handled
 * directly in teams.php (following the news.php pattern).
 * This file remains as a fallback redirect.
 */
session_start();
header('Location: teams.php');
exit;
?>
