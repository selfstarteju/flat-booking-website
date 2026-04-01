<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$booking_id = sanitize($_GET['id']);
$user_id = $_SESSION['user_id'];

// Check permission and fetch booking
if ($_SESSION['role'] === 'user') {
    $stmt = $conn->prepare("SELECT b.*, p.title, p.location, u.full_name as user_name, u.email as user_email, u.phone as user_phone, o.full_name as owner_name 
                            FROM bookings b 
                            JOIN properties p ON b.property_id = p.id 
                            JOIN users u ON b.user_id = u.id 
                            JOIN users o ON b.owner_id = o.id 
                            WHERE b.id = ? AND b.user_id = ? AND b.status = 'approved' AND b.payment_status = 'paid'");
    $stmt->bind_param("ii", $booking_id, $user_id);
} else {
    // allow owners/admins to view too
    $stmt = $conn->prepare("SELECT b.*, p.title, p.location, u.full_name as user_name, u.email as user_email, u.phone as user_phone, o.full_name as owner_name 
                            FROM bookings b 
                            JOIN properties p ON b.property_id = p.id 
                            JOIN users u ON b.user_id = u.id 
                            JOIN users o ON b.owner_id = o.id 
                            WHERE b.id = ?");
    $stmt->bind_param("i", $booking_id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Invalid Invoice or Access Denied.";
    exit();
}

$invoice = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - <?= htmlspecialchars($invoice['title']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #f8fafc; color: #333; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 40px;
            border: 1px solid #eee;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            font-size: 16px;
            line-height: 24px;
            color: #555;
            background: white;
            border-radius: 12px;
        }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 8px; vertical-align: top; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.top table td.title { font-size: 35px; line-height: 45px; color: #4F46E5; font-weight: bold; }
        .invoice-box table tr.information table td { padding-bottom: 40px; }
        .invoice-box table tr.heading td { background: #f8fafc; border-bottom: 2px solid #e2e8f0; font-weight: bold; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .invoice-box table tr.item.last td { border-bottom: none; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #e2e8f0; font-weight: bold; font-size: 1.2rem; color: #1E293B; }
        @media print {
            .no-print { display: none; }
            .invoice-box { box-shadow: none; border: none; margin: 0; padding: 0; }
            body { background-color: white; }
        }
        .paid-stamp {
            position: absolute;
            top: 60px;
            right: 40px;
            color: #10b981;
            font-size: 3rem;
            font-weight: 800;
            text-transform: uppercase;
            border: 5px solid #10b981;
            padding: 10px 20px;
            border-radius: 10px;
            transform: rotate(-15deg);
            opacity: 0.2;
            z-index: 10;
        }
    </style>
</head>
<body class="py-5">
    <div class="container text-center mb-4 no-print">
        <button onclick="window.print()" class="btn btn-primary-custom px-5 py-2 rounded-pill shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-printer me-2" viewBox="0 0 16 16">
                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
            </svg> Print Invoice
        </button>
        <a href="my_bookings.php" class="btn btn-outline-secondary ms-2 rounded-pill px-4">Back to Bookings</a>
    </div>

    <div class="invoice-box position-relative">
        <div class="paid-stamp">PAID</div>
        
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title">
                                <?= get_setting('site_name', 'FlatBooks') ?>
                            </td>
                            <td class="text-end">
                                Invoice #FB<?= str_pad($invoice['id'], 6, '0', STR_PAD_LEFT) ?><br>
                                Issued: <?= date('F d, Y', strtotime($invoice['booking_date'])) ?><br>
                                Payment Status: <strong>PAID</strong>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <strong>Billed To:</strong><br>
                                <?= htmlspecialchars($invoice['user_name']) ?><br>
                                <?= htmlspecialchars($invoice['user_phone']) ?><br>
                                <?= htmlspecialchars($invoice['user_email']) ?>
                            </td>

                            <td class="text-end">
                                <strong>Property Owner:</strong><br>
                                <?= htmlspecialchars($invoice['owner_name']) ?><br>
                                <?= get_setting('site_name', 'FlatBooks') ?> Centralized Support<br>
                                <?= get_setting('contact_email', 'contact@flatbooks.com') ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="heading">
                <td>Item Description</td>
                <td class="text-end">Amount</td>
            </tr>

            <tr class="item">
                <td>
                    <strong>Initial Deposit & Booking Confirmation</strong><br>
                    <small class="text-muted">Property: <?= htmlspecialchars($invoice['title']) ?> (<?= htmlspecialchars($invoice['location']) ?>)</small>
                </td>
                <td class="text-end"><?= get_setting('currency_symbol', '₹') ?><?= number_format($invoice['amount']) ?></td>
            </tr>
            
            <tr class="item">
                <td>
                    <strong>Platform Processing Fee</strong>
                </td>
                <td class="text-end"><?= get_setting('currency_symbol', '₹') ?>0.00</td>
            </tr>

            <tr class="item last">
                <td>
                    <strong>Taxes & Other Charges (Included)</strong>
                </td>
                <td class="text-end">--</td>
            </tr>

            <tr class="total mt-3">
                <td></td>
                <td class="text-end text-primary pt-3">
                    Total Paid: <?= get_setting('currency_symbol', '₹') ?><?= number_format($invoice['amount']) ?>
                </td>
            </tr>
        </table>
        
        <div class="mt-5 pt-3 border-top text-center text-muted small">
            <p class="mb-1 fw-bold">Thank you for booking with <?= get_setting('site_name', 'FlatBooks') ?>!</p>
            <p class="mb-0">This is a computer generated invoice and does not require a physical signature.</p>
        </div>
    </div>
</body>
</html>
