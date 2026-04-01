<footer class="main-footer mt-auto">
    <div class="container">
        <div class="row g-5 mb-5">
            <div class="col-lg-4 col-md-6 pe-lg-5">
                <a class="navbar-brand d-flex align-items-center gap-2 mb-4" href="index.php">
                    <i class="bi bi-buildings-fill text-primary fs-3"></i>
                    <span class="fs-4 fw-bold"><?= get_setting('site_name', 'FlatBooks') ?></span>
                </a>
                <p class="text-muted pe-lg-4 mb-4">
                    <?= get_setting('footer_text', 'Your premier platform to discover, book, and list amazing flats and properties across the country. We make renting and hosting seamless.') ?>
                </p>
                <div class="d-flex gap-3">
                    <a href="<?= get_setting('facebook_url', '#') ?>" class="btn btn-light rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; color: var(--primary-color);"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="<?= get_setting('twitter_url', '#') ?>" class="btn btn-light rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; color: var(--primary-color);"><i class="bi bi-twitter-x border-0 fs-5"></i></a>
                    <a href="<?= get_setting('instagram_url', '#') ?>" class="btn btn-light rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; color: var(--primary-color);"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="<?= get_setting('linkedin_url', '#') ?>" class="btn btn-light rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; color: var(--primary-color);"><i class="bi bi-linkedin fs-5"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4">Quick Links</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                    <li><a href="index.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>Home</a></li>
                    <li><a href="properties.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>All Properties</a></li>
                    <li><a href="about.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>About Us</a></li>
                    <li><a href="contact.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>Contact</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4">Account</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                    <li><a href="login.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>Sign In</a></li>
                    <li><a href="register.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>Register</a></li>
                    <li><a href="faq.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>FAQ</a></li>
                    <li><a href="terms.php" class="footer-link"><i class="bi bi-chevron-right small me-2 text-primary"></i>Terms & Conditions</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <h5 class="fw-bold mb-4">Contact Info</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                    <li class="d-flex align-items-start gap-3 text-muted">
                        <i class="bi bi-geo-alt-fill text-primary fs-5 mt-1"></i>
                        <span><?= get_setting('contact_address', '123 FlatBooks Tower, Cyber City, Tech Hub 40001') ?></span>
                    </li>
                    <li class="d-flex align-items-center gap-3 text-muted">
                        <i class="bi bi-envelope-paper-fill text-primary fs-5"></i>
                        <a href="mailto:<?= get_setting('contact_email', 'support@flatbooks.com') ?>" class="footer-link"><?= get_setting('contact_email', 'support@flatbooks.com') ?></a>
                    </li>
                    <li class="d-flex align-items-center gap-3 text-muted">
                        <i class="bi bi-telephone-fill text-primary fs-5"></i>
                        <a href="tel:<?= get_setting('contact_phone', '+1234567890') ?>" class="footer-link"><?= get_setting('contact_phone', '+1234567890') ?></a>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="row pt-4 pb-2 border-top">
            <div class="col-md-6 text-center text-md-start">
                <p class="text-muted mb-0">&copy; <?= date("Y") ?> <?= get_setting('site_name', 'FlatBooks') ?>. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <p class="text-muted mb-0">Designed with <i class="bi bi-heart-fill text-danger mx-1"></i> for comfortable living.</p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Global Script -->
<script>
    // Reveal animations on scroll
    document.addEventListener("DOMContentLoaded", function() {
        // Simple initialization script can go here
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
</body>
</html>
