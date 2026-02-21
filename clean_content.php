<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Table Maintenance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-action { transition: all 0.3s; border-radius: 10px; margin-bottom: 10px; }
        .btn-action:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <h1 class="h3 mb-4 text-center text-primary">Content Table Maintenance</h1>
                
                <?php
                require_once 'config.php';

                if (isset($_GET['action'])) {
                    $action = $_GET['action'];
                    try {
                        if ($action === 'truncate') {
                            $pdo->exec("TRUNCATE TABLE content");
                            echo "<div class='alert alert-success'>Success: Content table has been truncated (emptied).</div>";
                        } 
                        elseif ($action === 'drop') {
                            $pdo->exec("DROP TABLE IF EXISTS content");
                            echo "<div class='alert alert-danger'>Warning: Content table has been <strong>DROPPED</strong>. Use the button below to recreate it or the site will not work.</div>";
                        }
                        elseif ($action === 'recreate') {
                            $createTable = "CREATE TABLE `content` (
                                `id` int(11) NOT NULL AUTO_INCREMENT,
                                `nepali_content` text DEFAULT NULL,
                                `english_content` text DEFAULT NULL,
                                `related` varchar(100) DEFAULT NULL,
                                `page` varchar(50) DEFAULT NULL,
                                PRIMARY KEY (`id`)
                            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
                            $pdo->exec($createTable);
                            echo "<div class='alert alert-info'>Success: New Content table structure recreated.</div>";
                        }
                    } catch (PDOException $e) {
                        echo "<div class='alert alert-warning'>Error: " . $e->getMessage() . "</div>";
                    }
                }
                ?>

                <div class="d-grid gap-2 mt-3">
                    <a href="?action=truncate" class="btn btn-outline-warning btn-lg btn-action" onclick="return confirm('Empty all content data?')">
                        🧹 Clean (Truncate) Table
                    </a>
                    <a href="?action=drop" class="btn btn-outline-danger btn-lg btn-action" onclick="return confirm('DANGEROUS: This will remove the table structure entirely. Continue?')">
                        🔥 Drop Table
                    </a>
                    <a href="?action=recreate" class="btn btn-outline-primary btn-lg btn-action">
                        🛠️ Recreate Table Structure
                    </a>
                </div>

                <div class="mt-4 text-center">
                    <a href="admin/content.php" class="text-muted text-decoration-none small">← Back to Content Manager</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

