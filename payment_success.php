<?php
require_once 'includes/config.php';

if (!isset($_GET['id'])) {
    header("Location: my_bookings.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="container py-5 mt-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="glass-panel p-5 fade-in-up">
                <div class="success-animation mb-4">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto" style="width: 100px; height: 100px;">
                        <i class="bi bi-patch-check-fill fs-1"></i>
                    </div>
                </div>
                
                <h1 class="fw-bold text-dark mb-3">Payment Successful!</h1>
                <p class="text-muted fs-5 mb-4">Your booking has been confirmed. A receipt has been generated for your transaction.</p>
                
                <div class="alert alert-light border rounded-4 p-4 text-start mb-5">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Transaction ID:</span>
                        <span class="fw-bold text-dark"><?= htmlspecialchars($_GET['txn'] ?? 'TXN' . strtoupper(bin2hex(random_bytes(6)))) ?></span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status:</span>
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">COMPLETED</span>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    <a href="generate_invoice.php?id=<?= $_GET['id'] ?>" target="_blank" class="btn btn-primary-custom py-3 rounded-pill shadow fs-5">
                        <i class="bi bi-file-earmark-pdf-fill me-2"></i> Download Invoice
                    </a>
                    <a href="my_bookings.php" class="btn btn-light py-3 rounded-pill border fw-bold text-muted">
                        Go to My Bookings
                    </a>
                </div>
            </div>

            <!-- Confetti or subtle festive effect -->
            <div class="mt-5">
                <p class="text-muted small">Need help? <a href="contact.php" class="text-primary text-decoration-none fw-bold">Contact Support</a></p>
            </div>
        </div>
    </div>
</div>

<style>
    .success-animation {
        animation: scaleIn 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes scaleIn {
        from { transform: scale(0.5); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
</style>

<?php require_once 'includes/footer.php'; ?>
