<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

// Build Query Based on Filters
$where_clauses = ["p.status = 'approved'"];
$params = [];
$types = "";

if (isset($_GET['location']) && !empty($_GET['location'])) {
    $where_clauses[] = "p.location LIKE ?";
    $params[] = "%" . sanitize($_GET['location']) . "%";
    $types .= "s";
}

if (isset($_GET['type']) && !empty($_GET['type'])) {
    $where_clauses[] = "p.bhk_type = ?";
    $params[] = sanitize($_GET['type']);
    $types .= "s";
}

if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
    $where_clauses[] = "p.price >= ?";
    $params[] = sanitize($_GET['min_price']);
    $types .= "i";
}

if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $where_clauses[] = "p.price <= ?";
    $params[] = sanitize($_GET['max_price']);
    $types .= "i";
} elseif (isset($_GET['price_range']) && !empty($_GET['price_range'])) {
    $where_clauses[] = "p.price <= ?";
    $params[] = sanitize($_GET['price_range']);
    $types .= "i";
}

$where_sql = implode(' AND ', $where_clauses);
$sql = "SELECT p.*, (SELECT image_path FROM property_images WHERE property_id = p.id LIMIT 1) as main_image FROM properties p WHERE $where_sql ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- Header Banner -->
<section class="bg-primary text-white py-5 mt-5" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);">
    <div class="container py-4 text-center">
        <h1 class="fw-bold fs-1 mb-2">Explore Properties</h1>
        <p class="fs-5 opacity-75 mb-0">Find your next perfect home from our verified listings</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 d-flex align-items-stretch">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="filter-sidebar position-sticky" style="top: 100px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-funnel-fill text-primary me-2"></i> Filters</h5>
                    <a href="properties.php" class="text-muted small text-decoration-none">Clear All</a>
                </div>

                <form action="" method="GET">
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-semibold">Location</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-geo-alt text-muted"></i></span>
                            <input type="text" name="location" class="form-control bg-light border-0 py-2 shadow-none" placeholder="e.g. Pune" value="<?= isset($_GET['location']) ? htmlspecialchars($_GET['location']) : '' ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-semibold">Property Type</label>
                        <select name="type" class="form-select bg-light border-0 py-2 shadow-none">
                            <option value="">Any Type</option>
                            <option value="1BHK" <?= (isset($_GET['type']) && $_GET['type'] == '1BHK') ? 'selected' : '' ?>>1 BHK</option>
                            <option value="2BHK" <?= (isset($_GET['type']) && $_GET['type'] == '2BHK') ? 'selected' : '' ?>>2 BHK</option>
                            <option value="3BHK" <?= (isset($_GET['type']) && $_GET['type'] == '3BHK') ? 'selected' : '' ?>>3 BHK</option>
                            <option value="Studio" <?= (isset($_GET['type']) && $_GET['type'] == 'Studio') ? 'selected' : '' ?>>Studio</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small fw-semibold">Price Range</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <input type="number" name="min_price" class="form-control bg-light border-0 py-2 shadow-none text-center" placeholder="Min <?= get_setting('currency_symbol', '₹') ?>" value="<?= isset($_GET['min_price']) ? htmlspecialchars($_GET['min_price']) : '' ?>">
                            </div>
                            <div class="col-6">
                                <input type="number" name="max_price" class="form-control bg-light border-0 py-2 shadow-none text-center" placeholder="Max <?= get_setting('currency_symbol', '₹') ?>" value="<?= isset($_GET['max_price']) ? htmlspecialchars($_GET['max_price']) : '' ?>">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-3 fw-bold">Apply Filters</button>
                </form>
            </div>
        </div>

        <!-- Property Grid -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <span class="text-muted"><strong class="text-dark"><?= $result->num_rows ?></strong> Properties Found</span>
            </div>

            <div class="row g-4">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): 
                        $img = $row['main_image'] ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                        $amenities = explode(',', $row['amenities']);
                    ?>
                        <div class="col-md-6 fade-in-up">
                            <a href="property_details.php?id=<?= $row['id'] ?>" class="text-decoration-none">
                                <div class="property-card h-100 position-relative">
                                    <div class="property-img-wrap" style="height: 220px;">
                                        <img src="<?= htmlspecialchars($img) ?>" alt="Property Image">
                                        <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): ?>
                                            <button class="btn btn-light position-absolute rounded-circle shadow-sm" style="top: 15px; right: 15px; width:40px;height:40px; z-index: 10;">
                                                <i class="bi bi-heart text-muted"></i>
                                            </button>
                                        <?php endif; ?>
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
                                            <?php if(count($amenities) > 2): ?>
                                                <span class="amenity-pill">+<?= count($amenities) - 2 ?></span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                            <div class="prop-price"><?= get_setting('currency_symbol', '₹') ?><?= number_format($row['price']) ?><span>/mo</span></div>
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3">View Details</button>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 py-5 text-center">
                        <i class="bi bi-search text-muted opacity-25" style="font-size: 5rem;"></i>
                        <h3 class="text-muted mt-3">No Properties Found</h3>
                        <p class="text-muted">We couldn't find any properties matching your filters. Try adjusting them.</p>
                        <a href="properties.php" class="btn btn-outline-primary rounded-pill px-4 mt-2">Clear Filters</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
