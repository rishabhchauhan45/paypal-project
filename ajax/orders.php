<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/csrf.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
$action = $_REQUEST['action'] ?? '';
$db = Database::getInstance()->getConnection();

try {
    if ($action === 'get_customers') {
        $stmt = $db->query("SELECT id, name, email FROM customers ORDER BY name ASC");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    if ($action === 'get_products') {
        $stmt = $db->query("SELECT id, name, price, stock FROM products WHERE stock > 0 ORDER BY name ASC");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    if ($action === 'fetch_orders') {
        $stmt = $db->query("
            SELECT o.*, c.name as customer_name 
            FROM orders o 
            JOIN customers c ON o.customer_id = c.id 
            ORDER BY o.id DESC
        ");
        echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
            exit;
        }

        if ($action === 'create_order') {
            $customer_id = (int)($_POST['customer_id'] ?? 0);
            $subtotal = (float)($_POST['subtotal'] ?? 0);
            $tax = (float)($_POST['tax'] ?? 0);
            $grand_total = (float)($_POST['grand_total'] ?? 0);

            $product_ids = $_POST['product_id'] ?? [];
            $quantities = $_POST['quantity'] ?? [];
            $prices = $_POST['price'] ?? [];
            $totals = $_POST['total'] ?? [];

            if (!$customer_id || empty($product_ids)) {
                echo json_encode(['success' => false, 'error' => 'Customer and at least one product are required.']);
                exit;
            }

            $db->beginTransaction();

            $stmt = $db->prepare("INSERT INTO orders (customer_id, subtotal, tax, grand_total, payment_status) VALUES (?, ?, ?, ?, 'unpaid')");
            $stmt->execute([$customer_id, $subtotal, $tax, $grand_total]);
            $order_id = $db->lastInsertId();

            $stmtItem = $db->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
            $stmtStock = $db->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            for ($i = 0; $i < count($product_ids); $i++) {
                $pid = (int)$product_ids[$i];
                $qty = (int)$quantities[$i];
                $prc = (float)$prices[$i];
                $tot = (float)$totals[$i];

                if ($pid && $qty > 0) {
                    // Check stock again safely
                    $check = $db->prepare("SELECT stock FROM products WHERE id = ? FOR UPDATE");
                    $check->execute([$pid]);
                    $curr_stock = $check->fetch()['stock'];

                    if ($curr_stock < $qty) {
                        $db->rollBack();
                        echo json_encode(['success' => false, 'error' => 'Not enough stock for a selected product.']);
                        exit;
                    }

                    $stmtItem->execute([$order_id, $pid, $qty, $prc, $tot]);
                    $stmtStock->execute([$qty, $pid]);
                }
            }

            $db->commit();
            echo json_encode(['success' => true, 'order_id' => $order_id]);
            exit;
        }
    }

    echo json_encode(['success' => false, 'error' => 'Invalid action']);

} catch (PDOException $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
