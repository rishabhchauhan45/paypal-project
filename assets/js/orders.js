$(document).ready(function() {
    let productsList = [];

    // Load customers
    $.ajax({
        url: BASE_URL + '/ajax/orders.php',
        type: 'GET',
        data: { action: 'get_customers' },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let html = '<option value="">-- Select Customer --</option>';
                response.data.forEach(function(c) {
                    html += `<option value="${c.id}">${c.name} (${c.email})</option>`;
                });
                $('#customer_id').html(html);
            }
        }
    });

    // Load products for dropdowns
    $.ajax({
        url: BASE_URL + '/ajax/orders.php',
        type: 'GET',
        data: { action: 'get_products' },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                productsList = response.data;
                addRow(); // Add first row
            }
        }
    });

    function getProductOptions() {
        let html = '<option value="">Select Product</option>';
        productsList.forEach(function(p) {
            html += `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}">${p.name} - $${p.price} (Stock: ${p.stock})</option>`;
        });
        return html;
    }

    function addRow() {
        let tr = `
            <tr class="item-row">
                <td>
                    <select class="form-select product-select" name="product_id[]" required>
                        ${getProductOptions()}
                    </select>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control product-price" name="price[]" readonly value="0.00">
                </td>
                <td>
                    <input type="number" class="form-control product-qty" name="quantity[]" min="1" value="1" required>
                    <small class="text-danger stock-warning d-none">Exceeds stock!</small>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control product-total" name="total[]" readonly value="0.00">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger btn-remove-row"><i class="fas fa-times"></i></button>
                </td>
            </tr>
        `;
        $('#order-items-table tbody').append(tr);
    }

    $('#btn-add-row').click(function() {
        addRow();
    });

    $(document).on('click', '.btn-remove-row', function() {
        if ($('#order-items-table tbody tr').length > 1) {
            $(this).closest('tr').remove();
            calculateTotals();
        } else {
            showError("You must have at least one product.");
        }
    });

    $(document).on('change', '.product-select', function() {
        let tr = $(this).closest('tr');
        let option = $(this).find('option:selected');
        let price = option.data('price') || 0;
        
        tr.find('.product-price').val(parseFloat(price).toFixed(2));
        tr.find('.product-qty').val(1);
        calculateRowTotal(tr);
    });

    $(document).on('input', '.product-qty', function() {
        let tr = $(this).closest('tr');
        let option = tr.find('.product-select option:selected');
        let stock = option.data('stock') || 0;
        let qty = parseInt($(this).val()) || 0;

        if (qty > stock) {
            tr.find('.stock-warning').removeClass('d-none');
        } else {
            tr.find('.stock-warning').addClass('d-none');
        }

        calculateRowTotal(tr);
    });

    function calculateRowTotal(tr) {
        let price = parseFloat(tr.find('.product-price').val()) || 0;
        let qty = parseInt(tr.find('.product-qty').val()) || 0;
        let total = price * qty;
        tr.find('.product-total').val(total.toFixed(2));
        calculateTotals();
    }

    function calculateTotals() {
        let subtotal = 0;
        $('.product-total').each(function() {
            subtotal += parseFloat($(this).val()) || 0;
        });

        let tax = subtotal * 0.10; // 10% tax
        let grandTotal = subtotal + tax;

        $('#summary-subtotal').text(subtotal.toFixed(2));
        $('#summary-tax').text(tax.toFixed(2));
        $('#summary-total').text(grandTotal.toFixed(2));

        $('#input-subtotal').val(subtotal.toFixed(2));
        $('#input-tax').val(tax.toFixed(2));
        $('#input-total').val(grandTotal.toFixed(2));
    }

    $('#createOrderForm').submit(function(e) {
        e.preventDefault();
        
        let hasError = false;
        $('.stock-warning').each(function() {
            if (!$(this).hasClass('d-none')) {
                hasError = true;
            }
        });

        if (hasError) {
            showError("Some quantities exceed available stock.");
            return;
        }

        let formData = $(this).serialize() + '&action=create_order';
        let btn = $('#btn-save-order');
        btn.prop('disabled', true).text('Processing...');

        $.ajax({
            url: BASE_URL + '/ajax/orders.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showSuccess("Order created! Redirecting to payment...");
                    setTimeout(function() {
                        window.location.href = BASE_URL + '/pages/checkout.php?order_id=' + response.order_id;
                    }, 1500);
                } else {
                    showError(response.error);
                    btn.prop('disabled', false).text('Create Order & Proceed to Pay');
                }
            },
            error: function() {
                showError("An error occurred");
                btn.prop('disabled', false).text('Create Order & Proceed to Pay');
            }
        });
    });
});
