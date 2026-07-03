<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once 'paypal_helper.php';

header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);

$paypal_order_id = $input['paypal_order_id'] ?? '';
$db_order_id = $input['db_order_id'] ?? 0;

if (!$paypal_order_id || !$db_order_id) {
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
    exit;
}

try {
    $token = getPayPalAccessToken();
    if (!$token) {
        echo json_encode(['success' => false, 'error' => 'PayPal auth failed']);
        exit;
    }

    $baseUrl = ($_ENV['PAYPAL_MODE'] ?? 'sandbox') === 'sandbox' ? 'https://api-m.sandbox.paypal.com' : 'https://api-m.paypal.com';
    
    // Capture the payment
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . '/v2/checkout/orders/' . $paypal_order_id . '/capture');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);

    $result = curl_exec($ch);
    $err = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($err) {
        echo json_encode(['success' => false, 'error' => 'cURL Error: ' . $err]);
        exit;
    }

    $response = json_decode($result, true);

    if ($httpCode == 200 || $httpCode == 201) {
        $status = $response['status'] ?? '';
        if ($status === 'COMPLETED') {
            // Extract details
            $capture = $response['purchase_units'][0]['payments']['captures'][0];
            $transaction_id = $capture['id'];
            $amount = $capture['amount']['value'];
            $currency = $capture['amount']['currency_code'];
            
            $payer_name = ($response['payer']['name']['given_name'] ?? '') . ' ' . ($response['payer']['name']['surname'] ?? '');
            $payer_email = $response['payer']['email_address'] ?? '';

            // Update Database
            $db = Database::getInstance()->getConnection();
            $db->beginTransaction();

            $stmt = $db->prepare("UPDATE orders SET payment_status = 'paid' WHERE id = ?");
            $stmt->execute([$db_order_id]);

            $stmt2 = $db->prepare("INSERT INTO payments (order_id, paypal_transaction_id, payer_name, payer_email, amount, currency, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt2->execute([$db_order_id, $transaction_id, $payer_name, $payer_email, $amount, $currency, $status]);

            $db->commit();
            
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Payment not completed. Status: ' . $status]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to capture payment', 'details' => $response]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}
