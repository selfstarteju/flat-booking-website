<?php
require_once 'includes/config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: properties.php");
    exit();
}

$property_id = sanitize($_GET['id']);

// Fetch Property Details
$stmt = $conn->prepare("SELECT p.*, u.full_name as owner_name, u.phone as owner_phone, u.email as owner_email FROM properties p JOIN users u ON p.owner_id = u.id WHERE p.id = ?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Property not found.";
    exit();
}

$property = $result->fetch_assoc();

// Fetch Images
$img_stmt = $conn->prepare("SELECT image_path FROM property_images WHERE property_id = ?");
$img_stmt->bind_param("i", $property_id);
$img_stmt->execute();
$img_result = $img_stmt->get_result();
$images = [];
while ($row = $img_result->fetch_assoc()) {
    $images[] = $row['image_path'];
}
if (empty($images)) {
    $images[] = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; // fallback
}

$amenities = explode(',', $property['amenities']);

require_once 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-2"><i class="bi bi-star-fill text-warning me-1"></i> Featured</span>
                    <h1 class="fw-bold fs-2"><?= htmlspecialchars($property['title']) ?></h1>
                    <p class="text-muted fs-5 mb-0"><i class="bi bi-geo-alt-fill text-danger me-2"></i><?= htmlspecialchars($property['location']) ?></p>
                </div>
                <div class="text-end">
                    <h2 class="fw-bold text-primary mb-0"><?= get_setting('currency_symbol', '₹') ?><?= number_format($property['price']) ?></h2>
                    <span class="text-muted">per month</span>
                </div>
            </div>

            <!-- Image Gallery Banner -->
            <div class="glass-panel overflow-hidden mb-5">
                <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach($images as $index => $img): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="<?= htmlspecialchars($img) ?>" class="d-block w-100" style="height: 450px; object-fit: cover;" alt="Property Image">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($images) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                        <span class="btn btn-light rounded-circle shadow" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-chevron-left text-dark fs-5 border-0"></i>
                        </span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                        <span class="btn btn-light rounded-circle shadow" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-chevron-right text-dark fs-5 border-0"></i>
                        </span>
                    </button>
                    <?php endif; ?>
                </div>
                
                <!-- Thumbnails below -->
                <div class="d-flex gap-2 p-3 bg-white border-top overflow-auto">
                    <?php foreach($images as $index => $img): ?>
                        <img src="<?= htmlspecialchars($img) ?>" class="rounded-3 border border-2 <?= $index === 0 ? 'border-primary' : 'border-transparent' ?>" style="width: 80px; height: 60px; object-fit: cover; cursor: pointer;" alt="Thumb" data-bs-target="#propertyCarousel" data-bs-slide-to="<?= $index ?>">
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Description -->
            <div class="glass-panel p-4 p-md-5 mb-5">
                <h4 class="fw-bold mb-4">About this property</h4>
                <p class="text-muted lh-lg"><?= nl2br(htmlspecialchars($property['description'])) ?></p>
                
                <hr class="my-5 opacity-10">

                <h4 class="fw-bold mb-4">Amenities</h4>
                <div class="row g-4">
                    <?php foreach($amenities as $amenity): 
                        $trim_am = trim($amenity);
                        if(empty($trim_am)) continue;
                    ?>
                    <div class="col-sm-6 col-md-4">
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-4">
                            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 40px; height: 40px;">
                                <i class="bi bi-check2 text-primary fs-5"></i>
                            </div>
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($trim_am) ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <hr class="my-5 opacity-10">

                <h4 class="fw-bold mb-4">Location Map</h4>
                <!-- Google Maps Embed dynamically. Fallback to basic map if lat/long is null -->
                <?php if($property['latitude'] && $property['longitude']): ?>
                    <div class="rounded-4 overflow-hidden shadow-sm" style="height: 350px;">
                        <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=<?= $property['latitude'] ?>,<?= $property['longitude'] ?>&hl=en&z=14&amp;output=embed"></iframe>
                    </div>
                <?php else: ?>
                    <div class="rounded-4 overflow-hidden shadow-sm bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                        <div class="text-center text-muted">
                            <i class="bi bi-map fs-1"></i>
                            <p class="mt-2">Map coordinates not available</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar / Booking Panel -->
        <div class="col-lg-4">
            <div class="position-sticky" style="top: 100px;">
                <!-- Booking Card -->
                <div class="glass-panel p-4 mb-4" style="border-top: 5px solid var(--primary-color);">
                    <h4 class="fw-bold mb-3">Book this Flat</h4>
                    <p class="text-muted small mb-4">Request a booking and the owner will get back to you shortly.</p>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Monthly Rent</span>
                        <span class="fw-semibold"><?= get_setting('currency_symbol', '₹') ?><?= number_format($property['price']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Security Deposit</span>
                        <span class="fw-semibold"><?= get_setting('currency_symbol', '₹') ?><?= number_format($property['price'] * 2) ?></span>
                    </div>
                    <hr class="opacity-10">
                    <div class="d-flex justify-content-between mb-4 fs-5">
                        <span class="fw-bold text-dark">Total Amount</span>
                        <span class="fw-bold text-primary"><?= get_setting('currency_symbol', '₹') ?><?= number_format($property['price'] * 3) ?></span>
                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($_SESSION['role'] === 'user'): ?>
                            <form action="book_property.php" method="POST">
                                <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
                                <input type="hidden" name="owner_id" value="<?= $property['owner_id'] ?>">
                                <input type="hidden" name="amount" value="<?= mb_strlen((string)$property['price'] * 3) ? ($property['price'] * 3) : 0 ?>"> <!-- Just putting sum amount for simplicity -->
                                <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill fs-6">Request Booking</button>
                            </form>
                            
                            <form action="wishlist_action.php" method="POST" class="mt-3">
                                <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
                                <button type="submit" class="btn btn-outline-secondary w-100 py-3 rounded-pill fs-6"><i class="bi bi-heart me-2"></i> Save to Wishlist</button>
                            </form>
                        <?php else: ?>
                            <button disabled class="btn btn-secondary w-100 py-3 rounded-pill fs-6"><i class="bi bi-info-circle me-2"></i> Owners cannot book</button>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning border-0 rounded-4 text-center">
                            <i class="bi bi-lock-fill d-block fs-3 mb-2"></i>
                            Please <a href="login.php" class="fw-bold text-warning-emphasis">Login</a> to book this property.
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Owner Info Card -->
                <div class="glass-panel p-4">
                    <h5 class="fw-bold mb-4">Listed By</h5>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <b class="fs-4"><?= strtoupper(substr($property['owner_name'], 0, 1)) ?></b>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1"><?= htmlspecialchars($property['owner_name']) ?></h6>
                            <span class="badge bg-light text-muted border">Property Owner</span>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-telephone-fill text-muted"></i>
                            </div>
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <span class="fw-semibold"><?= htmlspecialchars($property['owner_phone']) ?></span>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Login to view</span>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi bi-envelope-fill text-muted"></i>
                            </div>
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <span class="fw-semibold text-truncate"><?= htmlspecialchars($property['owner_email']) ?></span>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Login to view</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
