<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content text-center">
        <h1 class="hero-title fade-in-up">Find Your Perfect<br><span class="text-primary">Flat & Community</span></h1>
        <p class="hero-subtitle fade-in-up delay-1">Discover verified properties, amazing neighborhoods, and hassle-free booking tailored just for you.</p>
        
        <!-- Glass Search Box -->
        <div class="row justify-content-center mt-5 fade-in-up delay-2">
            <div class="col-lg-10">
                <form action="properties.php" method="GET" class="search-glass-box p-3 d-flex flex-column flex-md-row gap-3">
                    <div class="flex-grow-1 position-relative">
                        <i class="bi bi-geo-alt position-absolute text-white fs-5" style="top:50%; transform:translateY(-50%); left:15px;"></i>
                        <input type="text" name="location" class="form-control ps-5" placeholder="Where do you want to live? e.g. Cyber City" required>
                    </div>
                    
                    <div class="divider d-none d-md-block"></div>
                    
                    <div class="flex-grow-1 position-relative">
                        <i class="bi bi-house position-absolute text-white fs-5" style="top:50%; transform:translateY(-50%); left:15px;"></i>
                        <select name="type" class="form-select ps-5 shadow-none border-0 text-white" style="background:transparent; appearance:none;">
                            <option value="">Property Type</option>
                            <option value="1BHK">1 BHK</option>
                            <option value="2BHK">2 BHK</option>
                            <option value="3BHK">3 BHK</option>
                            <option value="Studio">Studio Apartment</option>
                        </select>
                    </div>

                    <div class="divider d-none d-md-block"></div>

                    <div class="flex-grow-1 position-relative">
                        <i class="bi bi-currency-rupee position-absolute text-white fs-5" style="top:50%; transform:translateY(-50%); left:15px;"></i>
                        <select name="price_range" class="form-select ps-5 shadow-none border-0 text-white" style="background:transparent; appearance:none;">
                            <option value="">Max Price</option>
                            <option value="10000">₹10,000</option>
                            <option value="20000">₹20,000</option>
                            <option value="30000">₹30,000</option>
                            <option value="50000">₹50,000+</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary-custom px-5 py-3 rounded-pill fs-5 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-search"></i> Search
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="row justify-content-center mt-5 pt-4 fade-in-up delay-3">
            <div class="col-md-8 col-12 d-flex justify-content-center gap-4 flex-wrap">
                <div class="text-white text-center px-4 py-2 rounded-4" style="background: rgba(0,0,0,0.3); backdrop-filter: blur(10px);">
                    <h2 class="fw-bold mb-0 text-primary">5,000+</h2>
                    <p class="mb-0 small text-light">Active Listings</p>
                </div>
                <div class="text-white text-center px-4 py-2 rounded-4" style="background: rgba(0,0,0,0.3); backdrop-filter: blur(10px);">
                    <h2 class="fw-bold mb-0 text-warning">2,000+</h2>
                    <p class="mb-0 small text-light">Happy Tenants</p>
                </div>
                <div class="text-white text-center px-4 py-2 rounded-4" style="background: rgba(0,0,0,0.3); backdrop-filter: blur(10px);">
                    <h2 class="fw-bold mb-0 text-success">50+</h2>
                    <p class="mb-0 small text-light">Cities Covered</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Properties Section -->
