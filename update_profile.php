<?php
require_once 'db.php';

$loggedUser = verifyUser($pdo);
$data = json_decode(file_get_contents('php://input'), true);

$name = $data['name'] ?? $loggedUser['name'];
$phone = $data['phone'] ?? $loggedUser['phone'];
$address = $data['address'] ?? $loggedUser['address'];

$stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?");
$stmt->execute([$name, $phone, $address, $loggedUser['id']]);

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$loggedUser['id']]);
$user = $stmt->fetch();
unset($user['password']);

echo json_encode($user);
?>