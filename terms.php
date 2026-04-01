<?php
require_once 'includes/config.php';
require_once 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="text-center mb-5 fade-in-up">
                <h1 class="fw-bold display-5 text-dark mb-3">Terms & Conditions</h1>
                <p class="text-muted fs-5">Last Updated: <?= date('F d, Y') ?></p>
            </div>

            <div class="glass-panel p-4 p-md-5 fade-in-up delay-1">
                <div class="lh-lg text-muted">
                    <h4 class="fw-bold text-dark mt-4 mb-3">1. Agreement to Terms</h4>
                    <p>By accessing and using <?= get_setting('site_name', 'FlatBooks') ?>, you agree to be bound by these Terms and Conditions. If you do not agree with any part of these terms, you are prohibited from using this platform.</p>

                    <h4 class="fw-bold text-dark mt-5 mb-3">2. User Accounts</h4>
                    <p>When you create an account with us, you must provide information that is accurate, complete, and current at all times. Failure to do so constitutes a breach of the Terms, which may result in immediate termination of your account on our Service.</p>
                    <p>You are responsible for safeguarding the password that you use to access the Service and for any activities or actions under your password.</p>

                    <h4 class="fw-bold text-dark mt-5 mb-3">3. Listing and Booking Policy</h4>
                    <p><strong>For Owners:</strong> You represent and warrant that you own the property you are listing or have the legal right to list it. Listings must be accurate and not misleading. <?= get_setting('site_name', 'FlatBooks') ?> reserves the right to reject any property listing without prior notice.</p>
                    <p><strong>For Tenants:</strong> Booking requests are subject to approval by the property owner. A booking is only confirmed once the owner approves and the initial deposit/payment is made through our platform.</p>

                    <h4 class="fw-bold text-dark mt-5 mb-3">4. Payments and Fees</h4>
                    <p><?= get_setting('site_name', 'FlatBooks') ?> acts as a facilitator for payments between tenants and owners. All confirmed bookings are subject to the payment terms specified at the time of booking. Refund policies are determined by individual owners unless otherwise stated.</p>

                    <h4 class="fw-bold text-dark mt-5 mb-3">5. Prohibited Activities</h4>
                    <p>You may not use the Service for any illegal purpose or to solicit the performance of any illegal activity. You are prohibited from posting fraudulent, offensive, or harassing content.</p>

                    <h4 class="fw-bold text-dark mt-5 mb-3">6. Limitation of Liability</h4>
                    <p><?= get_setting('site_name', 'FlatBooks') ?> shall not be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses, resulting from your access to or use of or inability to access or use the Service.</p>

                    <h4 class="fw-bold text-dark mt-5 mb-3">7. Changes to Terms</h4>
                    <p>We reserve the right, at our sole discretion, to modify or replace these Terms at any time. What constitutes a material change will be determined at our sole discretion.</p>

                    <h4 class="fw-bold text-dark mt-5 mb-3">8. Contact Us</h4>
                    <p>If you have any questions about these Terms, please contact us at <a href="mailto:<?= get_setting('contact_email', 'support@flatbooks.com') ?>" class="text-primary text-decoration-none fw-bold"><?= get_setting('contact_email', 'support@flatbooks.com') ?></a>.</p>
                </div>
            </div>
            
            <div class="text-center mt-5 fade-in-up delay-2">
                <p class="text-muted">By using <?= get_setting('site_name', 'FlatBooks') ?>, you also agree to our <a href="privacy.php" class="text-primary fw-bold">Privacy Policy</a>.</p>
                <a href="index.php" class="btn btn-primary-custom px-5 py-3 rounded-pill mt-3 shadow">Understand and Continue</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
