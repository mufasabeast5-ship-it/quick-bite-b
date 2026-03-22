<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM foods");
$foods = $stmt->fetchAll();

// Price and rating might need casting to float for JS
foreach ($foods as &$food) {
    $food['id'] = (int) $food['id'];
    $food['price'] = (float) $food['price'];
    $food['rating'] = (float) $food['rating'];
}

echo json_encode($foods);
?>