<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $admin = $conn->query("SELECT * FROM admin WHERE id = " . (int)$_SESSION['user_id'])->fetch_assoc();

    if (!password_verify($current, $admin['password'])) {
        $msg = '<div class="alert alert-danger rounded-3">Current password is incorrect.</div>';
    } elseif ($new !== $confirm) {
        $msg = '<div class="alert alert-danger rounded-3">New passwords do not match.</div>';
    } elseif (strlen($new) < 8) {
        $msg = '<div class="alert alert-danger rounded-3">Password must be at least 8 characters long.</div>';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $_SESSION['user_id']);
        $stmt->execute();
        $msg = '<div class="alert alert-success rounded-3"><i class="bi bi-check-circle-fill me-2"></i>Password updated successfully!</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; display: flex; min-height: 100vh; font-family: 'Outfit', sans-serif; }
        .sidebar { background: #1e293b; color: white; min-height: 100vh; position: sticky; top: 0; }
        .sidebar-link { color: #94a3b8; padding: 10px 16px; text-decoration: none; border-radius: 8px; margin-bottom: 3px; display: flex; align-items: center; transition: all 0.2s; font-size: 0.95rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-section-label { color: #475569; font-size: 0.68rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 0 16px; margin-bottom: 4px; margin-top: 0; }
        .card-panel { background: white; border-radius: 16px; padding: 32px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1.5px solid #f1f5f9; max-width: 520px; }
        .form-control { border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 11px 14px; }
        .form-control:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
    </style>
</head>
<body>
<div class="d-flex flex-grow-1 flex-column flex-lg-row">
    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="flex-grow-1 p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-5">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                <i class="bi bi-shield-lock fs-3"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0">Change Password</h2>
                <p class="text-muted mb-0">Update your admin account password</p>
            </div>
        </div>

        <div class="card-panel">
            <?= $msg ?>
            <form method="POST" action="">
                <div class="mb-4">
                    <label class="form-label fw-semibold text-muted small text-uppercase">Current Password</label>
                    <div class="input-group">
                        <input type="password" name="current_password" id="p1" class="form-control border-end-0" required placeholder="Enter current password">
                        <span class="input-group-text bg-white border-start-0" style="cursor:pointer;" onclick="toggleVis('p1','e1')"><i class="bi bi-eye text-muted" id="e1"></i></span>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold text-muted small text-uppercase">New Password</label>
                    <div class="input-group">
                        <input type="password" name="new_password" id="p2" class="form-control border-end-0" required placeholder="Min. 8 characters">
                        <span class="input-group-text bg-white border-start-0" style="cursor:pointer;" onclick="toggleVis('p2','e2')"><i class="bi bi-eye text-muted" id="e2"></i></span>
                    </div>
                    <div class="form-text text-muted mt-1">Use a strong password with letters, numbers, and symbols.</div>
                </div>
                <div class="mb-5">
                    <label class="form-label fw-semibold text-muted small text-uppercase">Confirm New Password</label>
                    <div class="input-group">
                        <input type="password" name="confirm_password" id="p3" class="form-control border-end-0" required placeholder="Repeat new password">
                        <span class="input-group-text bg-white border-start-0" style="cursor:pointer;" onclick="toggleVis('p3','e3')"><i class="bi bi-eye text-muted" id="e3"></i></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold fs-5">
                    <i class="bi bi-lock-fill me-2"></i>Update Password
                </button>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleVis(inputId, iconId) {
    const i = document.getElementById(inputId);
    const e = document.getElementById(iconId);
    i.type = i.type === 'password' ? 'text' : 'password';
    e.classList.toggle('bi-eye');
    e.classList.toggle('bi-eye-slash');
}
</script>
</body>
</html>