<section class="py-5" style="background-color: var(--bg-light);">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <span class="text-primary fw-bold text-uppercase tracking-wide fs-6">Featured</span>
                <h2 class="fw-bold fs-1 mt-2 text-dark">Explore Top Properties</h2>
                <p class="text-muted fs-5 mb-0 mt-2">Handpicked flats for you to start viewing today.</p>
            </div>
            <a href="properties.php" class="btn btn-outline-primary rounded-pill px-4 py-2 d-none d-md-inline-block fw-semibold">View All Properties <i class="bi bi-arrow-right ms-2"></i></a>
        </div>

        <div class="row g-4">
            <?php
            // Try fetching from DB if properties exist, otherwise show dummy ones for visual mockup
            // Wait, we need to handle the case where the table might be empty at first.
            $stmt = $conn->query("SELECT p.*, (SELECT image_path FROM property_images WHERE property_id = p.id LIMIT 1) as main_image FROM properties p WHERE p.status = 'approved' ORDER BY p.created_at DESC LIMIT 3");
            
            if ($stmt && $stmt->num_rows > 0) {
                while($row = $stmt->fetch_assoc()) {
                    $img = $row['main_image'] ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                    $amenities = explode(',', $row['amenities']);
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <a href="property_details.php?id=<?= $row['id'] ?>" class="text-decoration-none">
                            <div class="property-card h-100 position-relative">
                                <div class="property-img-wrap">
                                    <span class="prop-badge"><i class="bi bi-star-fill text-warning me-1"></i> Featured</span>
                                    <img src="<?= htmlspecialchars($img) ?>" alt="Property Image">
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
                                            <span class="amenity-pill">+<?= count($amenities) - 2 ?> more</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                        <div class="prop-price"><?= get_setting('currency_symbol', '₹') ?><?= number_format($row['price']) ?><span>/month</span></div>
                                        <span class="btn btn-light rounded-circle text-primary shadow-sm" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-arrow-right"></i></span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php
                }
            } else {
                // Showing Dummy Data
                $dummies = [
                    [
                        'img' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'title' => 'Luxury 2BHK Apartment',
                        'loc' => 'Cyber City, Phase 2',
                        'type' => '2BHK',
                        'price' => '25,000'
                    ],
                    [
                        'img' => 'https://images.unsplash.com/photo-1502672260266-1c1e52408437?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'title' => 'Cozy Studio Apartment',
                        'loc' => 'Whitefield Main Road',
                        'type' => 'Studio',
                        'price' => '15,000'
                    ],
                    [
                        'img' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        'title' => 'Spacious 3BHK Villa',
                        'loc' => 'Koregaon Park',
                        'type' => '3BHK',
                        'price' => '40,000'
                    ]
                ];

                foreach($dummies as $d):
            ?>
                <!-- DUMMY CARD FOR UI -->
                <div class="col-lg-4 col-md-6">
                    <a href="properties.php" class="text-decoration-none">
                        <div class="property-card h-100 position-relative">
                            <div class="property-img-wrap">
                                <span class="prop-badge"><i class="bi bi-star-fill text-warning me-1"></i> Verified</span>
                                <img src="<?= $d['img'] ?>" alt="Property Image">
                            </div>
                            <div class="p-4 d-flex flex-column h-100">
                                <h4 class="fw-bold text-dark mb-1"><?= $d['title'] ?></h4>
                                <p class="prop-location mb-3"><i class="bi bi-geo-alt text-danger"></i> <?= $d['loc'] ?></p>
                                
                                <div class="d-flex flex-wrap gap-2 mb-4">
                                    <span class="amenity-pill"><i class="bi bi-door-open text-primary"></i> <?= $d['type'] ?></span>
                                    <span class="amenity-pill"><i class="bi bi-wifi text-success"></i> WiFi</span>
                                    <span class="amenity-pill"><i class="bi bi-car-front text-info"></i> Parking</span>
                                </div>
                                
                                <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                    <div class="prop-price"><?= get_setting('currency_symbol', '₹') ?><?= $d['price'] ?><span>/month</span></div>
                                    <span class="btn btn-light rounded-circle text-primary shadow-sm" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php
                endforeach;
            }
            ?>
        </div>
        
        <div class="mt-5 text-center d-md-none">
            <a href="properties.php" class="btn btn-outline-primary rounded-pill px-5 py-3 fw-semibold w-100">View All Properties</a>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-5" style="background: linear-gradient(to bottom, #ffffff, #f1f5f9);">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="text-primary fw-bold text-uppercase tracking-wide fs-6">Testimonials</span>
                <h2 class="fw-bold fs-1 mt-2 text-dark">What our happy<br>tenants say.</h2>
                <p class="text-muted fs-5 mt-3 lh-lg">Join over 10,000+ satisfied users who found their home through FlatBooks.</p>
                <div class="d-flex gap-2 mt-4">
                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle"><i class="bi bi-star-fill"></i></div>
                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle"><i class="bi bi-star-fill"></i></div>
                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle"><i class="bi bi-star-fill"></i></div>
                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle"><i class="bi bi-star-fill"></i></div>
                    <div class="bg-primary bg-opacity-10 text-primary p-2 rounded-circle"><i class="bi bi-star-fill"></i></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="glass-panel p-4 h-100 transition-hover">
                            <i class="bi bi-quote text-primary fs-1 opacity-25"></i>
                            <p class="text-dark mb-4 fst-italic">"Found my dream apartment within 3 days. The verification badge gave me peace of mind."</p>
                            <div class="d-flex align-items-center gap-3 mt-auto">
                                <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">RK</div>
                                <div>
                                    <h6 class="fw-bold mb-0">Rahul Kumar</h6>
                                    <small class="text-muted">Tenant in Pune</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mt-md-5">
                        <div class="glass-panel p-4 h-100 transition-hover">
                            <i class="bi bi-quote text-primary fs-1 opacity-25"></i>
                            <p class="text-dark mb-4 fst-italic">"The dashboard is so intuitive. Managing my bookings and invoices has never been easier."</p>
                            <div class="d-flex align-items-center gap-3 mt-auto">
                                <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">SN</div>
                                <div>
                                    <h6 class="fw-bold mb-0">Sneha Nair</h6>
                                    <small class="text-muted">Tenant in Bangalore</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section for Owners -->
<section class="py-5">
    <div class="container py-5">
        <div class="glass-panel p-5 text-center position-relative overflow-hidden" style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
            <div class="position-absolute opacity-10" style="top: -20px; right: -20px; font-size: 15rem; color: white;">
                <i class="bi bi-buildings"></i>
            </div>
            <div class="position-relative z-index-1">
                <h2 class="fw-bold text-white fs-1 mb-3">Own a Property?</h2>
                <p class="text-light opacity-75 fs-5 mb-4 mx-auto w-75">List your flat on FlatBooks and connect with thousands of verified tenants instantly. Manage your property and bookings from one centralized dashboard.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="register.php" class="btn btn-primary-custom px-5 py-3 rounded-pill fs-5">Get Started as Owner</a>
                    <a href="about.php" class="btn btn-outline-light px-5 py-3 rounded-pill fs-5">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
