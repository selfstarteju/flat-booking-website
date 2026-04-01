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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    // Check admin first
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['username'];
            $_SESSION['role'] = 'admin';
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        // Check users table
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                
                if ($user['role'] === 'owner') {
                    header("Location: owner_dashboard.php");
                } else {
                    header("Location: index.php");
                }
                exit();
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "No account found with that email.";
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
    }
    .auth-bg-blob {
        position: absolute;
        filter: blur(80px);
        z-index: -1;
        opacity: 0.5;
    }
    .blob-1 { top: 10%; left: 10%; width: 300px; height: 300px; background: var(--primary-light); border-radius: 50%; }
    .blob-2 { bottom: 10%; right: 10%; width: 400px; height: 400px; background: var(--secondary-color); border-radius: 50%; }
</style>

<div class="auth-page position-relative overflow-hidden">
    <!-- Decorative background blobs -->
    <div class="auth-bg-blob blob-1"></div>
    <div class="auth-bg-blob blob-2"></div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="glass-panel p-5 fade-in-up">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 70px; height: 70px;">
                            <i class="bi bi-box-arrow-in-right fs-1"></i>
                        </div>
                        <h2 class="fw-bold text-dark">Welcome Back</h2>
                        <p class="text-muted">Sign in to your account to continue</p>
                    </div>

                    <?php if($error): ?>
                        <div class="alert alert-danger rounded-4 border-0 shadow-sm d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <div><?= $error ?></div>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-4 position-relative">
                            <label class="form-label fw-semibold text-muted small ms-1">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 border-2 rounded-start-4 ps-3">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email" name="email" class="form-control form-control-custom border-start-0 ps-0 rounded-end-4" required placeholder="name@example.com">
                            </div>
                        </div>

                        <div class="mb-4 position-relative">
                            <label class="form-label fw-semibold text-muted small ms-1 d-flex justify-content-between">
                                Password
                                <a href="forgot_password.php" class="text-primary text-decoration-none">Forgot?</a>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 border-2 rounded-start-4 ps-3">
                                    <i class="bi bi-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" id="password" class="form-control form-control-custom border-start-0 border-end-0 ps-0" required placeholder="••••••••">
                                <span class="input-group-text bg-transparent border-start-0 border-2 rounded-end-4 pe-3" style="cursor: pointer;" onclick="togglePassword()">
                                    <i class="bi bi-eye text-muted" id="toggleIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-4 form-check ms-1">
                            <input type="checkbox" class="form-check-input border-2" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember">Remember me for 30 days</label>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-3 mb-4 rounded-4 fs-5">
                            Sign In
                        </button>
                    </form>

                    <div class="text-center text-muted">
                        Don't have an account? <a href="register.php" class="text-primary fw-bold text-decoration-none ms-1">Sign up now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        pwd.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
