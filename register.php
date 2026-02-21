<?php
/**
 * Hamro Pustak - Registration Page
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
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $register = register_user($conn, $name, $email, $phone, $password);
        if ($register['success']) {
            header("Location: $redirect");
            exit;
        } else {
            $error = $register['message'];
        }
    }
}

$page_title = "Register";
require_once 'includes/header.php';
?>

<div class="auth-page py-5 bg-light min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h1 class="h3 fw-bold">Join Us</h1>
                            <p class="text-muted small">Create an account to start shopping.</p>
                        </div>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger border-0 small text-center mb-4" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

<style>
.auth-page {
    background: linear-gradient(135deg, #f8f9fa 0%, #e1e7ec 100%);
}
.form-control:focus {
    border-color: #000;
    box-shadow: 0 0 0 4px rgba(0, 0, 0, 0.1);
}
.password-toggle-btn {
    cursor: pointer;
    z-index: 10;
}
</style>

                        <form method="POST" id="registerForm" novalidate onsubmit="return validatePasswords(event)">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Full Name</label>
                                    <input type="text" name="name" class="form-control rounded-3" placeholder="John Doe" required>
                                    <div class="invalid-feedback">
                                        Please enter your full name.
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Email Address</label>
                                    <input type="email" name="email" class="form-control rounded-3" placeholder="john@example.com" required>
                                    <div class="invalid-feedback">
                                        Please enter a valid email address.
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control rounded-3" placeholder="98XXXXXXXX" pattern="[0-9]{10}" required>
                                    <div class="invalid-feedback">
                                        Please enter a valid 10-digit phone number.
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Password</label>
                                    <div class="position-relative">
                                        <input type="password" name="password" id="regPassword" class="form-control rounded-3 pe-5" placeholder="••••••••" required minlength="6">
                                        <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted password-toggle-btn" onclick="togglePassword('regPassword', this)">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                        <div class="invalid-feedback">
                                            Password must be at least 6 characters.
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Confirm Password</label>
                                    <div class="position-relative">
                                        <input type="password" name="confirm_password" id="regConfirmPassword" class="form-control rounded-3 pe-5" placeholder="••••••••" required>
                                        <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted password-toggle-btn" onclick="togglePassword('regConfirmPassword', this)">
                                            <i class="bi bi-eye"></i>
                                        </span>
                                        <div class="invalid-feedback">
                                            Passwords do not match.
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-check my-4 small">
                                <input class="form-check-input" type="checkbox" id="termsAgree" required>
                                <label class="form-check-label text-muted" for="termsAgree">
                                    I agree to the <a href="terms.php" class="text-decoration-none">Terms and Conditions</a>
                                </label>
                                <div class="invalid-feedback">
                                    You must agree before submitting.
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-bold mb-4 shadow">
                                Create Account
                            </button>
                            
                            <div class="text-center">
                                <p class="small text-muted mb-0">Already have an account? <a href="login.php" class="fw-bold text-decoration-none text-primary">Sign in</a></p>
                            </div>
                        </form>
                    </div>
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

function validatePasswords(event) {
    const form = document.getElementById('registerForm');
    const pass = document.getElementById('regPassword');
    const confirm = document.getElementById('regConfirmPassword');
    
    if (pass.value !== confirm.value) {
        confirm.setCustomValidity('Passwords do not match');
    } else {
        confirm.setCustomValidity('');
    }
    
    if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    form.classList.add('was-validated');
}

// Clear custom validity on input
document.getElementById('regConfirmPassword').addEventListener('input', function() {
    this.setCustomValidity('');
});
document.getElementById('regPassword').addEventListener('input', function() {
    // If we want to re-check match on typing in main password
    const confirm = document.getElementById('regConfirmPassword');
    if (confirm.value && this.value !== confirm.value) {
       // We can trigger validation check, but usually best to leave until submit or blur
    } else {
       confirm.setCustomValidity('');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>