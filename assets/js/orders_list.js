$(document).ready(function() {
    loadOrders();

    function loadOrders() {
        $.ajax({
            url: BASE_URL + '/ajax/orders.php',
            type: 'GET',
            data: { action: 'fetch_orders' },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    let html = '';
                    if (response.data.length > 0) {
                        response.data.forEach(function(order) {
                            let statusBadge = order.payment_status === 'paid' ? 'bg-success' : 'bg-warning';
                            html += `
                                <tr>
                                    <td>#${order.id}</td>
                                    <td>${order.customer_name}</td>
                                    <td>$${parseFloat(order.grand_total).toFixed(2)}</td>
                                    <td><span class="badge ${statusBadge}">${order.payment_status.toUpperCase()}</span></td>
                                    <td>${order.created_at}</td>
                                    <td>
                                        <a href="${BASE_URL}/pages/invoice.php?id=${order.id}" class="btn btn-sm btn-info text-white" title="View Invoice"><i class="fas fa-file-invoice"></i> View</a>
                                        ${order.payment_status === 'unpaid' ? `<a href="${BASE_URL}/pages/checkout.php?order_id=${order.id}" class="btn btn-sm btn-primary">Pay</a>` : ''}
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr><td colspan="6" class="text-center">No orders found.</td></tr>';
                    }
                    $('#orders-table-body').html(html);
                }
            }
        });
    }
});
