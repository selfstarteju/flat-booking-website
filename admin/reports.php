<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// --- Monthly Bookings (last 6 months) ---
$monthly_bookings = $conn->query("
    SELECT DATE_FORMAT(booking_date, '%b %Y') as month,
           COUNT(*) as total,
           SUM(amount) as revenue
    FROM bookings
    WHERE booking_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY MONTH(booking_date), YEAR(booking_date)
    ORDER BY booking_date ASC
");

$months = []; $booking_counts = []; $revenues = [];
while ($row = $monthly_bookings->fetch_assoc()) {
    $months[] = $row['month'];
    $booking_counts[] = (int)$row['total'];
    $revenues[] = (float)$row['revenue'];
}

// --- Bookings by Status ---
$status_data = $conn->query("SELECT status, COUNT(*) as total FROM bookings GROUP BY status")->fetch_all(MYSQLI_ASSOC);
$status_labels = array_column($status_data, 'status');
$status_values = array_column($status_data, 'total');

// --- Properties by Type ---
$type_data = $conn->query("SELECT bhk_type, COUNT(*) as total FROM properties WHERE status='approved' GROUP BY bhk_type ORDER BY total DESC")->fetch_all(MYSQLI_ASSOC);

// --- Top Owner Stats ---
$top_owners = $conn->query("
    SELECT u.full_name, COUNT(p.id) as prop_count, 
           SUM(CASE WHEN b.payment_status = 'paid' THEN b.amount ELSE 0 END) as earnings
    FROM users u
    LEFT JOIN properties p ON u.id = p.owner_id AND p.status = 'approved'
    LEFT JOIN bookings b ON p.id = b.property_id AND b.status = 'approved'
    WHERE u.role = 'owner'
    GROUP BY u.id, u.full_name
    ORDER BY earnings DESC
    LIMIT 5
");

// --- Summary Stats ---
$total_revenue = $conn->query("SELECT SUM(amount) FROM bookings WHERE payment_status='paid'")->fetch_row()[0] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetch_row()[0];
$total_owners = $conn->query("SELECT COUNT(*) FROM users WHERE role='owner'")->fetch_row()[0];
$approved_props = $conn->query("SELECT COUNT(*) FROM properties WHERE status='approved'")->fetch_row()[0];
$total_bookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0];
$pending_props = $conn->query("SELECT COUNT(*) FROM properties WHERE status='pending'")->fetch_row()[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        body { background-color: #f1f5f9; display: flex; min-height: 100vh; font-family: 'Outfit', sans-serif; }
        .sidebar { background: #1e293b; color: white; min-height: 100vh; position: sticky; top: 0; }
        .sidebar-link { color: #94a3b8; padding: 10px 16px; text-decoration: none; border-radius: 8px; margin-bottom: 3px; display: flex; align-items: center; transition: all 0.2s; font-size: 0.95rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-section-label { color: #475569; font-size: 0.68rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 0 16px; margin-bottom: 4px; margin-top: 0; }
        .kpi-card { background: white; border-radius: 16px; padding: 22px 24px; border: 1.5px solid #f1f5f9; box-shadow: 0 2px 10px rgba(0,0,0,0.04); }
        .chart-card { background: white; border-radius: 16px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); height: 100%; }
        .chart-title { font-weight: 700; font-size: 1rem; color: #1e293b; margin-bottom: 20px; }
        .top-owner-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
    </style>
</head>
<body>
<div class="d-flex flex-grow-1 flex-column flex-lg-row">
    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="flex-grow-1 p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-5">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                <i class="bi bi-bar-chart-line fs-3"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0">Reports & Analytics</h2>
                <p class="text-muted mb-0">Platform performance overview</p>
            </div>
        </div>

        <!-- KPI Cards -->
        <div class="row g-4 mb-5">
            <?php
            $kpis = [
                ['Total Revenue', '₹' . number_format($total_revenue), 'bi-currency-rupee', '#10b981', 'From paid bookings'],
                ['Total Bookings', $total_bookings, 'bi-calendar-check', '#4f46e5', 'All time requests'],
                ['Active Users', $total_users, 'bi-people', '#3b82f6', 'Registered tenants'],
                ['Property Owners', $total_owners, 'bi-house-door', '#f59e0b', 'Platform landlords'],
                ['Live Listings', $approved_props, 'bi-houses', '#8b5cf6', 'Approved properties'],
                ['Pending Review', $pending_props, 'bi-clock-history', '#ec4899', 'Awaiting approval'],
            ];
            foreach ($kpis as [$label, $val, $icon, $color, $sub]):
            ?>
            <div class="col-lg-2 col-md-4 col-6">
                <div class="kpi-card text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:50px;height:50px;background:<?= $color ?>18;">
                        <i class="bi <?= $icon ?> fs-4" style="color:<?= $color ?>"></i>
                    </div>
                    <h3 class="fw-bold mb-1" style="font-size:1.5rem;color:<?= $color ?>"><?= $val ?></h3>
                    <div class="fw-semibold text-dark" style="font-size:0.85rem;"><?= $label ?></div>
                    <div class="text-muted" style="font-size:0.75rem;"><?= $sub ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Charts Row 1 -->
        <div class="row g-4 mb-4">
            <!-- Monthly Bookings Chart -->
            <div class="col-lg-8">
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Monthly Bookings & Revenue (Last 6 Months)</div>
                    <?php if (!empty($months)): ?>
                        <canvas id="monthlyChart" height="80"></canvas>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-graph-up fs-1 opacity-25 d-block mb-2"></i>No booking data yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Booking Status Pie -->
            <div class="col-lg-4">
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-pie-chart text-warning me-2"></i>Bookings by Status</div>
                    <?php if (!empty($status_values)): ?>
                        <canvas id="statusChart" height="200"></canvas>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">No data yet.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="row g-4">
            <!-- Properties by Type -->
            <div class="col-lg-5">
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-building text-info me-2"></i>Properties by Type</div>
                    <?php if (!empty($type_data)): ?>
                        <canvas id="typeChart" height="220"></canvas>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">No data yet.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Top Owners -->
            <div class="col-lg-7">
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-trophy text-warning me-2"></i>Top 5 Owner Earnings</div>
                    <?php while ($owner = $top_owners->fetch_assoc()): ?>
                    <div class="top-owner-row">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width:38px;height:38px;">
                                <?= strtoupper(substr($owner['full_name'], 0, 1)) ?>
                            </div>
                            <div>
                                <div class="fw-semibold text-dark"><?= htmlspecialchars($owner['full_name']) ?></div>
                                <div class="small text-muted"><?= $owner['prop_count'] ?> properties</div>
                            </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-success">₹<?= number_format($owner['earnings']) ?></div>
                            <div class="small text-muted">earned</div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const chartDefaults = { font: { family: 'Outfit' } };
Chart.defaults.font.family = 'Outfit';

<?php if (!empty($months)): ?>
// Monthly Chart
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [
            {
                label: 'Bookings',
                data: <?= json_encode($booking_counts) ?>,
                backgroundColor: 'rgba(79,70,229,0.15)',
                borderColor: '#4f46e5',
                borderWidth: 2,
                borderRadius: 8,
                yAxisID: 'y'
            },
            {
                label: 'Revenue (₹)',
                data: <?= json_encode($revenues) ?>,
                type: 'line',
                borderColor: '#10b981',
                backgroundColor: 'rgba(16,185,129,0.08)',
                borderWidth: 2.5,
                pointBackgroundColor: '#10b981',
                pointRadius: 5,
                tension: 0.35,
                fill: true,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        scales: {
            y: { position: 'left', beginAtZero: true, ticks: { stepSize: 1 }, title: { display: true, text: 'Bookings' }},
            y1: { position: 'right', beginAtZero: true, grid: { drawOnChartArea: false }, title: { display: true, text: 'Revenue (₹)' }}
        },
        plugins: { legend: { position: 'top' } }
    }
});
<?php endif; ?>

<?php if (!empty($status_values)): ?>
// Status Pie
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_map('ucfirst', $status_labels)) ?>,
        datasets: [{ data: <?= json_encode($status_values) ?>, backgroundColor: ['#10b981','#f59e0b','#ef4444'], borderWidth: 0, hoverOffset: 8 }]
    },
    options: { cutout: '65%', plugins: { legend: { position: 'bottom' } } }
});
<?php endif; ?>

<?php if (!empty($type_data)): ?>
// Type Bar
new Chart(document.getElementById('typeChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($type_data, 'bhk_type')) ?>,
        datasets: [{
            label: 'Properties',
            data: <?= json_encode(array_column($type_data, 'total')) ?>,
            backgroundColor: ['#4f46e5','#10b981','#f59e0b','#ec4899','#8b5cf6'],
            borderRadius: 8,
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
<?php endif; ?>
</script>
</body>
</html>
