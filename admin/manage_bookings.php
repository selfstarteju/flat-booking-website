<?php
require_once '../includes/config.php';

// Auth Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Ensure bookings query executes
$bookings = $conn->query("
    SELECT b.*, 
           p.title as prop_title, 
           t.full_name as tenant_name, t.phone as tenant_phone,
           o.full_name as owner_name, o.phone as owner_phone
    FROM bookings b 
    JOIN properties p ON b.property_id = p.id 
    JOIN users t ON b.user_id = t.id
    JOIN users o ON b.owner_id = o.id
    ORDER BY b.booking_date DESC
");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - Admin</title>
    <!-- ... Similar CSS includes ... -->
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
            <h2 class="fw-bold mb-0">System Bookings Overview</h2>
            <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill shadow-sm"><?= $bookings->num_rows ?> Total</span>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase tracking-wider">
                            <tr>
                                <th class="ps-4 py-3">Property</th>
                                <th>Tenant</th>
                                <th>Owner</th>
                                <th>Amount & Status</th>
                                <th class="text-end pe-4">Inv</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($bookings->num_rows > 0): ?>
                                <?php while($row = $bookings->fetch_assoc()): ?>
                                    <tr class="border-bottom">
                                        <td class="ps-4 py-3 w-25">
                                            <div class="fw-bold text-dark text-truncate" style="max-width:200px;" title="<?= htmlspecialchars($row['prop_title']) ?>"><?= htmlspecialchars($row['prop_title']) ?></div>
                                            <div class="small text-muted"><i class="bi bi-calendar"></i> <?= date('d M, Y', strtotime($row['booking_date'])) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($row['tenant_name']) ?></div>
                                            <div class="small text-muted"><i class="bi bi-telephone text-primary"></i> <?= htmlspecialchars($row['tenant_phone']) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($row['owner_name']) ?></div>
                                            <div class="small text-muted"><i class="bi bi-telephone text-success"></i> <?= htmlspecialchars($row['owner_phone']) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark mb-1">₹<?= number_format($row['amount']) ?></div>
                                            <?php 
                                            // Status Badges
                                            $app_color = $row['status'] == 'approved' ? 'success' : ($row['status'] == 'rejected' ? 'danger' : 'warning text-dark');
                                            $pay_color = $row['payment_status'] == 'paid' ? 'success' : 'secondary';
                                            ?>
                                            <div class="d-flex gap-1">
                                                <span class="badge bg-<?= $app_color ?> px-2 py-1 rounded" style="font-size:0.7rem;"><?= ucfirst($row['status']) ?></span>
                                                <span class="badge bg-<?= $pay_color ?> px-2 py-1 rounded" style="font-size:0.7rem;">Pay: <?= ucfirst($row['payment_status']) ?></span>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if ($row['status'] === 'approved' && $row['payment_status'] === 'paid'): ?>
                                                <a href="../generate_invoice.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-outline-danger border px-2 shadow-sm rounded-circle" title="View Invoice">
                                                    <i class="bi bi-file-pdf"></i>
                                                </a>
                                            <?php else: ?>
                                                <button disabled class="btn btn-sm btn-outline-secondary border px-2 rounded-circle" title="Invoice Not Ready"><i class="bi bi-file-pdf"></i></button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">No bookings found in the system.</td></tr>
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
