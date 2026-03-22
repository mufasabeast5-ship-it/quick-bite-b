<?php
require_once 'db.php';
$stmt = $pdo->query("SELECT id, name, is_featured FROM foods");
$foods = $stmt->fetchAll();
print_r($foods);
?>