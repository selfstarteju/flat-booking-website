<?php
require_once 'includes/config.php';

// Authentication Check limit to users
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['property_id'])) {
    $prop_id = sanitize($_POST['property_id']);
    
    // Check if it's already in the wishlist
    $stmt = $conn->prepare("SELECT id FROM wishlist WHERE user_id = ? AND property_id = ?");
    $stmt->bind_param("ii", $user_id, $prop_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        // It's already there, so maybe delete it (toggle behavior) or just silently ignore.
        // Let's do a toggle behavior.
        $stmt_del = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND property_id = ?");
        $stmt_del->bind_param("ii", $user_id, $prop_id);
        $stmt_del->execute();
        $_SESSION['success_msg'] = "Property removed from wishlist.";
    } else {
        // Insert
        $stmt_ins = $conn->prepare("INSERT INTO wishlist (user_id, property_id) VALUES (?, ?)");
        $stmt_ins->bind_param("ii", $user_id, $prop_id);
        if ($stmt_ins->execute()) {
            $_SESSION['success_msg'] = "Property saved to wishlist!";
        }
    }
}

// Redirect back to referring page or wishlist page
if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: wishlist.php");
}
exit();
?>
