<?php
require_once 'db.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['name']) || !isset($data['email']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Name, email and password required']);
    exit;
}

$password = password_hash($data['password'], PASSWORD_DEFAULT);
$phone = $data['phone'] ?? null;
$address = $data['address'] ?? null;
$role = isset($data['role']) && in_array($data['role'], ['customer', 'admin']) ? $data['role'] : 'customer';

try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$data['name'], $data['email'], $password, $phone, $address, $role]);

    $userId = $pdo->lastInsertId();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    unset($user['password']);

    echo json_encode([
        'token' => (string) $userId,
        'user' => $user
    ]);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) {
        http_response_code(409);
        echo json_encode(['error' => 'Email already exists']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>