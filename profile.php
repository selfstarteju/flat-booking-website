<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

// Auth Check Admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = '';

// Handle Profile Updates
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = sanitize($_POST['full_name']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    
    // Check if email changed and if new email unique
    $check_email = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $check_email->bind_param("si", $email, $user_id);
    $check_email->execute();
    if ($check_email->get_result()->num_rows > 0) {
        $msg = "<div class='alert alert-danger shadow-sm'>Email is already in use by another account.</div>";
    } else {
        $update = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
        $update->bind_param("sssi", $full_name, $email, $phone, $user_id);
        if ($update->execute()) {
            $_SESSION['user_name'] = $full_name;
            $msg = "<div class='alert alert-success shadow-sm'>Profile updated successfully!</div>";
        }
    }
}

// Fetch Latest Data
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 fade-in-up">
            <div class="d-flex align-items-center gap-4 mb-5">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fs-1 fw-800 shadow-lg" style="width: 100px; height: 100px;">
                    <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                </div>
                <div>
                    <h1 class="fw-bold mb-1 text-dark">Profile Settings</h1>
                    <p class="text-muted fs-5 mb-0">Manage your personal information and security.</p>
                </div>
            </div>

            <div class="glass-panel p-4 p-md-5">
                <?= $msg ?>
                <form action="" method="POST">
                    <div class="row g-4">
                        <div class="col-12">
                            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2"><i class="bi bi-person-circle text-primary"></i> Basic Information</h5>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-muted small fw-bold text-uppercase">Full Name</label>
                            <input type="text" name="full_name" class="form-control form-control-custom" value="<?= htmlspecialchars($user['full_name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold text-uppercase">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-custom" value="<?= htmlspecialchars($user['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold text-uppercase">Phone Number</label>
                            <input type="tel" name="phone" class="form-control form-control-custom" value="<?= htmlspecialchars($user['phone']) ?>" required>
                        </div>
                        
                        <div class="col-12 mt-4 border-top pt-4">
                            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2"><i class="bi bi-shield-lock text-primary"></i> Account Details</h5>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold text-uppercase">Role</label>
                            <input type="text" class="form-control form-control-custom bg-light" value="<?= ucfirst($user['role']) ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold text-uppercase">Member Since</label>
                            <input type="text" class="form-control form-control-custom bg-light" value="<?= date('F d, Y', strtotime($user['created_at'])) ?>" readonly disabled>
                        </div>

                        <div class="col-12 mt-5">
                            <button type="submit" class="btn btn-primary-custom px-5 py-3 rounded-pill fw-bold shadow-lg">Save Changes <i class="bi bi-check2-circle ms-2"></i></button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="mt-4 p-4 glass-panel border-danger border-opacity-25 bg-danger bg-opacity-10 rounded-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-danger mb-1">Danger Zone</h5>
                        <p class="text-muted small mb-0">Permanently delete your account and all associated data.</p>
                    </div>
                    <button class="btn btn-outline-danger rounded-pill px-4" disabled title="Feature coming soon">Delete Account</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
