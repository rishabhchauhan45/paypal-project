<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/auth_check.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM orders WHERE id = ? AND payment_status = 'unpaid'");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch();
    
    if (!$order) {
        die("Invalid order or already paid.");
    }
} catch (PDOException $e) {
    die("Database error.");
}

$page_title = 'Checkout';
include '../includes/header.php';
?>

<div class="row mt-5 justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0"><i class="fas fa-lock"></i> Secure Checkout</h4>
            </div>
            <div class="card-body text-center p-5">
                <h5 class="text-muted mb-4">Order #<?php echo $order['id']; ?></h5>
                <h1 class="display-4 text-success mb-4">$<?php echo number_format($order['grand_total'], 2); ?></h1>
                
                <p class="text-muted mb-4">You will be redirected to PayPal to complete your purchase securely.</p>

                <!-- PayPal Button Container -->
                <div id="paypal-button-container" class="mt-4"></div>
            </div>
        </div>
    </div>
</div>

<!-- Load PayPal JS SDK -->
<?php $paypal_client_id = $_ENV['PAYPAL_CLIENT_ID'] ?? 'sb'; ?>
<script src="https://www.paypal.com/sdk/js?client-id=<?php echo htmlspecialchars($paypal_client_id); ?>&currency=USD"></script>

<script>
    const ORDER_ID = <?php echo $order['id']; ?>;
    
    paypal.Buttons({
        // Set up the transaction
        createOrder: function(data, actions) {
            return fetch(BASE_URL + '/api/paypal_create_order.php', {
                method: 'post',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    order_id: ORDER_ID
                })
            }).then(function(res) {
                return res.json();
            }).then(function(orderData) {
                if (orderData.id) {
                    return orderData.id;
                } else {
                    Swal.fire('Error', 'Failed to create PayPal order: ' + (orderData.error || 'Unknown error'), 'error');
                }
            });
        },

        // Finalize the transaction
        onApprove: function(data, actions) {
            Swal.fire({
                title: 'Processing Payment...',
                text: 'Please wait while we confirm your payment.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            return fetch(BASE_URL + '/api/paypal_capture_order.php', {
                method: 'post',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    paypal_order_id: data.orderID,
                    db_order_id: ORDER_ID
                })
            }).then(function(res) {
                return res.json();
            }).then(function(orderData) {
                if (orderData.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Successful!',
                        text: 'Your order has been paid.',
                        confirmButtonText: 'View Invoice'
                    }).then(() => {
                        window.location.href = BASE_URL + '/pages/invoice.php?id=' + ORDER_ID;
                    });
                } else {
                    Swal.fire('Error', orderData.error || 'Failed to capture payment', 'error');
                }
            }).catch(function(err) {
                Swal.fire('Error', 'An error occurred during capture.', 'error');
            });
        },
        
        onCancel: function(data) {
            Swal.fire('Cancelled', 'Payment was cancelled. You can pay later from the Orders menu.', 'warning');
        },
        
        onError: function(err) {
            console.error(err);
            Swal.fire('Error', 'An error occurred with the PayPal integration.', 'error');
        }
    }).render('#paypal-button-container');
</script>

<?php include '../includes/footer.php'; ?>
