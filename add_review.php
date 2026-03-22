<?php
require_once 'db.php';

$user = verifyUser($pdo);
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['food_id']) || !isset($data['rating']) || !isset($data['comment'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing fields']);
    exit;
}

$foodId = (int) $data['food_id'];
$rating = (int) $data['rating'];
$comment = trim($data['comment']);

if ($rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(['error' => 'Rating must be between 1 and 5']);
    exit;
}

try {
    // Insert review
    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, food_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user['id'], $foodId, $rating, $comment]);

    // Recalculate average rating for the food item
    $stmt = $pdo->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE food_id = ?");
    $stmt->execute([$foodId]);
    $result = $stmt->fetch();
    $avgRating = $result['avg_rating'] ? round($result['avg_rating'], 1) : 0;

    // Update food table with new average rating
    $stmt = $pdo->prepare("UPDATE foods SET rating = ? WHERE id = ?");
    $stmt->execute([$avgRating, $foodId]);

    echo json_encode(['success' => true, 'avg_rating' => $avgRating]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>