<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

// Auth Check Owner
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['user_id'];
$msg = '';

// --- Handle Status Updates (Accept/Reject) ---
if (isset($_POST['booking_id']) && isset($_POST['action'])) {
    $booking_id = sanitize($_POST['booking_id']);
    $action = sanitize($_POST['action']);
    
    $status = ($action === 'approve') ? 'approved' : 'rejected';
    
    // Security check: Verify the booking belongs to this owner
    $check = $conn->prepare("SELECT id FROM bookings WHERE id = ? AND owner_id = ?");
    $check->bind_param("ii", $booking_id, $owner_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $booking_id);
        if ($stmt->execute()) {
            $msg = "<div class='alert alert-success shadow-sm rounded-4 mb-4'><i class='bi bi-check-circle me-2'></i> Booking request has been $status.</div>";
        }
    }
}

// Statistics for Owner
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM properties WHERE owner_id = ?) as total_properties,
        (SELECT COUNT(*) FROM bookings WHERE owner_id = ? AND status = 'pending') as pending_bookings,
        (SELECT SUM(amount) FROM bookings WHERE owner_id = ? AND payment_status = 'paid') as total_earnings,
        (SELECT COUNT(*) FROM bookings WHERE owner_id = ? AND status = 'approved') as approved_bookings
";
$stmt_stats = $conn->prepare($stats_query);
$stmt_stats->bind_param("iiii", $owner_id, $owner_id, $owner_id, $owner_id);
$stmt_stats->execute();
$stats_res = $stmt_stats->get_result()->fetch_assoc();

$stats = [
    'total_properties' => $stats_res['total_properties'] ?? 0,
    'pending_bookings' => $stats_res['pending_bookings'] ?? 0,
    'total_earnings' => $stats_res['total_earnings'] ?? 0,
    'approved_bookings' => $stats_res['approved_bookings'] ?? 0
];

// Fetch Pending Requests
$requests_stmt = $conn->prepare("
    SELECT b.*, p.title as prop_title, u.full_name as tenant_name, u.phone as tenant_phone, u.email as tenant_email
    FROM bookings b
    JOIN properties p ON b.property_id = p.id
    JOIN users u ON b.user_id = u.id
    WHERE b.owner_id = ? AND b.status = 'pending'
    ORDER BY b.booking_date ASC
");
$requests_stmt->bind_param("i", $owner_id);
$requests_stmt->execute();
$requests = $requests_stmt->get_result();

?>

<div class="container py-5 mt-5">
    <div class="row mb-5 align-items-center fade-in-up">
        <div class="col-md-8">
            <h1 class="fw-bold fs-2 mb-1">Owner Dashboard</h1>
            <p class="text-muted fs-5 mb-0">Track performance and manage incoming requests.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="add_property.php" class="btn btn-primary-custom rounded-pill px-4 shadow-sm"><i class="bi bi-plus-circle me-2"></i> List New Property</a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5 fade-in-up delay-1">
        <div class="col-lg-3 col-sm-6">
            <div class="glass-panel p-4 text-center h-100 transition-hover">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-houses fs-3"></i>
                </div>
                <h3 class="fw-800 mb-1"><?= $stats['total_properties'] ?></h3>
                <p class="text-muted small text-uppercase fw-bold mb-0">Total Listings</p>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="glass-panel p-4 text-center h-100 transition-hover">
                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <h3 class="fw-800 mb-1"><?= $stats['pending_bookings'] ?></h3>
                <p class="text-muted small text-uppercase fw-bold mb-0">Pending Requests</p>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="glass-panel p-4 text-center h-100 transition-hover">
                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-cash-stack fs-3"></i>
                </div>
                <h3 class="fw-800 mb-1">₹<?= number_format($stats['total_earnings']) ?></h3>
                <p class="text-muted small text-uppercase fw-bold mb-0">Total Earnings</p>
            </div>
        </div>
        <div class="col-lg-3 col-sm-6">
            <div class="glass-panel p-4 text-center h-100 transition-hover">
                <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-check-circle fs-3"></i>
                </div>
                <h3 class="fw-800 mb-1"><?= $stats['approved_bookings'] ?></h3>
                <p class="text-muted small text-uppercase fw-bold mb-0">Confirmed Deals</p>
            </div>
        </div>
    </div>

    <!-- Booking Requests -->
    <div class="fade-in-up delay-2">
        <h4 class="fw-bold mb-4">Incoming Booking Requests</h4>
        <?= $msg ?>
        
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3">Property</th>
                                <th>Tenant Details</th>
                                <th>Booking Date</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($requests->num_rows > 0): ?>
                                <?php while($row = $requests->fetch_assoc()): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['prop_title']) ?></div>
                                            <div class="small text-muted">Amount: ₹<?= number_format($row['amount']) ?></div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= htmlspecialchars($row['tenant_name']) ?></div>
                                            <div class="small text-muted"><i class="bi bi-telephone"></i> <?= htmlspecialchars($row['tenant_phone']) ?></div>
                                        </td>
                                        <td><?= date('d M, Y', strtotime($row['booking_date'])) ?></td>
                                        <td class="text-end pe-4">
                                            <form action="" method="POST" class="d-inline">
                                                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm border-0">Approve</button>
                                            </form>
                                            <form action="" method="POST" class="d-inline">
                                                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 shadow-sm ms-2">Reject</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block opacity-25 mb-3"></i>
                                        No pending booking requests.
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

<?php require_once 'includes/footer.php'; ?>
