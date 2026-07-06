$(document).ready(function () {
    let currentPage = 1;
    let currentSearch = '';

    loadCustomers();

    $('#search-customer').on('keyup', function () {
        currentSearch = $(this).val();
        currentPage = 1;
        loadCustomers();
    });

    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        currentPage = $(this).data('page');
        loadCustomers()
    })

    function loadCustomers() {
        $.ajax({
            url: BASE_URL + '/ajax/customers.php',
            type: 'GET',
            data: {
                action: 'fetch',
                page: currentPage,
                search: currentSearch
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    let html = '';
                    if (response.data.customers.length > 0) {
                        response.data.customers.forEach(function (customer) {
                            html += `
                                <tr>
                                    <td>${customer.id}</td>
                                    <td>${customer.name}</td>
                                    <td>${customer.email}</td>
                                    <td>${customer.phone}</td>
                                    <td>${customer.address}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info btn-edit" data-id="${customer.id}" title="Edit"><i class="fas fa-edit text-white"></i></button>
                                        <button class="btn btn-sm btn-danger btn-delete" data-id="${customer.id}" title="Delete"><i class="fas fa-trash text-white"></i></button>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr><td colspan="6" class="text-center">No customers found.</td></tr>';
                    }
                    $('#customers-table-body').html(html);

                    let paginationHtml = '';
                    let totalPages = response.data.total_pages;
                    if (totalPages > 1) {
                        for (let i = 1; i <= totalPages; i++) {
                            let active = i === currentPage ? 'active' : '';
                            paginationHtml += `<li class="page-item ${active}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                        }
                    }
                    $('#customers-pagination').html(paginationHtml);
                }
            }
        });
    }

    $('#btn-add-customer').click(function () {
        $('#customerForm')[0].reset();
        $('#customer_id').val('');
        $('#customerModalTitle').text('Add Customer');
        $('#customerModal').modal('show');
    });

    $('#customerForm').submit(function (e) {
        e.preventDefault();

        let formData = $(this).serialize() + '&action=save&csrf_token=' + CSRF_TOKEN;
        let btn = $('#btn-save-customer');
        btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: BASE_URL + '/ajax/customers.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                btn.prop('disabled', false).text('Save Customer');
                if (response.success) {
                    $('#customerModal').modal('hide');
                    showSuccess(response.message);
                    loadCustomers();
                } else {
                    showError(response.error)
                }
            },
            error: function () {
                btn.prop('disabled', false).text('Save Customer');
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        let id = $(this).data('id');
        $.ajax({
            url: BASE_URL + '/ajax/customers.php',
            type: 'GET',
            data: { action: 'get', id: id },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    let c = response.data;
                    $('#customer_id').val(c.id);
                    $('#customer_name').val(c.name);
                    $('#customer_email').val(c.email);
                    $('#customer_phone').val(c.phone);
                    $('#customer_address').val(c.address);

                    $('#customerModalTitle').text('Edit Customer');
                    $('#customerModal').modal('show');
                } else {
                    showError(response.error);
                }
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: BASE_URL + '/ajax/customers.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        id: id,
                        csrf_token: CSRF_TOKEN
                    },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            showSuccess(response.message);
                            loadCustomers();
                        } else {
                            showError(response.error);
                        }
                    }
                });
            }
        });
    });
});
