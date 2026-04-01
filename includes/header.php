<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= get_setting('site_name', 'FlatBooks') ?> - <?= get_setting('site_tagline', 'Find Your Dream Home') ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Dynamic Theme Colors -->
    <?php
    $p_color = get_setting('primary_color', '#6366f1');
    $s_color = get_setting('secondary_color', '#06b6d4');
    $a_color = get_setting('accent_color', '#fbbf24');
    ?>
    <style>
        :root {
            --primary-color: <?= $p_color ?> !important;
            --secondary-color: <?= $s_color ?> !important;
            --accent-color: <?= $a_color ?> !important;
            --glass-shadow: 0 8px 32px 0 <?= $p_color ?>15 !important; /* Tinted shadow with 15 opacity */
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, <?= $p_color ?>, <?= $s_color ?>) !important;
            box-shadow: 0 4px 15px <?= $p_color ?>40 !important;
        }
        .btn-primary-custom:hover {
            box-shadow: 0 8px 25px <?= $p_color ?>60 !important;
        }
        .navbar-brand {
            background: linear-gradient(135deg, <?= $p_color ?>, <?= $s_color ?>) !important;
            -webkit-background-clip: text !important;
            background-clip: text !important;
            -webkit-text-fill-color: transparent !important;
        }
    </style>
</head>
<body>

<?php
// Maintenance Mode Check
if (get_setting('maintenance_mode') == '1' && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    include 'maintenance.php'; // We'll create this
    exit();
}
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg glass-nav fixed-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <i class="bi bi-buildings-fill text-primary" style="font-size: 1.8rem;"></i>
            <span><?= get_setting('site_name', 'FlatBooks') ?></span>
        </a>
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <?php $current_page = basename($_SERVER['PHP_SELF']); ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'properties.php') ? 'active' : '' ?>" href="properties.php">Properties</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'about.php') ? 'active' : '' ?>" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'contact.php') ? 'active' : '' ?>" href="contact.php">Contact</a>
                </li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item ms-lg-3 dropdown">
                        <a class="nav-link dropdown-toggle btn-primary-custom text-white px-4" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4 mt-2">
                            <li><a class="dropdown-item" href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                            <?php if($_SESSION['role'] === 'user'): ?>
                                <li><a class="dropdown-item" href="my_bookings.php"><i class="bi bi-calendar-check me-2"></i>My Bookings</a></li>
                                <li><a class="dropdown-item" href="wishlist.php"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="my_properties.php"><i class="bi bi-house-door me-2"></i>My Properties</a></li>
                                <li><a class="dropdown-item" href="add_property.php"><i class="bi bi-plus-circle me-2"></i>Add Property</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="nav-link fw-semibold text-primary">Log In</a>
                    </li>
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-primary-custom px-4 ms-2">Sign Up</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
