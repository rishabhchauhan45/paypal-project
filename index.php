<?php
require_once 'config/config.php';
require_once 'includes/csrf.php';
require_once 'includes/auth_check.php';

$page_title = 'Dashboard';
include 'includes/header.php';
?>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-box"></i> Total Products</h5>
                <h2 class="card-text" id="stat-products">0</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-shopping-cart"></i> Total Orders</h5>
                <h2 class="card-text" id="stat-orders">0</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-dollar-sign"></i> Total Revenue</h5>
                <h2 class="card-text" id="stat-revenue">$0.00</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-clock"></i> Pending Orders</h5>
                <h2 class="card-text" id="stat-pending">0</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Transactions</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Txn ID</th>
                                <th>Order ID</th>
                                <th>Payer Name</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody id="recent-transactions">
                            <tr><td colspan="6" class="text-center">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$extra_js = '<script src="'.BASE_URL.'/assets/js/dashboard.js"></script>';
include 'includes/footer.php';
?>
