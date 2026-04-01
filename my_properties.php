<?php
require_once 'includes/config.php';

// Authentication Check limit to owner
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'owner') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get User's properties
$stmt = $conn->prepare("
    SELECT p.*, 
    (SELECT image_path FROM property_images WHERE property_id = p.id LIMIT 1) as main_image,
    (SELECT COUNT(*) FROM bookings WHERE property_id = p.id AND status = 'pending') as pending_count
    FROM properties p 
    WHERE p.owner_id = ?
    ORDER BY p.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$props = $stmt->get_result();

require_once 'includes/header.php';
?>

<div class="container py-5 mt-5 fade-in-up">
    <div class="d-flex align-items-center justify-content-between mb-5">
        <div class="d-flex align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex justify-content-center align-items-center shadow-sm" style="width: 60px; height: 60px;">
                <i class="bi bi-houses-fill fs-2"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0 text-dark">My Properties</h2>
                <p class="text-muted fs-5 mb-0">Manage your flat listings</p>
            </div>
        </div>
        <a href="add_property.php" class="btn btn-primary-custom rounded-pill shadow-sm px-4"><i class="bi bi-plus-circle me-1"></i> Add Property</a>
    </div>
    
    <div class="row g-4">
        <?php if($props->num_rows > 0): ?>
            <?php while($row = $props->fetch_assoc()): 
                $img = $row['main_image'] ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
            ?>
                <div class="col-lg-12">
                    <div class="glass-panel d-flex flex-column flex-md-row overflow-hidden shadow-sm h-100">
                        <div style="width: 100%; max-width: 320px; height: 220px;" class="position-relative">
                            <img src="<?= htmlspecialchars($img) ?>" class="w-100 h-100 object-fit-cover" alt="Image">
                            <?php 
                            if ($row['status'] == 'approved') {
                                echo '<span class="badge bg-success position-absolute" style="top:10px; left:10px;"><i class="bi bi-patch-check"></i> Live</span>';
                            } elseif ($row['status'] == 'pending') {
                                echo '<span class="badge bg-warning text-dark position-absolute" style="top:10px; left:10px;"><i class="bi bi-clock-history"></i> Pending Review</span>';
                            } else {
                                echo '<span class="badge bg-danger position-absolute" style="top:10px; left:10px;"><i class="bi bi-x-circle"></i> Rejected</span>';
                            }
                            ?>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h4 class="fw-bold text-dark text-truncate mb-0" style="max-width: 80%"><?= htmlspecialchars($row['title']) ?></h4>
                                    <h4 class="fw-bold text-primary mb-0">₹<?= number_format($row['price']) ?><span class="fs-6 text-muted fw-normal">/mo</span></h4>
                                </div>
                                <p class="text-muted mb-3"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($row['location']) ?></p>
                                
                                <div class="d-flex gap-3 mb-3">
                                    <span class="badge bg-light text-dark border py-2 px-3"><i class="bi bi-door-open text-primary"></i> <?= htmlspecialchars($row['bhk_type']) ?></span>
                                    <?php if($row['pending_count'] > 0): ?>
                                        <a href="owner_dashboard.php" class="badge bg-warning text-dark border border-warning py-2 px-3 text-decoration-none">
                                            <i class="bi bi-bell-fill text-danger"></i> <?= $row['pending_count'] ?> New Requests!
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-end mt-3 border-top pt-3 border-light">
                                <span class="small text-muted">Added: <?= date('M d, Y', strtotime($row['created_at'])) ?></span>
                                
                                <div class="d-flex gap-2">
                                    <a href="property_details.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-secondary px-3 rounded-pill"><i class="bi bi-eye"></i> View</a>
                                    <a href="edit_property.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary px-3 rounded-pill"><i class="bi bi-pencil"></i> Edit</a>
                                    <a href="delete_property.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger px-3 rounded-pill" onclick="return confirm('Are you sure you want to delete this listing permanently?')"><i class="bi bi-trash"></i> Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-houses text-muted opacity-25" style="font-size: 5rem;"></i>
                <h3 class="text-muted mt-3">No Properties Listed</h3>
                <p class="text-muted">You haven't added any flats to the platform yet.</p>
                <a href="add_property.php" class="btn btn-primary-custom rounded-pill mt-3 px-4 shadow-sm"><i class="bi bi-plus-circle me-1"></i> List Your First Flat</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
