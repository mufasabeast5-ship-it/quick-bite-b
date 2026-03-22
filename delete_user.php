<?php
require_once 'db.php';

verifyAdmin($pdo);

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'User ID required']);
    exit;
}

// Don't delete self
$admin = verifyAdmin($pdo);
if ($admin['id'] == $data['id']) {
    http_response_code(400);
    echo json_encode(['error' => 'Cannot delete your own admin account']);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$data['id']]);

echo json_encode(['success' => true]);
?>