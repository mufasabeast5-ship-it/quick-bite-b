<?php
require_once 'db.php';

verifyAdmin($pdo);

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Food ID required']);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM foods WHERE id = ?");
$stmt->execute([$data['id']]);

echo json_encode(['success' => true]);
?>