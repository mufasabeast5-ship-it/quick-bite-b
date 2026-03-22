<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['customer_name']) || !isset($data['phone']) || !isset($data['address']) || !isset($data['items']) || !isset($data['total'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing order details']);
    exit;
}

// Optional user_id if logged in
$token = getBearerToken();
$userId = null;
if ($token) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if ($user)
        $userId = $user['id'];
}

try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, address, total) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $data['customer_name'], $data['phone'], $data['address'], $data['total']]);
    $orderId = $pdo->lastInsertId();

    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, food_id, quantity, price) VALUES (?, ?, ?, ?)");

    foreach ($data['items'] as $item) {
        // Fetch current price to ensure correctness
        $stmtFood = $pdo->prepare("SELECT price FROM foods WHERE id = ?");
        $stmtFood->execute([$item['food_id']]);
        $food = $stmtFood->fetch();
        $price = $food ? $food['price'] : 0;

        $stmtItem->execute([$orderId, $item['food_id'], $item['quantity'], $price]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'order_id' => (int) $orderId]);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>