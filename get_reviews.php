<?php
require_once 'db.php';

$foodId = isset($_GET['food_id']) ? (int) $_GET['food_id'] : 0;

if (!$foodId) {
    http_response_code(400);
    echo json_encode(['error' => 'Food ID is required']);
    exit;
}

try {
    // Fetch reviews with user details
    $stmt = $pdo->prepare("SELECT r.*, u.name as user_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.food_id = ? ORDER BY r.created_at DESC");
    $stmt->execute([$foodId]);
    $reviews = $stmt->fetchAll();

    echo json_encode($reviews);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>