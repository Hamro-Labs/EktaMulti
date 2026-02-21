<?php
// Test database connection
$host = 'localhost';
$dbname = 'ekta_cms';
$username = 'root';
$password = '';

echo "<h1>Database Connection Test</h1>";

// Test connection without database first
try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green'>Successfully connected to MySQL server!</p>";
    
    // Check if database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE '$dbname'");
    $dbExists = $stmt->rowCount() > 0;
    
    if ($dbExists) {
        echo "<p style='color:green'>Database '$dbname' exists!</p>";
        
        // Connect to the specific database
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p style='color:green'>Successfully connected to database '$dbname'!</p>";
        
        // Show tables
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "<p>Tables in database: " . count($tables) . "</p>";
        if (count($tables) > 0) {
            echo "<ul>";
            foreach ($tables as $table) {
                echo "<li>$table</li>";
            }
            echo "</ul>";
        }
    } else {
        echo "<p style='color:red'>Database '$dbname' does NOT exist!</p>";
        echo "<p>You need to import the SQL file to create the database.</p>";
    }
} catch (PDOException $e) {
    echo "<p style='color:red'>Connection failed: " . $e->getMessage() . "</p>";
}

// PHP info
echo "<hr><h2>PHP Version: " . phpversion() . "</h2>";
echo "<p>MySQLi extension: " . (extension_loaded('mysqli') ? 'Loaded' : 'Not loaded') . "</p>";
echo "<p>PDO MySQL extension: " . (extension_loaded('pdo_mysql') ? 'Loaded' : 'Not loaded') . "</p>";
?>