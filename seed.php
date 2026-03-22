<?php
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    // Connect to MySQL server (no specific database yet)
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL server.\n";

    // Drop database to ensure clean seed
    $pdo->exec("DROP DATABASE IF EXISTS food_order_db");
    echo "Dropped existing database.\n";

    // Read the SQL file
    $sqlFile = __DIR__ . '/database.sql';
    if (!file_exists($sqlFile)) {
        die("Error: database.sql file not found.");
    }

    $sql = file_get_contents($sqlFile);

    // Execute the SQL commands
    // Note: This relies on the SQL file containing "CREATE DATABASE" and "USE" statements
    // and the MySQL drive allowing multiple statements in one go (which it usually does via exec) unless restricted.

    $pdo->exec($sql);

    echo "Database structure and seed data imported successfully!\n";
    echo "You can now log in with admin@gmail.com / 12345";

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>