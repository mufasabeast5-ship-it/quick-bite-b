<?php
require_once 'db.php';

verifyAdmin($pdo);

$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();

foreach ($orders as &$order) {
    $order['id'] = (int) $order['id'];
    $order['total'] = (float) $order['total'];
    $order['user_id'] = $order['user_id'] ? (int) $order['user_id'] : null;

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