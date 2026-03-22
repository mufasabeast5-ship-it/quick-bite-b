<?php
require_once 'db.php';

verifyAdmin($pdo);

$stmt = $pdo->query("SELECT id, name, email, phone, address, role, created_at FROM users");
$users = $stmt->fetchAll();

foreach ($users as &$user) {
    $user['id'] = (int) $user['id'];
}

echo json_encode($users);
?>