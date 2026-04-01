<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

$success_msg = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = sanitize($_POST['name']);
    $email   = sanitize($_POST['email']);
    $subject = sanitize($_POST['subject']);
    $message = sanitize($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);
    if ($stmt->execute()) {
        $success_msg = "Thank you for reaching out, <strong>$name</strong>! Our team will get back to you within 24 hours.";
    } else {
        $success_msg = "Something went wrong. Please try again.";
    }
}
?>

<div class="pt-5 mt-5">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Contact Info -->
            <div class="col-lg-5 fade-in-up">
                <span class="text-primary fw-bold text-uppercase tracking-widest small">Get In Touch</span>
                <h1 class="display-5 fw-800 text-dark mb-4 mt-2">Have Questions? <br> Let's Talk.</h1>
                <p class="text-muted fs-5 mb-5">
                    Whether you are looking for a new home or listing your property, we're here to assist you every step of the way.
                </p>

                <div class="d-flex flex-column gap-4 mb-5">
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                            <i class="bi bi-geo-alt-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Our Headquarters</h5>
                            <p class="text-muted mb-0">123 FlatBooks Tower, Cyber City, Tech Hub 40001</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                            <i class="bi bi-envelope-check-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Email Support</h5>
                            <p class="text-muted mb-0">support@flatbooks.com</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-4">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px;">
                            <i class="bi bi-telephone-inbound-fill fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Call Us Anywhere</h5>
                            <p class="text-muted mb-0">+1 (234) 567-8900</p>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-light rounded-4 shadow-sm p-3 text-primary"><i class="bi bi-facebook fs-4"></i></a>
                    <a href="#" class="btn btn-light rounded-4 shadow-sm p-3 text-primary"><i class="bi bi-twitter-x fs-4"></i></a>
                    <a href="#" class="btn btn-light rounded-4 shadow-sm p-3 text-primary"><i class="bi bi-instagram fs-4"></i></a>
                    <a href="#" class="btn btn-light rounded-4 shadow-sm p-3 text-primary"><i class="bi bi-linkedin fs-4"></i></a>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-7 fade-in-up delay-1">
                <div class="glass-panel p-4 p-md-5">
                    <?php if($success_msg): ?>
                        <div class="alert alert-success rounded-4 border-0 shadow-sm p-4 d-flex align-items-center gap-3">
                            <i class="bi bi-check-circle-fill fs-1"></i>
                            <div class="fw-bold"><?= $success_msg ?></div>
                        </div>
                    <?php else: ?>
                        <h3 class="fw-bold mb-4">Send us a message</h3>
                        <form action="" method="POST">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label text-muted small fw-bold text-uppercase">Your Name</label>
                                    <input type="text" name="name" class="form-control form-control-custom" required placeholder="John Doe">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted small fw-bold text-uppercase">Email Address</label>
                                    <input type="email" name="email" class="form-control form-control-custom" required placeholder="john@example.com">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted small fw-bold text-uppercase">Subject</label>
                                    <input type="text" name="subject" class="form-control form-control-custom" required placeholder="How can we help?">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-muted small fw-bold text-uppercase">Message</label>
                                    <textarea name="message" class="form-control form-control-custom" rows="6" required placeholder="Type your message here..."></textarea>
                                </div>
                                <div class="col-12 mt-5">
                                    <button type="submit" class="btn btn-primary-custom w-100 py-3 rounded-pill fs-5 fw-bold shadow-lg">Send Message <i class="bi bi-send ms-2"></i></button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="container-fluid p-0 mt-5">
        <div style="height: 450px; width: 100%;">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15128.81467473551!2d73.8164!3d18.5204!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bf2e67486e69%3A0x67a3563914948a60!2sPune%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1710660000000!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
