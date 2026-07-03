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
            $where = "WHERE name LIKE ?";
            $params[] = "%$search%";
        }

        $stmt = $db->prepare("SELECT COUNT(*) as total FROM products $where");
        $stmt->execute($params);
        $total = $stmt->fetch()['total'];
        $total_pages = ceil($total / $limit);

        $stmt = $db->prepare("SELECT * FROM products $where ORDER BY id DESC LIMIT $limit OFFSET $offset");
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'products' => $products,
                'total_pages' => $total_pages,
                'current_page' => $page
            ]
        ]);
        exit;
    }

    if ($action === 'get') {
        $id = $_GET['id'] ?? 0;
        $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        if ($product) {
            echo json_encode(['success' => true, 'data' => $product]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Product not found']);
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
            $desc = trim($_POST['description'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $stock = (int)($_POST['stock'] ?? 0);

            if (empty($name) || $price < 0 || $stock < 0) {
                echo json_encode(['success' => false, 'error' => 'Validation error. Please check inputs.']);
                exit;
            }

            // Image Upload Logic
            $imageName = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $fileTmp = $_FILES['image']['tmp_name'];
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                $targetFile = $uploadDir . $fileName;
                
                $check = getimagesize($fileTmp);
                if ($check !== false) {
                    if (move_uploaded_file($fileTmp, $targetFile)) {
                        $imageName = $fileName;
                    }
                }
            }

            if ($id) {
                if ($imageName) {
                    $stmt = $db->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?");
                    $stmt->execute([$name, $desc, $price, $stock, $imageName, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?");
                    $stmt->execute([$name, $desc, $price, $stock, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Product updated successfully.']);
            } else {
                $stmt = $db->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$name, $desc, $price, $stock, $imageName]);
                echo json_encode(['success' => true, 'message' => 'Product added successfully.']);
            }
            exit;
        }

        if ($action === 'delete') {
            $id = $_POST['id'] ?? 0;
            // Check if product is in any orders
            $check = $db->prepare("SELECT COUNT(*) as c FROM order_items WHERE product_id = ?");
            $check->execute([$id]);
            if ($check->fetch()['c'] > 0) {
                echo json_encode(['success' => false, 'error' => 'Cannot delete product. It is linked to existing orders.']);
                exit;
            }

            // Optionally delete image from server here if required
            $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Product deleted successfully.']);
            exit;
        }
    }

    echo json_encode(['success' => false, 'error' => 'Invalid action']);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
