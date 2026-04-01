<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance - <?= get_setting('site_name', 'FlatBooks') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
            font-family: 'Outfit', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .maintenance-card {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 30px;
            padding: 50px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }
        .icon-box {
            width: 100px;
            height: 100px;
            background: rgba(79, 70, 229, 0.1);
            color: #4f46e5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 3rem;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="maintenance-card">
        <div class="icon-box">
            <i class="bi bi-tools"></i>
        </div>
        <h1 class="fw-bold mb-3">Service is currently under maintenance</h1>
        <p class="text-muted fs-5 mb-4">We're performing scheduled maintenance to improve your experience. We'll be back online shortly. Thank you for your patience!</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="mailto:<?= get_setting('contact_email') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2">
                <i class="bi bi-envelope me-2"></i>Contact Support
            </a>
            <a href="login.php" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                <i class="bi bi-shield-lock me-2"></i>Admin Login
            </a>
        </div>
    </div>
</body>
</html>
