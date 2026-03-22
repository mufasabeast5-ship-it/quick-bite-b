<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!$id) {
    http_response_code(400);
    echo json_encode(['error' => 'Food ID required']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM foods WHERE id = ?");
$stmt->execute([$id]);
$food = $stmt->fetch();

if ($food) {
    $food['id'] = (int) $food['id'];
    $food['price'] = (float) $food['price'];
    $food['rating'] = (float) $food['rating'];
    echo json_encode($food);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Food not found']);
}
?>