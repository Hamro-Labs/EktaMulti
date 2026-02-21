<?php
require 'config.php';
try {
    $stmt = $pdo->query("SELECT id, name_ne, position_ne, name, position FROM teams");
    $teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
    print_r($teams);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
