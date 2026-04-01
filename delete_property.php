<?php
require_once 'includes/config.php';

// Auth Check Owner
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $prop_id = sanitize($_GET['id']);
    $owner_id = $_SESSION['user_id'];

    // Verify ownership
    $stmt = $conn->prepare("SELECT id FROM properties WHERE id = ? AND owner_id = ?");
    $stmt->bind_param("ii", $prop_id, $owner_id);
    $stmt->execute();
    
    if ($stmt->get_result()->num_rows > 0) {
        // Delete Images from Disk
        $imgs = $conn->query("SELECT image_path FROM property_images WHERE property_id = $prop_id");
        while ($img = $imgs->fetch_assoc()) {
            if (file_exists($img['image_path'])) {
                unlink($img['image_path']);
            }
        }

        // Delete records (cascading normally handled by DB if configured, but let's be explicit if not)
        $conn->query("DELETE FROM property_images WHERE property_id = $prop_id");
        $conn->query("DELETE FROM bookings WHERE property_id = $prop_id");
        $conn->query("DELETE FROM wishlist WHERE property_id = $prop_id");
        $conn->query("DELETE FROM properties WHERE id = $prop_id");
        
        $_SESSION['success_msg'] = "Property deleted successfully.";
    }
}

header("Location: my_properties.php");
exit();
?>
