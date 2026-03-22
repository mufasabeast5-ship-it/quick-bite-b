<?php
require_once 'db.php';

verifyAdmin($pdo);

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['order_id']) || !isset($data['status'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Order ID and status required']);
    exit;
}

$stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
$stmt->execute([$data['status'], $data['order_id']]);

echo json_encode(['success' => true]);
?>