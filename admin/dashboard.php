<?php
require_once '../includes/config.php';

// Authentication Check limit to admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$admin_name = $_SESSION['user_name'];

// --- Handle Property Approval/Rejection ---
if (isset($_POST['action']) && isset($_POST['property_id'])) {
    $prop_id = sanitize($_POST['property_id']);
    $action = sanitize($_POST['action']);
    
    $status_update = ($action === 'approve') ? 'approved' : 'rejected';
    
    $stmt = $conn->prepare("UPDATE properties SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status_update, $prop_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success'>Property listing $status_update successfully.</div>";
    }
}

// --- Stats Query ---
$stats = [
    'users' => $conn->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetch_row()[0],
    'owners' => $conn->query("SELECT COUNT(*) FROM users WHERE role = 'owner'")->fetch_row()[0],
    'props_total' => $conn->query("SELECT COUNT(*) FROM properties")->fetch_row()[0],
    'props_pending' => $conn->query("SELECT COUNT(*) FROM properties WHERE status = 'pending'")->fetch_row()[0],
    'bookings' => $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0]
];

// --- Fetch Pending Properties ---
$pending_props = $conn->query("SELECT p.*, u.full_name as owner_name FROM properties p JOIN users u ON p.owner_id = u.id WHERE p.status = 'pending' ORDER BY p.created_at ASC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FlatBooks</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { background-color: #f1f5f9; display: flex; min-height: 100vh; font-family: 'Outfit', sans-serif; }
        .sidebar { background: #1e293b; color: white; min-height: 100vh; position: sticky; top: 0; }
        .sidebar-link { color: #94a3b8; padding: 10px 16px; text-decoration: none; border-radius: 8px; margin-bottom: 3px; display: flex; align-items: center; transition: all 0.2s; font-size: 0.95rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-section-label { color: #475569; font-size: 0.68rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 0 16px; margin-bottom: 4px; margin-top: 0; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; border-left: 5px solid var(--primary-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container-fluid p-0 flex-grow-1 d-flex flex-column flex-lg-row">
    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="flex-grow-1 p-4">
        <h2 class="fw-bold mb-4">Dashboard Overview</h2>
        
        <?= $msg ?? '' ?>

        <!-- Quick Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #4F46E5;">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Total Users</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fs-2 fw-bold text-dark"><?= $stats['users'] + $stats['owners'] ?></div>
                        <i class="bi bi-people-fill text-muted fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #f59e0b;">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Properties Pending</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fs-2 fw-bold text-dark"><?= $stats['props_pending'] ?></div>
                        <i class="bi bi-house-exclamation text-muted fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #10b981;">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Total Listings</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fs-2 fw-bold text-dark"><?= $stats['props_total'] ?></div>
                        <i class="bi bi-houses-fill text-muted fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card" style="border-left-color: #ec4899;">
                    <div class="text-muted small fw-bold text-uppercase mb-1">Total Bookings</div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fs-2 fw-bold text-dark"><?= $stats['bookings'] ?></div>
                        <i class="bi bi-calendar-check-fill text-muted fs-3 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history me-2 text-warning"></i> Pending Property Approvals</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small">
                            <tr>
                                <th class="ps-4">Property</th>
                                <th>Owner</th>
                                <th>Rent</th>
                                <th>Location</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($pending_props->num_rows > 0): ?>
                                <?php while($p = $pending_props->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($p['title']) ?></div>
                                            <div class="small text-muted py-1 rounded bg-light d-inline-block px-2 mt-1"><?= htmlspecialchars($p['bhk_type']) ?></div>
                                        </td>
                                        <td><?= htmlspecialchars($p['owner_name']) ?></td>
                                        <td>₹<?= number_format($p['price']) ?></td>
                                        <td><?= htmlspecialchars($p['location']) ?></td>
                                        <td class="text-end pe-4">
                                            <form action="" method="POST" class="d-inline">
                                                <input type="hidden" name="property_id" value="<?= $p['id'] ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm" onclick="return confirm('Approve this listing?')">Approve</button>
                                            </form>
                                            <form action="" method="POST" class="d-inline">
                                                <input type="hidden" name="property_id" value="<?= $p['id'] ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm ms-1" onclick="return confirm('Reject this listing?')">Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-check2-circle fs-1 text-success opacity-50 d-block mb-3"></i>
                                        All caught up! No pending properties.
                                    </td>
                                </tr>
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
