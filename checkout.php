<?php
require_once 'includes/config.php';

// Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['booking_id'])) {
    header("Location: my_bookings.php");
    exit();
}

$booking_id = sanitize($_GET['booking_id']);
$user_id = $_SESSION['user_id'];

// Fetch Booking Details
$stmt = $conn->prepare("SELECT b.*, p.title, p.location, p.price, (SELECT image_path FROM property_images WHERE property_id = p.id LIMIT 1) as main_image 
                        FROM bookings b 
                        JOIN properties p ON b.property_id = p.id 
                        WHERE b.id = ? AND b.user_id = ? AND b.status = 'approved' AND b.payment_status = 'pending'");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    header("Location: my_bookings.php");
    exit();
}

require_once 'includes/header.php';
?>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-3 mb-5 fade-in-up">
                <a href="my_bookings.php" class="btn btn-light rounded-circle shadow-sm" style="width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 class="fw-bold mb-0">Secure Checkout</h2>
            </div>

            <div class="row g-4">
                <!-- Order Summary -->
                <div class="col-md-5 order-md-2">
                    <div class="glass-panel p-4 sticky-top" style="top: 100px;">
                        <h5 class="fw-bold mb-4">Summary</h5>
                        <div class="d-flex gap-3 mb-4">
                            <img src="<?= $booking['main_image'] ?? 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80' ?>" 
                                 class="rounded-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                            <div>
                                <h6 class="fw-bold mb-1"><?= htmlspecialchars($booking['title']) ?></h6>
                                <p class="text-muted small mb-0"><i class="bi bi-geo-alt-fill text-danger me-1"></i> <?= htmlspecialchars($booking['location']) ?></p>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Booking Fee</span>
                            <span class="fw-semibold"><?= get_setting('currency_symbol', '₹') ?><?= number_format($booking['amount']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Convenience Fee</span>
                            <span class="text-success fw-semibold">FREE</span>
                        </div>
                        <hr class="opacity-10">
                        <div class="d-flex justify-content-between mb-0 fs-5">
                            <span class="fw-bold">Total Payable</span>
                            <span class="fw-bold text-primary"><?= get_setting('currency_symbol', '₹') ?><?= number_format($booking['amount']) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="col-md-7">
                    <div class="glass-panel p-4 p-md-5">
                        <h5 class="fw-bold mb-4">Select Payment Method</h5>

                        <form action="payment_process.php" method="POST" id="payment-form">
                            <input type="hidden" name="booking_id" value="<?= $booking_id ?>">
                            <input type="hidden" name="amount" value="<?= $booking['amount'] ?>">

                            <div class="payment-options d-flex flex-column gap-3 mb-4">
                                <!-- Card -->
                                <label class="payment-method-label w-100">
                                    <input type="radio" name="payment_method" value="card" class="d-none" checked>
                                    <div class="payment-method-card d-flex align-items-center gap-3 p-3 rounded-4 border-2 transition-all cursor-pointer">
                                        <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-credit-card-fill fs-4"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-0">Credit / Debit Card</h6>
                                            <small class="text-muted">Visa, Mastercard, RuPay allowed</small>
                                        </div>
                                        <div class="check-icon"><i class="bi bi-check-circle-fill fs-4 text-primary"></i></div>
                                    </div>
                                </label>

                                <!-- UPI -->
                                <label class="payment-method-label w-100">
                                    <input type="radio" name="payment_method" value="upi" class="d-none">
                                    <div class="payment-method-card d-flex align-items-center gap-3 p-3 rounded-4 border-2 transition-all cursor-pointer">
                                        <div class="icon-box bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-qr-code-scan fs-4"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-0">UPI (Google Pay / PhonePe)</h6>
                                            <small class="text-muted">Pay using any UPI App</small>
                                        </div>
                                        <div class="check-icon d-none"><i class="bi bi-check-circle-fill fs-4 text-primary"></i></div>
                                    </div>
                                </label>

                                <!-- Net Banking -->
                                <label class="payment-method-label w-100">
                                    <input type="radio" name="payment_method" value="netbanking" class="d-none">
                                    <div class="payment-method-card d-flex align-items-center gap-3 p-3 rounded-4 border-2 transition-all cursor-pointer">
                                        <div class="icon-box bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                            <i class="bi bi-bank2 fs-4"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="fw-bold mb-0">Net Banking</h6>
                                            <small class="text-muted">Connect to 50+ major banks</small>
                                        </div>
                                        <div class="check-icon d-none"><i class="bi bi-check-circle-fill fs-4 text-primary"></i></div>
                                    </div>
                                </label>
                            </div>

                            <!-- Card Details (Hidden/Shown based on selection) -->
                            <div id="card-details-section" class="fade-in">
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Card Number</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-2 border-end-0"><i class="bi bi-credit-card text-muted"></i></span>
                                        <input type="text" class="form-control border-2 border-start-0 py-2 shadow-none" placeholder="0000 0000 0000 0000" maxlength="19" required>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-7">
                                        <label class="form-label small fw-bold text-muted">Expiry (MM/YY)</label>
                                        <input type="text" class="form-control border-2 py-2 shadow-none" placeholder="MM/YY" maxlength="5" required>
                                    </div>
                                    <div class="col-5">
                                        <label class="form-label small fw-bold text-muted">CVV</label>
                                        <input type="password" class="form-control border-2 py-2 shadow-none" placeholder="•••" maxlength="3" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit -->
                            <button type="submit" id="pay-btn" class="btn btn-primary-custom w-100 py-3 mt-4 rounded-pill shadow fs-5 position-relative overflow-hidden">
                                <span class="btn-text">Pay Now <?= get_setting('currency_symbol', '₹') ?><?= number_format($booking['amount']) ?></span>
                                <span class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .payment-method-card {
        border-color: #f1f5f9;
        background: #f8fafc;
        cursor: pointer;
    }
    .payment-method-label input:checked + .payment-method-card {
        border-color: var(--primary-color);
        background: rgba(79, 70, 229, 0.05);
        transform: scale(1.02);
    }
    .payment-method-label input:checked + .payment-method-card .check-icon {
        display: block !important;
    }
    .payment-method-label input:not(:checked) + .payment-method-card .check-icon {
        display: none !important;
    }
    .cursor-pointer { cursor: pointer; }
    .transition-all { transition: all 0.2s ease; }
</style>

<script>
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
        radio.addEventListener('change', (e) => {
            const cardSection = document.getElementById('card-details-section');
            if(e.target.value === 'card') {
                cardSection.style.display = 'block';
                cardSection.querySelectorAll('input').forEach(input => input.setAttribute('required', ''));
            } else {
                cardSection.style.display = 'none';
                cardSection.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
            }
        });
    });

    document.getElementById('payment-form').addEventListener('submit', function(e) {
        const btn = document.getElementById('pay-btn');
        const text = btn.querySelector('.btn-text');
        const spinner = btn.querySelector('.spinner-border');
        
        btn.setAttribute('disabled', 'true');
        text.innerText = 'Processing Payment...';
        spinner.classList.remove('d-none');
        
        // Form will submit naturally to payment_process.php
    });
</script>

<?php require_once 'includes/footer.php'; ?>
