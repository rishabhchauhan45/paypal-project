<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../includes/auth_check.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

try {
    $db = Database::getInstance()->getConnection();
    
    // Get Order & Customer
    $stmt = $db->prepare("
        SELECT o.*, c.name, c.email, c.phone, c.address 
        FROM orders o 
        JOIN customers c ON o.customer_id = c.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$id]);
    $order = $stmt->fetch();

    if (!$order) {
        die("Order not found.");
    }

    // Get Order Items
    $stmt = $db->prepare("
        SELECT oi.*, p.name as product_name 
        FROM order_items oi 
        JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$id]);
    $items = $stmt->fetchAll();

    // Get Payment info if exists
    $stmt = $db->prepare("SELECT * FROM payments WHERE order_id = ?");
    $stmt->execute([$id]);
    $payment = $stmt->fetch();

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

$page_title = 'Invoice #' . $order['id'];
include '../includes/header.php';
?>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-5">
                <div class="row mb-4">
                    <div class="col-sm-6">
                        <h2 class="mb-3 text-primary"><i class="fas fa-file-invoice"></i> INVOICE</h2>
                        <div><strong>Order ID:</strong> #<?php echo $order['id']; ?></div>
                        <div><strong>Date:</strong> <?php echo date('F j, Y', strtotime($order['created_at'])); ?></div>
                        <div class="mt-2">
                            <strong>Payment Status:</strong> 
                            <span class="badge <?php echo $order['payment_status'] == 'paid' ? 'bg-success' : 'bg-warning'; ?>">
                                <?php echo strtoupper($order['payment_status']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="col-sm-6 text-end">
                        <h5 class="mb-3 text-muted">Billed To:</h5>
                        <div class="fs-5"><strong><?php echo htmlspecialchars($order['name']); ?></strong></div>
                        <div><?php echo htmlspecialchars($order['email']); ?></div>
                        <div><?php echo htmlspecialchars($order['phone']); ?></div>
                        <div><?php echo nl2br(htmlspecialchars($order['address'])); ?></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered mt-4">
                        <thead class="table-light">
                            <tr>
                                <th>Item</th>
                                <th class="text-end">Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                <td class="text-end">$<?php echo number_format($item['price'], 2); ?></td>
                                <td class="text-center"><?php echo $item['quantity']; ?></td>
                                <td class="text-end">$<?php echo number_format($item['total'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="row justify-content-end mt-4">
                    <div class="col-sm-4">
                        <table class="table table-sm table-borderless text-end">
                            <tr>
                                <th>Subtotal:</th>
                                <td>$<?php echo number_format($order['subtotal'], 2); ?></td>
                            </tr>
                            <tr>
                                <th>Tax (10%):</th>
                                <td>$<?php echo number_format($order['tax'], 2); ?></td>
                            </tr>
                            <tr class="fs-5 border-top border-dark">
                                <th>Grand Total:</th>
                                <td><strong>$<?php echo number_format($order['grand_total'], 2); ?></strong></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <?php if ($payment): ?>
                <div class="alert alert-success mt-4">
                    <h5 class="alert-heading"><i class="fas fa-check-circle"></i> Payment Details</h5>
                    <hr>
                    <p class="mb-0">
                        <strong>Transaction ID:</strong> <?php echo $payment['paypal_transaction_id']; ?><br>
                        <strong>Payer:</strong> <?php echo htmlspecialchars($payment['payer_name']); ?> (<?php echo htmlspecialchars($payment['payer_email']); ?>)<br>
                        <strong>Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($payment['created_at'])); ?>
                    </p>
                </div>
                <?php endif; ?>

                <div class="text-center mt-5 d-print-none">
                    <button class="btn btn-secondary me-2" onclick="window.print()"><i class="fas fa-print"></i> Print Invoice</button>
                    <?php if ($order['payment_status'] == 'unpaid'): ?>
                        <a href="checkout.php?order_id=<?php echo $order['id']; ?>" class="btn btn-primary"><i class="fab fa-paypal"></i> Pay Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .sidebar { display: none !important; }
    .main-content { margin-left: 0 !important; width: 100% !important; }
    .d-print-none { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
}
</style>

<?php include '../includes/footer.php'; ?>
