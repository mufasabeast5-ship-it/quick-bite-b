<?php
require_once 'db.php';

$user = verifyUser($pdo);
unset($user['password']);
echo json_encode($user);
?>