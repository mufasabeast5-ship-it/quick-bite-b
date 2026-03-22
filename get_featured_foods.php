<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM foods WHERE is_featured = 1");
$foods = $stmt->fetchAll();

foreach ($foods as &$food) {
    $food['id'] = (int) $food['id'];
    $food['price'] = (float) $food['price'];
    $food['rating'] = (float) $food['rating'];
}

echo json_encode($foods);
?>