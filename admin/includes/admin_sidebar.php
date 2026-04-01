<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar p-3" style="width: 260px;">
    <div class="px-3 mb-4 mt-2">
        <h5 class="fw-bold text-white mb-1"><i class="bi bi-buildings-fill me-2 text-primary"></i>Admin Panel</h5>
        <small class="text-secondary">Platform Management</small>
    </div>
    <nav class="nav flex-column gap-1">
        <p class="sidebar-section-label">OVERVIEW</p>
        <a href="dashboard.php" class="sidebar-link <?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="reports.php" class="sidebar-link <?= ($current_page == 'reports.php') ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line me-2"></i> Reports & Analytics
        </a>
        
        <p class="sidebar-section-label mt-3">MANAGEMENT</p>
        <a href="manage_users.php" class="sidebar-link <?= ($current_page == 'manage_users.php') ? 'active' : '' ?>">
            <i class="bi bi-people me-2"></i> Manage Users
        </a>
        <a href="manage_properties.php" class="sidebar-link <?= ($current_page == 'manage_properties.php') ? 'active' : '' ?>">
            <i class="bi bi-houses me-2"></i> Manage Properties
        </a>
        <a href="manage_bookings.php" class="sidebar-link <?= ($current_page == 'manage_bookings.php') ? 'active' : '' ?>">
            <i class="bi bi-calendar-check me-2"></i> Manage Bookings
        </a>
        
        <p class="sidebar-section-label mt-3">COMMUNICATION</p>
        <a href="contact_messages.php" class="sidebar-link <?= ($current_page == 'contact_messages.php') ? 'active' : '' ?> position-relative">
            <i class="bi bi-envelope me-2"></i> Contact Messages
            <?php 
            global $conn;
            $unread = $conn->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetch_row()[0];
            if ($unread > 0): ?>
                <span class="badge bg-danger rounded-pill ms-auto" style="font-size:0.65rem;"><?= $unread ?></span>
            <?php endif; ?>
        </a>

        <p class="sidebar-section-label mt-3">CONFIGURATION</p>
        <a href="settings.php" class="sidebar-link <?= ($current_page == 'settings.php') ? 'active' : '' ?>">
            <i class="bi bi-gear me-2"></i> Website Settings
        </a>
        <a href="admin_password.php" class="sidebar-link <?= ($current_page == 'admin_password.php') ? 'active' : '' ?>">
            <i class="bi bi-shield-lock me-2"></i> Change Password
        </a>

        <hr class="border-secondary my-3">
        <a href="../index.php" class="sidebar-link"><i class="bi bi-globe me-2"></i> View Site</a>
        <a href="../logout.php" class="sidebar-link text-danger"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
    </nav>
</div>
