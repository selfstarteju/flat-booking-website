<?php
require_once '../includes/config.php';

// Auth Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Delete Property Logic
if (isset($_POST['delete_id'])) {
    $del_id = sanitize($_POST['delete_id']);
    // Due to ON DELETE CASCADE in users, and properties schemas, any related images or bookings get deleted automatically.
    $stmt = $conn->prepare("DELETE FROM properties WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    if ($stmt->execute()) {
        $msg = "<div class='alert alert-success mt-3 shadow-sm'>Property deleted successfully.</div>";
    }
}

// Ensure properties query executes without err
$props = $conn->query("SELECT p.*, u.full_name as owner_name FROM properties p JOIN users u ON p.owner_id = u.id ORDER BY p.created_at DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties - Admin</title>
    <!-- ... Similar CSS includes as dashboard.php ... -->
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
            <h2 class="fw-bold mb-0">Manage Properties</h2>
            <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill shadow-sm"><?= $props->num_rows ?> Total</span>
        </div>
        
        <?= $msg ?? '' ?>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase tracking-wider">
                            <tr>
                                <th class="ps-4 py-3">Property Details</th>
                                <th>Owner</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($props->num_rows > 0): ?>
                                <?php while($row = $props->fetch_assoc()): ?>
                                    <tr class="border-bottom">
                                        <td class="ps-4 py-3 w-25">
                                            <div class="fw-bold text-dark text-truncate" style="max-width:250px" title="<?= htmlspecialchars($row['title']) ?>"><?= htmlspecialchars($row['title']) ?></div>
                                            <div class="small text-muted"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($row['location']) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold"><?= htmlspecialchars($row['owner_name']) ?></div>
                                            <div class="badge bg-light text-muted border border-secondary mt-1">ID: <?= $row['owner_id'] ?></div>
                                        </td>
                                        <td class="fw-bold text-dark">₹<?= number_format($row['price']) ?></td>
                                        <td>
                                            <?php
                                            if ($row['status'] == 'approved') $b_color = 'success';
                                            elseif ($row['status'] == 'pending') $b_color = 'warning text-dark';
                                            else $b_color = 'danger';
                                            ?>
                                            <span class="badge bg-<?= $b_color ?> px-2 py-1 rounded"><?= ucfirst($row['status']) ?></span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <a href="../property_details.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary border px-2 shadow-sm rounded-circle me-1" title="View In New Tab"><i class="bi bi-box-arrow-up-right"></i></a>
                                            <form action="" method="POST" class="d-inline">
                                                <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger border px-2 shadow-sm rounded-circle" onclick="return confirm('Are you sure you want to permanently delete this property?')" title="Delete"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center py-5 text-muted">No properties found.</td></tr>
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
