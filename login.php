<?php
require_once 'config/config.php';
require_once 'includes/csrf.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
            background: #fff;
        }
        .login-card h3 {
            font-weight: 600;
            color: #333;
        }
    </style>
</head>
<body>

<div class="login-card">
    <h3 class="text-center mb-4">Admin Login</h3>
    <form id="loginForm">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 py-2" id="loginBtn">Login</button>
    </form>
    <div class="text-center mt-3 text-muted small">
        Demo: admin@example.com / password123
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
<script>
    const BASE_URL = '<?php echo BASE_URL; ?>';
    
    $(document).ready(function() {
        $('#loginForm').submit(function(e) {
            e.preventDefault();
            
            let btn = $('#loginBtn');
            btn.prop('disabled', true).text('Logging in...');
            
            $.ajax({
                url: BASE_URL + '/ajax/auth.php',
                type: 'POST',
                data: $(this).serialize() + '&action=login',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        window.location.href = BASE_URL + '/index.php';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Login Failed',
                            text: response.error
                        });
                        btn.prop('disabled', false).text('Login');
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred during login.'
                    });
                    btn.prop('disabled', false).text('Login');
                }
            });
        });
    });
</script>
</body>
</html>
