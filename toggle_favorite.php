<?php
require_once 'db.php';

$user = verifyUser($pdo);
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['food_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Food ID required']);
    exit;
}

$foodId = (int) $data['food_id'];

// Check if already favorited
$stmt = $pdo->prepare("SELECT id FROM favorites WHERE user_id = ? AND food_id = ?");
$stmt->execute([$user['id'], $foodId]);
$exists = $stmt->fetch();

if ($exists) {
    // Remove if exists
    $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND food_id = ?");
    $stmt->execute([$user['id'], $foodId]);
    echo json_encode(['status' => 'removed']);
} else {
    // Add if not exists
    $stmt = $pdo->prepare("INSERT INTO favorites (user_id, food_id) VALUES (?, ?)");
    $stmt->execute([$user['id'], $foodId]);
    echo json_encode(['status' => 'added']);
}
?>