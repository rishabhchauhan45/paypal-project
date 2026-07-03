<?php
require_once '../config/config.php';
require_once '../config/database.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

try {
    $db = Database::getInstance()->getConnection();
    
    // Total Products
    $stmt = $db->query("SELECT COUNT(*) as total FROM products");
    $total_products = $stmt->fetch()['total'];
    
    // Total Orders
    $stmt = $db->query("SELECT COUNT(*) as total FROM orders");
    $total_orders = $stmt->fetch()['total'];
    
    // Total Revenue (Completed payments)
    $stmt = $db->query("SELECT SUM(amount) as total FROM payments WHERE payment_status = 'COMPLETED'");
    $total_revenue = $stmt->fetch()['total'] ?? 0;
    
    // Pending Orders
    $stmt = $db->query("SELECT COUNT(*) as total FROM orders WHERE payment_status = 'unpaid'");
    $pending_orders = $stmt->fetch()['total'];
    
    // Recent Transactions
    $stmt = $db->query("SELECT * FROM payments ORDER BY created_at DESC LIMIT 5");
    $recent_transactions = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => [
            'total_products' => $total_products,
            'total_orders' => $total_orders,
            'total_revenue' => $total_revenue,
            'pending_orders' => $pending_orders,
            'recent_transactions' => $recent_transactions
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
