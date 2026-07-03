// Setup global AJAX properties
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': CSRF_TOKEN
    },
    beforeSend: function() {
        $('#loader').removeClass('d-none');
    },
    complete: function() {
        $('#loader').addClass('d-none');
    },
    error: function(xhr) {
        let msg = 'Something went wrong!';
        if (xhr.responseJSON && xhr.responseJSON.error) {
            msg = xhr.responseJSON.error;
        } else if (xhr.responseText) {
            try {
                let res = JSON.parse(xhr.responseText);
                if (res.error) msg = res.error;
            } catch (e) {}
        }
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: msg
        });
    }
});

// Toast notification helper
const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
});

function showSuccess(msg) {
    Toast.fire({
        icon: 'success',
        title: msg
    });
}

function showError(msg) {
    Toast.fire({
        icon: 'error',
        title: msg
    });
}
