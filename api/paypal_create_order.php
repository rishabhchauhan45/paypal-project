<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once 'paypal_helper.php';

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$db_order_id = $input['order_id'] ?? 0;

if (!$db_order_id) {
    echo json_encode(['error' => 'Invalid order ID']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT grand_total FROM orders WHERE id = ? AND payment_status = 'unpaid'");
    $stmt->execute([$db_order_id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['error' => 'Order not found or already paid']);
        exit;
    }

    $token = getPayPalAccessToken();
    if (!$token) {
        echo json_encode(['error' => 'Failed to authenticate with PayPal API']);
        exit;
    }

    $baseUrl = ($_ENV['PAYPAL_MODE'] ?? 'sandbox') === 'sandbox' ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
    
    $payload = [
        'intent' => 'CAPTURE',
        'purchase_units' => [
            [
                'reference_id' => 'ORD-' . $db_order_id,
                'amount' => [
                    'currency_code' => 'USD',
                    'value' => number_format($order['grand_total'], 2, '.', '')
                ]
            ]
        ]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/v2/checkout/orders');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);

    $result = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        echo json_encode(['error' => 'cURL Error: ' . $err]);
        exit;
    }

    echo $result; 

} catch (PDOException $e) {
    echo json_encode(['error' => 'Database error']);
}
