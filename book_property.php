<?php
require_once 'includes/config.php';

// Check Auth
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $property_id = sanitize($_POST['property_id']);
    $owner_id = sanitize($_POST['owner_id']);
    $amount = sanitize($_POST['amount']);

    // Ensure it's not already booked by this user to prevent double booking in pending state
    $check = $conn->prepare("SELECT id FROM bookings WHERE user_id = ? AND property_id = ? AND status = 'pending'");
    $check->bind_param("ii", $user_id, $property_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        $message = "You already have a pending booking request for this property.";
        $status_icon = "bi-exclamation-circle text-warning";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, property_id, owner_id, amount, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("iiid", $user_id, $property_id, $owner_id, $amount);
        
        if ($stmt->execute()) {
            $message = "Your booking request has been sent successfully! Waiting for owner's approval.";
            $status_icon = "bi-check-circle-fill text-success";
        } else {
            $message = "There was an error processing your request. Please try again.";
            $status_icon = "bi-x-circle text-danger";
        }
    }
} else {
    header("Location: properties.php");
    exit();
}
?>

<?php require_once 'includes/header.php'; ?>

<div class="container py-5 mt-5 text-center fade-in-up">
    <div class="glass-panel p-5 mx-auto mt-5 shadow-lg" style="max-width: 600px;">
        <i class="bi <?= $status_icon ?> mb-3 d-block" style="font-size: 5rem;"></i>
        <h2 class="fw-bold mb-3">Booking Request Status</h2>
        <p class="text-muted fs-5 mb-4"><?= $message ?></p>
        
        <div class="d-flex justify-content-center gap-3">
            <a href="my_bookings.php" class="btn btn-primary-custom px-4 py-2 rounded-pill shadow-sm">View My Bookings</a>
            <a href="properties.php" class="btn btn-outline-secondary px-4 py-2 rounded-pill">Explore More</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
