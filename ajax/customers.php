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
    if ($action === 'fetch') {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = trim($_GET['search'] ?? '');
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $where = "";
        $params = [];
        if ($search) {
            $where = "WHERE name LIKE ? OR email LIKE ?";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        $stmt = $db->prepare("SELECT COUNT(*) as total FROM customers $where");
        $stmt->execute($params);
        $total = $stmt->fetch()['total'];
        $total_pages = ceil($total / $limit);

        $stmt = $db->prepare("SELECT * FROM customers $where ORDER BY id DESC LIMIT $limit OFFSET $offset");
        $stmt->execute($params);
        $customers = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'customers' => $customers,
                'total_pages' => $total_pages,
                'current_page' => $page
            ]
        ]);
        exit;
    }

    if ($action === 'get') {
        $id = $_GET['id'] ?? 0;
        $stmt = $db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        $customer = $stmt->fetch();
        if ($customer) {
            echo json_encode(['success' => true, 'data' => $customer]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Customer not found']);
        }
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']);
            exit;
        }

        if ($action === 'save') {
            $id = $_POST['id'] ?? '';
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            if (empty($name) || empty($email) || empty($phone)) {
                echo json_encode(['success' => false, 'error' => 'Name, Email, and Phone are required.']);
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo json_encode(['success' => false, 'error' => 'Invalid email format.']);
                exit;
            }

            $checkEmail = $db->prepare("SELECT id FROM customers WHERE email = ? AND id != ?");
            $checkEmail->execute([$email, $id ? $id : 0]);
            if ($checkEmail->fetch()) {
                echo json_encode(['success' => false, 'error' => 'Email already exists.']);
                exit;
            }

            if ($id) {
                $stmt = $db->prepare("UPDATE customers SET name=?, email=?, phone=?, address=? WHERE id=?");
                $stmt->execute([$name, $email, $phone, $address, $id]);
                echo json_encode(['success' => true, 'message' => 'Customer updated successfully.']);
            } else {
                $stmt = $db->prepare("INSERT INTO customers (name, email, phone, address) VALUES (?, ?, ?, ?)");
                $stmt->execute([$name, $email, $phone, $address]);
                echo json_encode(['success' => true, 'message' => 'Customer added successfully.']);
            }
            exit;
        }

        if ($action === 'delete') {
            $id = $_POST['id'] ?? 0;
            $check = $db->prepare("SELECT COUNT(*) as c FROM orders WHERE customer_id = ?");
            $check->execute([$id]);
            if ($check->fetch()['c'] > 0) {
                echo json_encode(['success' => false, 'error' => 'Cannot delete customer. They have associated orders.']);
                exit;
            }

            $stmt = $db->prepare("DELETE FROM customers WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Customer deleted successfully.']);
            exit;
        }
    }

    echo json_encode(['success' => false, 'error' => 'Invalid action']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
