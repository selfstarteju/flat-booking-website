<?php
require_once 'includes/config.php';

// Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = sanitize($_POST['booking_id']);
    $user_id = $_SESSION['user_id'];
    $method = sanitize($_POST['payment_method']);
    
    // In a real app, we would verify with a payment gateway here.
    // We simulate a processing delay.
    sleep(2); 

    // Generate a Dummy Transaction ID
    $transaction_id = "TXN" . strtoupper(bin2hex(random_bytes(6)));

    // Update Booking Status
    $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'paid' WHERE id = ? AND user_id = ? AND status = 'approved'");
    $stmt->bind_param("ii", $booking_id, $user_id);
    
    if ($stmt->execute()) {
        // Redirect to success page with transaction info
        header("Location: payment_success.php?id=$booking_id&txn=$transaction_id");
        exit();
    } else {
        header("Location: my_bookings.php?error=Payment failed. Please try again.");
        exit();
    }
} else {
    header("Location: my_bookings.php");
    exit();
}
