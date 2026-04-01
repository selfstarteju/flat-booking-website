<?php
require_once 'includes/config.php';

// Auth Check Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get Wishlist items
$wishlist = $conn->query("
    SELECT p.*, w.id as wishlist_id, 
    (SELECT image_path FROM property_images WHERE property_id = p.id LIMIT 1) as main_image 
    FROM wishlist w 
    JOIN properties p ON w.property_id = p.id 
    WHERE w.user_id = $user_id
    ORDER BY w.created_at DESC
");

require_once 'includes/header.php';
?>

<!-- Header Banner -->
<section class="bg-primary text-white py-5 mt-5" style="background: linear-gradient(135deg, var(--secondary-color) 0%, #f472b6 100%);">
    <div class="container py-4 text-center">
        <h1 class="fw-bold fs-1 mb-2"><i class="bi bi-heart-fill text-white shadow-sm me-2"></i> My Wishlist</h1>
        <p class="fs-5 opacity-75 mb-0">Properties you've saved for later</p>
    </div>
</section>

<div class="container py-5">
    <?php if (isset($_SESSION['success_msg'])): ?>
        <div class="alert alert-success d-flex align-items-center mb-4"><i class="bi bi-check-circle-fill me-2 bg-transparent text-success shadow-none"></i> <?= $_SESSION['success_msg'] ?></div>
        <?php unset($_SESSION['success_msg']); ?>
    <?php endif; ?>

    <div class="row g-4">
        <?php if($wishlist->num_rows > 0): ?>
            <?php while($row = $wishlist->fetch_assoc()): 
                $img = $row['main_image'] ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                $amenities = explode(',', $row['amenities']);
            ?>
                <div class="col-lg-4 col-md-6 fade-in-up">
                    <div class="property-card h-100 position-relative shadow-sm border">
                        <div class="property-img-wrap" style="height: 220px;">
                            <img src="<?= htmlspecialchars($img) ?>" alt="Property Image">
                            
                            <!-- Toggle Wishlist -->
                            <form action="wishlist_action.php" method="POST" class="position-absolute" style="top: 15px; right: 15px; z-index: 10;">
                                <input type="hidden" name="property_id" value="<?= $row['id'] ?>">
                                <button class="btn btn-light rounded-circle shadow-sm" style="width:40px;height:40px; color:var(--secondary-color);" title="Remove from wishlist">
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                            </form>
                        </div>
                        <div class="p-4 d-flex flex-column h-100">
                            <h4 class="fw-bold text-dark mb-1 text-truncate"><?= htmlspecialchars($row['title']) ?></h4>
                            <p class="prop-location mb-3"><i class="bi bi-geo-alt text-danger"></i> <?= htmlspecialchars($row['location']) ?></p>
                            
                            <div class="d-flex flex-wrap gap-2 mb-4">
                                <span class="amenity-pill"><i class="bi bi-door-open text-primary"></i> <?= htmlspecialchars($row['bhk_type']) ?></span>
                                <?php 
                                $count = 0;
                                foreach($amenities as $am): 
                                    if($count >= 2) break;
                                ?>
                                    <span class="amenity-pill"><i class="bi bi-check2-circle text-success"></i> <?= htmlspecialchars(trim($am)) ?></span>
                                <?php $count++; endforeach; ?>
                            </div>
                            
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div class="prop-price">₹<?= number_format($row['price']) ?><span>/mo</span></div>
                                <a href="property_details.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 fade-in-up">
                <i class="bi bi-heart text-muted opacity-25" style="font-size: 5rem;"></i>
                <h3 class="text-muted mt-3">Wishlist is Empty</h3>
                <p class="text-muted">You haven't saved any properties to your wishlist yet.</p>
                <a href="properties.php" class="btn btn-primary-custom rounded-pill mt-3 px-4 shadow-sm">Explore Properties</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
