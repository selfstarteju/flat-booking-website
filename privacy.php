<?php require_once 'includes/header.php'; ?>

<style>
    .legal-page {
        padding-top: 120px;
        padding-bottom: 80px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
        min-height: 100vh;
    }
    .legal-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 30px;
        padding: 50px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.05);
    }
    .legal-card h2 {
        color: var(--primary-color);
        margin-top: 30px;
        margin-bottom: 15px;
        font-weight: 700;
    }
    .legal-card p, .legal-card li {
        color: #4b5563;
        line-height: 1.8;
    }
</style>

<div class="legal-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="legal-card fade-in-up">
                    <h1 class="fw-bold mb-4 text-dark text-center">Privacy Policy</h1>
                    <p class="text-muted text-center mb-5">Last Updated: March 17, 2026</p>

                    <p>At <?= get_setting('site_name', 'FlatBooks') ?>, we take your privacy seriously. This Privacy Policy explains how we collect, use, and protect your personal information when you use our website and services.</p>

                    <h2>1. Information We Collect</h2>
                    <p>We collect information you provide directly to us when you create an account, list a property, or book a flat. This may include:</p>
                    <ul>
                        <li>Account information: Name, email address, phone number, and password.</li>
                        <li>Property details: Location, photos, descriptions, and pricing.</li>
                        <li>Booking information: Dates, payment status, and correspondence with owners.</li>
                    </ul>

                    <h2>2. How We Use Your Information</h2>
                    <p>We use the information we collect to:</p>
                    <ul>
                        <li>Provide and maintain our services.</li>
                        <li>Process bookings and transactions.</li>
                        <li>Facilitate communication between tenants and owners.</li>
                        <li>Send service updates and promotional communications.</li>
                        <li>Improve our platform and analyze user behavior.</li>
                    </ul>

                    <h2>3. Data Protection</h2>
                    <p>We implement industry-standard security measures to protect your data from unauthorized access, loss, or misuse. Your password is securely hashed using bcrypt. While we strive to protect your personal information, no method of transmission over the internet is 100% secure.</p>

                    <h2>4. Cookies</h2>
                    <p>We use cookies to enhance your browsing experience, remember your login session, and analyze site traffic. You can choose to disable cookies in your browser settings, but some features of the site may not function correctly.</p>

                    <h2>5. Your Rights</h2>
                    <p>You have the right to access, update, or delete your personal information at any time through your profile settings. If you wish to close your account, please contact our support team.</p>

                    <div class="mt-5 pt-4 border-top text-center">
                        <p class="text-muted">Questions about our Privacy Policy? Contact us at <a href="mailto:<?= get_setting('contact_email') ?>" class="text-primary fw-bold"><?= get_setting('contact_email') ?></a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
