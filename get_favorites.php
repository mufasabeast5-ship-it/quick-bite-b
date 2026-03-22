<?php
require_once 'db.php';

$user = verifyUser($pdo);

$stmt = $pdo->prepare("SELECT f.* FROM foods f JOIN favorites fav ON f.id = fav.food_id WHERE fav.user_id = ? ORDER BY fav.created_at DESC");
$stmt->execute([$user['id']]);
$foods = $stmt->fetchAll();

foreach ($foods as &$food) {
    $food['id'] = (int) $food['id'];
    $food['price'] = (float) $food['price'];
    $food['rating'] = (float) $food['rating'];
    $food['is_favorite'] = true;
}

echo json_encode($foods);
?>