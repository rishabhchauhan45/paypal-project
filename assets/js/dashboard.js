$(document).ready(function() {
    loadDashboardStats();
    
    function loadDashboardStats() {
        $.ajax({
            url: BASE_URL + '/ajax/dashboard_stats.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#stat-products').text(response.data.total_products);
                    $('#stat-orders').text(response.data.total_orders);
                    $('#stat-revenue').text('$' + parseFloat(response.data.total_revenue).toFixed(2));
                    $('#stat-pending').text(response.data.pending_orders);
                    
                    let html = '';
                    if (response.data.recent_transactions.length > 0) {
                        response.data.recent_transactions.forEach(function(txn) {
                            let badgeClass = txn.payment_status === 'COMPLETED' ? 'bg-success' : 'bg-warning';
                            html += `
                                <tr>
                                    <td>${txn.paypal_transaction_id}</td>
                                    <td>#${txn.order_id}</td>
                                    <td>${txn.payer_name || 'N/A'}</td>
                                    <td>$${parseFloat(txn.amount).toFixed(2)}</td>
                                    <td><span class="badge ${badgeClass}">${txn.payment_status}</span></td>
                                    <td>${txn.created_at}</td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr><td colspan="6" class="text-center">No recent transactions.</td></tr>';
                    }
                    $('#recent-transactions').html(html);
                } else {
                    showError(response.error);
                }
            }
        });
    }
});
