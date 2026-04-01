<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<div class="pt-5">
    <!-- Hero Section -->
    <section class="py-5 mt-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
        <div class="container py-5 text-center fade-in-up">
            <span class="text-primary fw-bold text-uppercase tracking-widest small">Our Story</span>
            <h1 class="display-4 fw-800 text-dark mb-4 mt-2">Revolutionizing the Way <br> You Find <span class="text-primary">Home</span></h1>
            <p class="text-muted fs-5 mx-auto" style="max-width: 700px;">
                <?= get_setting('site_name', 'FlatBooks') ?> was born out of a simple idea: making property renting transparent, easy, and premium for everyone involved.
            </p>
        </div>
    </section>

    <!-- Content Sections -->
    <section class="py-5 bg-white">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 fade-in-up">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="About Us" class="img-fluid rounded-5 shadow-lg">
                        <div class="glass-panel p-4 position-absolute bottom-0 end-0 m-4 d-none d-md-block" style="max-width: 250px;">
                            <h2 class="fw-bold text-primary mb-0">5+</h2>
                            <p class="text-muted mb-0 small">Years of experience in real estate tech</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 fade-in-up delay-1">
                    <h2 class="fw-bold fs-1 mb-4">Why Choose <?= get_setting('site_name', 'FlatBooks') ?>?</h2>
                    <p class="text-muted fs-5 mb-5 lh-lg">
                        We believe that a "flat" is more than just four walls—it's the foundation of your lifestyle. Unlike traditional platforms, we focus on verified listings, high-quality visuals, and a seamless booking experience that saves you time and stress.
                    </p>
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-shield-check fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Verified Properties</h5>
                                    <p class="text-muted small">Every listing is manually reviewed by our admin team.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-camera fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">High Quality Photos</h5>
                                    <p class="text-muted small">We mandate multiple real photos for every property listing.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-credit-card fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Easy Payments</h5>
                                    <p class="text-muted small">Manage your rent and security deposits directly through us.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-4 p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="bi bi-headset fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">24/7 Support</h5>
                                    <p class="text-muted small">Our dedicated support team is always here to help you.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5" style="background-color: var(--bg-light);">
        <div class="container py-5">
            <div class="text-center mb-5 fade-in-up">
                <h2 class="fw-bold fs-1">Meet Our Leadership</h2>
                <p class="text-muted">The minds behind the platform</p>
            </div>
            <div class="row g-4">
                <?php 
                $team = [
                    ['name' => 'Alex Johnson', 'role' => 'Founder & CEO', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                    ['name' => 'Sarah Chen', 'role' => 'Head of Design', 'img' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                    ['name' => 'Marcus Thorne', 'role' => 'Lead Developer', 'img' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'],
                    ['name' => 'Elena Rodriguez', 'role' => 'Operations Director', 'img' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80']
                ];
                foreach($team as $key => $member):
                ?>
                <div class="col-lg-3 col-md-6 fade-in-up delay-<?= $key ?>">
                    <div class="glass-panel text-center p-4 h-100 transition-hover">
                        <img src="<?= $member['img'] ?>" alt="<?= $member['name'] ?>" class="rounded-circle mb-3 shadow-sm border border-4 border-white" style="width: 120px; height: 120px; object-fit:cover;">
                        <h5 class="fw-bold mb-1"><?= $member['name'] ?></h5>
                        <p class="text-primary small fw-semibold text-uppercase mb-0"><?= $member['role'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>

<?php require_once 'includes/footer.php'; ?>
