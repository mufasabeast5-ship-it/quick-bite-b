<?php
require_once 'db.php';

$user = verifyUser($pdo);

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

foreach ($orders as &$order) {
    $order['id'] = (int) $order['id'];
    $order['total'] = (float) $order['total'];

    // Get items
    $stmtItems = $pdo->prepare("SELECT oi.quantity, oi.price, f.name as food_name, f.id as food_id 
                               FROM order_items oi 
                               JOIN foods f ON oi.food_id = f.id 
                               WHERE oi.order_id = ?");
    $stmtItems->execute([$order['id']]);
    $order['items'] = $stmtItems->fetchAll();

    foreach ($order['items'] as &$item) {
        $item['quantity'] = (int) $item['quantity'];
        $item['price'] = (float) $item['price'];
        $item['food_id'] = (int) $item['food_id'];
    }
}

echo json_encode($orders);
?>