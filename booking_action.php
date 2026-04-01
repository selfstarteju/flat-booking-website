<?php
require_once 'includes/config.php';

// Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $owner_id = $_SESSION['user_id'];
    $booking_id = sanitize($_POST['booking_id']);
    $action = sanitize($_POST['action']);

    if ($action === 'approve') {
        $status = 'approved';
    } elseif ($action === 'reject') {
        $status = 'rejected';
    } else {
        header("Location: owner_dashboard.php");
        exit();
    }

    // Verify ownership and update
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("sii", $status, $booking_id, $owner_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Booking request " . $status . " successfully.";
    } else {
        $_SESSION['error_msg'] = "Failed to update booking status.";
    }
}

header("Location: owner_dashboard.php");
exit();
?>
