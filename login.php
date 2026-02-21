<?php

/**
 * Hamro Pustak - Login Page
 */
require_once 'includes/db.php';
require_once 'includes/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$redirect = $_GET['redirect'] ?? 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($conn, $_POST['email']);
    $password = $_POST['password'];

    $user = get_user_by_email($conn, $email);

    if ($user && password_verify($password, $user['password'])) {
        login_user($user);
        header("Location: $redirect");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}

$page_title = "Login";
require_once 'includes/header.php';
?>

<div class="auth-page py-5 bg-light min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="auth-card card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h1 class="h3 fw-bold">Sign In</h1>
                            <p class="text-muted small">Welcome back! Please enter your details.</p>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger border-0 small text-center mb-4" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <style>
                            .auth-card {
                                transition: transform 0.3s ease;
                            }

                            .auth-page {
                                background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
                            }

                            .form-control:focus {
                                box-shadow: 0 0 0 4px rgba(0, 123, 255, 0.1);
                            }

                            .password-toggle-btn {
                                cursor: pointer;
                                z-index: 10;
                            }
                        </style>

                        <form method="POST" id="loginForm" novalidate>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input type="email" name="email" class="form-control rounded-pill px-3" placeholder="alex@example.com" required autofocus>
                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-bold">Password</label>
                                    <a href="#" class="small text-decoration-none">Forgot password?</a>
                                </div>
                                <div class="position-relative">
                                    <input type="password" name="password" id="passwordInput" class="form-control rounded-pill px-3 pe-5" placeholder="••••••••" required>
                                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted password-toggle-btn" onclick="togglePassword('passwordInput', this)">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                    <div class="invalid-feedback">
                                        Please enter your password.
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold mb-4">
                                Sign In
                            </button>

                            <div class="text-center">
                                <p class="small text-muted mb-0">Don't have an account? <a href="register.php?redirect=<?php echo urlencode($redirect); ?>" class="fw-bold text-decoration-none">Create account</a></p>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="index.php" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Back to Home</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }

    // Bootstrap validation
    (function() {
        'use strict'
        const form = document.getElementById('loginForm')
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })()
</script>

<?php require_once 'includes/footer.php'; ?>