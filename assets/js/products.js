$(document).ready(function() {
    let currentPage = 1;
    let currentSearch = '';

    loadProducts();

    $('#search-product').on('keyup', function() {
        currentSearch = $(this).val();
        currentPage = 1;
        loadProducts();
    });

    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        currentPage = $(this).data('page');
        loadProducts();
    });

    function loadProducts() {
        $.ajax({
            url: BASE_URL + '/ajax/products.php',
            type: 'GET',
            data: {
                action: 'fetch',
                page: currentPage,
                search: currentSearch
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    let html = '';
                    if (response.data.products.length > 0) {
                        response.data.products.forEach(function(product) {
                            let img = product.image ? `<img src="${BASE_URL}/uploads/${product.image}" alt="" width="50" height="50" style="object-fit:cover" class="rounded">` : '-';
                            html += `
                                <tr>
                                    <td>${product.id}</td>
                                    <td>${img}</td>
                                    <td>${product.name}</td>
                                    <td>$${parseFloat(product.price).toFixed(2)}</td>
                                    <td>${product.stock}</td>
                                    <td>
                                        <button class="btn btn-sm btn-info btn-edit" data-id="${product.id}" title="Edit"><i class="fas fa-edit text-white"></i></button>
                                        <button class="btn btn-sm btn-danger btn-delete" data-id="${product.id}" title="Delete"><i class="fas fa-trash text-white"></i></button>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr><td colspan="6" class="text-center">No products found.</td></tr>';
                    }
                    $('#products-table-body').html(html);

                    // Pagination
                    let paginationHtml = '';
                    let totalPages = response.data.total_pages;
                    if (totalPages > 1) {
                        for (let i = 1; i <= totalPages; i++) {
                            let active = i === currentPage ? 'active' : '';
                            paginationHtml += `<li class="page-item ${active}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                        }
                    }
                    $('#products-pagination').html(paginationHtml);
                }
            }
        });
    }

    $('#btn-add-product').click(function() {
        $('#productForm')[0].reset();
        $('#product_id').val('');
        $('#image-preview').html('');
        $('#productModalTitle').text('Add Product');
        $('#productModal').modal('show');
    });

    $('#productForm').submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        formData.append('action', 'save');
        formData.append('csrf_token', CSRF_TOKEN);

        let btn = $('#btn-save-product');
        btn.prop('disabled', true).text('Saving...');

        $.ajax({
            url: BASE_URL + '/ajax/products.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                btn.prop('disabled', false).text('Save Product');
                if (response.success) {
                    $('#productModal').modal('hide');
                    showSuccess(response.message);
                    loadProducts();
                } else {
                    showError(response.error);
                }
            },
            error: function() {
                btn.prop('disabled', false).text('Save Product');
            }
        });
    });

    $(document).on('click', '.btn-edit', function() {
        let id = $(this).data('id');
        $.ajax({
            url: BASE_URL + '/ajax/products.php',
            type: 'GET',
            data: { action: 'get', id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    let p = response.data;
                    $('#product_id').val(p.id);
                    $('#product_name').val(p.name);
                    $('#product_desc').val(p.description);
                    $('#product_price').val(p.price);
                    $('#product_stock').val(p.stock);
                    
                    if (p.image) {
                        $('#image-preview').html(`<img src="${BASE_URL}/uploads/${p.image}" width="100" class="rounded mt-2">`);
                    } else {
                        $('#image-preview').html('');
                    }

                    $('#productModalTitle').text('Edit Product');
                    $('#productModal').modal('show');
                } else {
                    showError(response.error);
                }
            }
        });
    });

    $(document).on('click', '.btn-delete', function() {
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
                    url: BASE_URL + '/ajax/products.php',
                    type: 'POST',
                    data: {
                        action: 'delete',
                        id: id,
                        csrf_token: CSRF_TOKEN
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            showSuccess(response.message);
                            loadProducts();
                        } else {
                            showError(response.error);
                        }
                    }
                });
            }
        });
    });
});
