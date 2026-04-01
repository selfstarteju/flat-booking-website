<?php
require_once 'includes/config.php';

// Auth Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Track Counts for user dashboard
$counts_query = "SELECT 
    (SELECT COUNT(*) FROM wishlist WHERE user_id = ?) as total_wishlist,
    (SELECT COUNT(*) FROM bookings WHERE user_id = ?) as total_bookings,
    (SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'approved') as approved_bookings,
    (SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'pending') as pending_requests";
$stmt = $conn->prepare($counts_query);
$stmt->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
$stmt->execute();
$counts = $stmt->get_result()->fetch_assoc();

?>

<?php require_once 'includes/header.php'; ?>

<style>
    .dashboard-card {
        border-radius: 20px;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        border: none;
    }
    .card-icon-bg {
        position: absolute;
        right: -10%;
        top: 50%;
        transform: translateY(-50%);
        font-size: 8rem;
        opacity: 0.15;
    }
    .db-bg-1 { background: linear-gradient(135deg, var(--primary-color), var(--primary-light)); }
    .db-bg-2 { background: linear-gradient(135deg, var(--secondary-color), #f472b6); }
    .db-bg-3 { background: linear-gradient(135deg, var(--accent-color), #fbbf24); }

    .quick-action-card {
        background: white;
        border-radius: 1.5rem;
        padding: 2rem;
        text-align: center;
        text-decoration: none;
        color: var(--text-dark);
        transition: var(--transition);
        border: 2px solid transparent;
        display: block;
    }
    .quick-action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border-color: var(--primary-light);
        color: var(--primary-color);
    }
    .quick-action-icon {
        width: 80px;
        height: 80px;
        background: rgba(79, 70, 229, 0.1);
        color: var(--primary-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
    }
</style>

<div class="container py-5 mt-5">
    <div class="row mb-5 align-items-center fade-in-up">
        <div class="col-md-8">
            <h1 class="fw-bold fs-2 mb-1">Hello, <?= htmlspecialchars($user_name) ?>! 👋</h1>
            <p class="text-muted fs-5 mb-0">Welcome to your tenant dashboard.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="properties.php" class="btn btn-primary-custom rounded-pill px-4 shadow-sm"><i class="bi bi-search me-2"></i> Browse Properties</a>
        </div>
    </div>

    <!-- Stats Dashboard -->
    <div class="row g-4 mb-5 fade-in-up delay-1">
        <div class="col-lg-4 col-md-6">
            <div class="dashboard-card db-bg-1 shadow-lg">
                <i class="bi bi-calendar-check card-icon-bg"></i>
                <div class="position-relative z-index-2">
                    <p class="fs-5 fw-medium mb-1 opacity-75">My Bookings</p>
                    <h2 class="fw-bold display-5 mb-0"><?= $counts['total_bookings'] ?></h2>
                    <p class="small opacity-75 mt-2 mb-0"><?= $counts['approved_bookings'] ?> Approved • <?= $counts['pending_requests'] ?> Pending</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="dashboard-card db-bg-2 shadow-lg">
                <i class="bi bi-heart card-icon-bg"></i>
                <div class="position-relative z-index-2">
                    <p class="fs-5 fw-medium mb-1 opacity-75">Saved to Wishlist</p>
                    <h2 class="fw-bold display-5 mb-0"><?= $counts['total_wishlist'] ?></h2>
                    <p class="small opacity-75 mt-2 mb-0"><a href="wishlist.php" class="text-white text-decoration-none">View wishlist <i class="bi bi-arrow-right"></i></a></p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="dashboard-card db-bg-3 shadow-lg">
                <i class="bi bi-clock-history card-icon-bg"></i>
                <div class="position-relative z-index-2">
                    <p class="fs-5 fw-medium mb-1 opacity-75">Awaiting Approval</p>
                    <h2 class="fw-bold display-5 mb-0"><?= $counts['pending_requests'] ?></h2>
                    <p class="small opacity-75 mt-2 mb-0">Owners will review your requests</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <h4 class="fw-bold mb-4 fade-in-up delay-2">Quick Actions</h4>
    <div class="row g-4 fade-in-up delay-2">
        <div class="col-md-4">
            <a href="properties.php" class="quick-action-card shadow-sm">
                <div class="quick-action-icon">
                    <i class="bi bi-search"></i>
                </div>
                <h5 class="fw-bold mb-2">Find a Flat</h5>
                <p class="text-muted small mb-0">Browse through thousands of verified properties in your city.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="my_bookings.php" class="quick-action-card shadow-sm">
                <div class="quick-action-icon" style="background: rgba(236, 72, 153, 0.1); color: var(--secondary-color);">
                    <i class="bi bi-journal-check"></i>
                </div>
                <h5 class="fw-bold mb-2">Manage Bookings</h5>
                <p class="text-muted small mb-0">Track your booking requests, make payments, and download invoices.</p>
            </a>
        </div>
        <div class="col-md-4">
            <a href="wishlist.php" class="quick-action-card shadow-sm">
                <div class="quick-action-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--accent-color);">
                    <i class="bi bi-heart"></i>
                </div>
                <h5 class="fw-bold mb-2">My Wishlist</h5>
                <p class="text-muted small mb-0">View all the properties you have saved for later.</p>
            </a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
