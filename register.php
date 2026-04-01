<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/dashboard.php");
    } else {
        header("Location: index.php");
    }
    exit();
}

$error = '';
$success = '';

// Check if registration is allowed
if (get_setting('allow_registration') == '0') {
    $error = "Registration is currently disabled by the administrator.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && get_setting('allow_registration') == '1') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $role = sanitize($_POST['role']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif (!in_array($role, ['user', 'owner'])) {
        $error = "Invalid role selected.";
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error = "Email is already registered.";
        } else {
            // Check if admin email exists matching
            $stmt = $conn->prepare("SELECT id FROM admin WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                $error = "Email is already registered.";
            } else {
                // Insert user
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $full_name, $email, $phone, $hashed_password, $role);
                
                if ($stmt->execute()) {
                    $success = "Registration successful! You can now login.";
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        }
    }
}
?>

<?php require_once 'includes/header.php'; ?>

<style>
    .auth-page {
        min-height: 100vh;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
        display: flex;
        align-items: center;
        padding-top: 80px; /* Account for fixed nav */
        padding-bottom: 40px;
    }
    .auth-bg-blob {
        position: absolute;
        filter: blur(80px);
        z-index: -1;
        opacity: 0.5;
    }
    .blob-1 { top: 10%; left: 10%; width: 300px; height: 300px; background: var(--primary-light); border-radius: 50%; }
    .blob-2 { bottom: 10%; right: 10%; width: 400px; height: 400px; background: var(--secondary-color); border-radius: 50%; }

    /* Custom Radio Buttons for Role Selection */
    .role-select-card {
        border: 2px solid #E2E8F0;
        border-radius: 12px;
        padding: 1.5rem;
        cursor: pointer;
        transition: var(--transition);
        height: 100%;
    }
    .role-input:checked + .role-select-card {
        border-color: var(--primary-color);
        background: rgba(79, 70, 229, 0.05);
        transform: translateY(-2px);
    }
    .role-input:checked + .role-select-card .role-icon {
        color: var(--primary-color) !important;
    }
</style>

<div class="auth-page position-relative overflow-hidden">
    <!-- Decorative background blobs -->
    <div class="auth-bg-blob blob-1"></div>
    <div class="auth-bg-blob blob-2"></div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="glass-panel p-5 fade-in-up">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 70px; height: 70px;">
                            <i class="bi bi-person-plus fs-1"></i>
                        </div>
                        <h2 class="fw-bold text-dark">Create an Account</h2>
                        <p class="text-muted">Join FlatBooks to find or list your perfect property</p>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-danger rounded-4 border-0 shadow-sm d-flex align-items-center mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <div><?= $error ?></div>
                        </div>
                    <?php endif; ?>

                    <?php if($success): ?>
                        <div class="alert alert-success rounded-4 border-0 shadow-sm d-flex align-items-center flex-column justify-content-center text-center py-5 mb-0">
                            <i class="bi bi-check-circle-fill text-success fs-1 mb-3"></i>
                            <h4 class="fw-bold">Success!</h4>
                            <p class="mb-4"><?= $success ?></p>
                            <a href="login.php" class="btn btn-primary-custom px-5 py-3 rounded-pill">Proceed to Login</a>
                        </div>
                    <?php else: ?>
                        <?php if(get_setting('allow_registration') == '1'): ?>
                        <form action="" method="POST">
                            <h6 class="text-muted fw-bold mb-3">I want to:</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label class="w-100">
                                        <input type="radio" name="role" value="user" class="d-none role-input" required checked>
                                        <div class="role-select-card text-center text-muted">
                                            <i class="bi bi-search fs-1 role-icon mb-2 d-block"></i>
                                            <h6 class="fw-bold mb-1 text-dark">Rent a Flat</h6>
                                            <small>I am a tenant looking for a home.</small>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="w-100">
                                        <input type="radio" name="role" value="owner" class="d-none role-input" required>
                                        <div class="role-select-card text-center text-muted">
                                            <i class="bi bi-house-door fs-1 role-icon mb-2 d-block"></i>
                                            <h6 class="fw-bold mb-1 text-dark">List a Flat</h6>
                                            <small>I am an owner renting out properties.</small>
                                        </div>
                                    </label>
                                </div>
                            </div>

                        <div class="mb-3 position-relative">
                            <label class="form-label fw-semibold text-muted small ms-1">Full Name</label>
                            <input type="text" name="full_name" class="form-control form-control-custom" required placeholder="John Doe">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6 position-relative">
                                <label class="form-label fw-semibold text-muted small ms-1">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-custom" required placeholder="name@example.com">
                            </div>
                            <div class="col-md-6 position-relative">
                                <label class="form-label fw-semibold text-muted small ms-1">Phone Number</label>
                                <input type="tel" name="phone" class="form-control form-control-custom" required placeholder="+91 98765 43210">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6 position-relative">
                                <label class="form-label fw-semibold text-muted small ms-1">Password</label>
                                <input type="password" name="password" class="form-control form-control-custom" required placeholder="••••••••" minlength="6">
                            </div>
                            <div class="col-md-6 position-relative">
                                <label class="form-label fw-semibold text-muted small ms-1">Confirm Password</label>
                                <input type="password" name="confirm_password" class="form-control form-control-custom" required placeholder="••••••••" minlength="6">
                            </div>
                        </div>

                        <div class="mb-4 form-check ms-1">
                            <input type="checkbox" class="form-check-input border-2" id="terms" required>
                            <label class="form-check-label text-muted small" for="terms">
                                I agree to the <a href="terms.php" class="text-primary text-decoration-none">Terms of Service</a> and <a href="privacy.php" class="text-primary text-decoration-none">Privacy Policy</a>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-3 mb-4 rounded-4 fs-5">
                            Create Account
                        </button>
                    </form>

                    <div class="text-center text-muted">
                        Already have an account? <a href="login.php" class="text-primary fw-bold text-decoration-none ms-1">Sign in here</a>
                    </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
