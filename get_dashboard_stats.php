<?php
require_once 'db.php';

verifyAdmin($pdo);

// Total Orders
$stmt = $pdo->query("SELECT COUNT(*) FROM orders");
$total_orders = $stmt->fetchColumn();

// Total Revenue
$stmt = $pdo->query("SELECT SUM(total) FROM orders WHERE status != 'cancelled'");
$total_revenue = $stmt->fetchColumn() ?: 0;

// Total Customers
$stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
$total_customers = $stmt->fetchColumn();

// Pending Orders
$stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
$pending_orders = $stmt->fetchColumn();

echo json_encode([
    'total_orders' => (int) $total_orders,
    'total_revenue' => (float) $total_revenue,
    'total_customers' => (int) $total_customers,
    'pending_orders' => (int) $pending_orders
]);
?>