<?php
require_once 'includes/config.php';

// Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Notification handling if any
$msg = '';
if (isset($_GET['success'])) {
    $msg = "<div class='alert alert-success mt-3'>Payment successful! You can now download your invoice.</div>";
}
if (isset($_GET['error'])) {
    $msg = "<div class='alert alert-danger mt-3'>".htmlspecialchars($_GET['error'])."</div>";
}

// Fetch User Bookings
$stmt = $conn->prepare("SELECT b.*, p.title as prop_title, p.location, u.full_name as owner_name, u.phone as owner_phone 
                        FROM bookings b 
                        JOIN properties p ON b.property_id = p.id 
                        JOIN users u ON b.owner_id = u.id 
                        WHERE b.user_id = ? ORDER BY b.booking_date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result();

require_once 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 mb-5 fade-in-up">
        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center shadow-sm" style="width: 60px; height: 60px;">
            <i class="bi bi-calendar-check fs-2"></i>
        </div>
        <div>
            <h2 class="fw-bold mb-0 text-dark">My Bookings</h2>
            <p class="text-muted fs-5 mb-0">Track all your property requests and finalized stays.</p>
        </div>
    </div>
    
    <?= $msg ?? '' ?>

    <div class="row g-4">
        <?php if ($bookings->num_rows > 0): ?>
            <?php while($row = $bookings->fetch_assoc()): ?>
                <div class="col-lg-6 fade-in-up">
                    <div class="glass-panel p-4 position-relative overflow-hidden h-100">
                        <!-- Status Ribbon -->
                        <?php
                            $ribbon_color = $row['status'] == 'approved' ? 'success' : ($row['status'] == 'rejected' ? 'danger' : 'warning');
                            $status_text = ucfirst($row['status']);
                        ?>
                        <div class="position-absolute text-center bg-<?= $ribbon_color ?> text-white fw-bold shadow-sm" style="top: 25px; right: -35px; width: 150px; transform: rotate(45deg); z-index: 10; font-size: 0.85rem; padding: 5px;">
                            <?= $status_text ?>
                        </div>

                        <div class="d-flex align-items-start gap-4 h-100 flex-column">
                            <div class="w-100">
                                <h4 class="fw-bold mb-2 text-dark pt-2 w-75"><?= htmlspecialchars($row['prop_title']) ?></h4>
                                <p class="text-muted mb-4"><i class="bi bi-geo-alt-fill text-danger me-2"></i><?= htmlspecialchars($row['location']) ?></p>
                                
                                <div class="bg-light p-3 rounded-4 mb-4">
                                    <div class="row text-center mb-0 g-2">
                                        <div class="col-4 border-end">
                                            <p class="small text-muted mb-1">Total Rent</p>
                                            <h6 class="fw-bold mb-0 text-primary"><?= get_setting('currency_symbol', '₹') ?><?= number_format($row['amount']) ?></h6>
                                        </div>
                                        <div class="col-4 border-end">
                                            <p class="small text-muted mb-1">Date</p>
                                            <h6 class="fw-bold mb-0"><?= date('M d', strtotime($row['booking_date'])) ?></h6>
                                        </div>
                                        <div class="col-4">
                                            <p class="small text-muted mb-1">Payment</p>
                                            <?php if($row['payment_status'] === 'paid'): ?>
                                                <h6 class="fw-bold mb-0 text-success"><i class="bi bi-check-circle-fill"></i> Paid</h6>
                                            <?php else: ?>
                                                <h6 class="fw-bold mb-0 text-warning"><i class="bi bi-clock-fill"></i> Unpaid</h6>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-auto w-100 d-flex justify-content-between align-items-center pt-3 border-top border-light">
                                <div>
                                    <span class="small text-muted d-block">Owner: <?= htmlspecialchars($row['owner_name']) ?></span>
                                    <?php if($row['status'] === 'approved'): ?>
                                        <span class="small text-dark fw-semibold"><i class="bi bi-telephone-fill text-primary"></i> <?= htmlspecialchars($row['owner_phone']) ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="d-flex gap-2">
                                    <?php if ($row['status'] === 'approved'): ?>
                                        <?php if ($row['payment_status'] === 'pending'): ?>
                                            <!-- Real Payment Button -->
                                            <a href="checkout.php?booking_id=<?= $row['id'] ?>" class="btn btn-primary-custom rounded-pill shadow-sm py-2 px-4 shadow-none">Pay Now</a>
                                        <?php else: ?>
                                            <!-- Download Invoice -->
                                            <a href="generate_invoice.php?id=<?= $row['id'] ?>" target="_blank" class="btn btn-outline-primary rounded-pill py-2 px-4">
                                                <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Invoice
                                            </a>
                                        <?php endif; ?>
                                    <?php elseif ($row['status'] === 'pending'): ?>
                                        <span class="btn btn-light rounded-pill py-2 px-4 text-muted border" style="cursor:not-allowed;">Awaiting Approval</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 py-5 text-center">
                <i class="bi bi-journal-x text-muted opacity-25" style="font-size: 5rem;"></i>
                <h3 class="text-muted mt-3">No Bookings Yet</h3>
                <p class="text-muted">You haven't requested any property bookings. Start exploring flats.</p>
                <a href="properties.php" class="btn btn-primary-custom rounded-pill mt-3 px-4">Explore Flats</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
