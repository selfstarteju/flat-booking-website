<?php
require_once '../includes/config.php';

// Auth Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Delete User Logic
if (isset($_POST['delete_id'])) {
    $del_id = sanitize($_POST['delete_id']);
    // Cascade delete handles properties, bookings, etc
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success mt-3 shadow-sm'>User deleted successfully. All their related data has been removed.</div>";
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f1f5f9; display: flex; min-height: 100vh; font-family: 'Outfit', sans-serif; }
        .sidebar { background: #1e293b; color: white; min-height: 100vh; position: sticky; top: 0; }
        .sidebar-link { color: #94a3b8; padding: 10px 16px; text-decoration: none; border-radius: 8px; margin-bottom: 3px; display: flex; align-items: center; transition: all 0.2s; font-size: 0.95rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-section-label { color: #475569; font-size: 0.68rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 0 16px; margin-bottom: 4px; margin-top: 0; }
    </style>
</head>
<body>

<div class="container-fluid p-0 flex-grow-1 d-flex flex-column flex-lg-row">
    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Manage Users</h2>
            <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill shadow-sm"><?= $users->num_rows ?> Total</span>
        </div>
        
        <?= $msg ?? '' ?>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase tracking-wider">
                            <tr>
                                <th class="ps-4 py-3">Full Name</th>
                                <th>Contact Info</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($users->num_rows > 0): ?>
                                <?php while($row = $users->fetch_assoc()): ?>
                                    <tr class="border-bottom">
                                        <td class="ps-4 py-3 w-25">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                                    <?= strtoupper(substr($row['full_name'], 0, 1)) ?>
                                                </div>
                                                <div class="fw-semibold text-dark text-truncate"><?= htmlspecialchars($row['full_name']) ?></div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold text-dark"><i class="bi bi-envelope text-primary"></i> <?= htmlspecialchars($row['email']) ?></div>
                                            <div class="small text-muted"><i class="bi bi-telephone text-success"></i> <?= htmlspecialchars($row['phone']) ?></div>
                                        </td>
                                        <td>
                                            <?php 
                                            // Badge logic for roles
                                            $btn_color = $row['role'] == 'owner' ? 'info' : 'primary';
                                            $icon = $row['role'] == 'owner' ? 'house-door' : 'person';
                                            ?>
                                            <span class="badge bg-<?= $btn_color ?> text-dark px-2 border"><i class="bi bi-<?= $icon ?>"></i> <?= ucfirst($row['role']) ?></span>
                                        </td>
                                        <td>
                                            <span class="text-muted small"><?= date('M d, Y', strtotime($row['created_at'])) ?></span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <form action="" method="POST" class="d-inline">
                                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger border px-2 shadow-sm rounded-circle" onclick="return confirm('WARNING! Deleting a user will also delete all their properties, bookings, and image listings. Are you absolutely certain you want to proceed?')" title="Delete User"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">No users found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
