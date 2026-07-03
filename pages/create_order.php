<?php
require_once '../config/config.php';
require_once '../includes/auth_check.php';
require_once '../includes/csrf.php';

$page_title = 'Create Order';
include '../includes/header.php';
?>

<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">New Order</h5>
            </div>
            <div class="card-body">
                <form id="createOrderForm">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Select Customer *</label>
                            <select class="form-select" name="customer_id" id="customer_id" required>
                                <option value="">-- Select Customer --</option>
                                <!-- Populated via AJAX -->
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered" id="order-items-table">
                            <thead class="table-light">
                                <tr>
                                    <th width="40%">Product</th>
                                    <th width="15%">Price</th>
                                    <th width="15%">Quantity</th>
                                    <th width="20%">Total</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Dynamic Rows -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5">
                                        <button type="button" class="btn btn-sm btn-success" id="btn-add-row"><i class="fas fa-plus"></i> Add Product</button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="row justify-content-end">
                        <div class="col-md-4">
                            <table class="table table-sm table-borderless text-end">
                                <tr>
                                    <th>Subtotal:</th>
                                    <td>$<span id="summary-subtotal">0.00</span></td>
                                </tr>
                                <tr>
                                    <th>Tax (10%):</th>
                                    <td>$<span id="summary-tax">0.00</span></td>
                                </tr>
                                <tr>
                                    <th><h4>Grand Total:</h4></th>
                                    <td><h4>$<span id="summary-total">0.00</span></h4></td>
                                </tr>
                            </table>
                            <input type="hidden" name="subtotal" id="input-subtotal" value="0">
                            <input type="hidden" name="tax" id="input-tax" value="0">
                            <input type="hidden" name="grand_total" id="input-total" value="0">
                            
                            <button type="submit" class="btn btn-primary w-100 mt-2" id="btn-save-order">Create Order & Proceed to Pay</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
$extra_js = '<script src="'.BASE_URL.'/assets/js/orders.js"></script>';
include '../includes/footer.php';
?>
