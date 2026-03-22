<?php
$host = 'centerbeam.proxy.rlwy.net';
$port = 12936;
$db   = 'railway';
$user = 'root';
$pass = 'irktfaaIyVnBlRtYPVusDPhxSzHXdYgQ';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // Read the SQL schema we prepared
    $sql = file_get_contents('railway_schema.sql');
    
    // Execute multiple statements
    $pdo->exec($sql);
    
    echo "<h1>✅ Success!</h1>";
    echo "<p>The database schema and sample data have been successfully pushed to your Railway DB!</p>";
} catch (\PDOException $e) {
    echo "<h1>❌ Error</h1>";
    echo "<p>Database connection or execution failed: " . $e->getMessage() . "</p>";
}
?>
