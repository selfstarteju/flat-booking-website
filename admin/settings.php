<?php
require_once '../includes/config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all settings into an array
$settings_result = $conn->query("SELECT setting_key, setting_value FROM site_settings");
$settings = [];
while ($row = $settings_result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$msg = '';

// Handle Settings Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'site_name', 'site_tagline', 'contact_email', 'contact_phone',
        'contact_address', 'facebook_url', 'instagram_url', 'twitter_url',
        'linkedin_url', 'maintenance_mode', 'allow_registration',
        'max_images_per_property', 'currency_symbol', 'footer_text',
        'primary_color', 'secondary_color', 'accent_color'
    ];

    $stmt = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) 
                            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");

    foreach ($fields as $field) {
        $val = isset($_POST[$field]) ? sanitize($_POST[$field]) : '0';
        $stmt->bind_param("ss", $field, $val);
        $stmt->execute();
    }
    $msg = 'success';

    // Re-fetch settings
    $settings_result = $conn->query("SELECT setting_key, setting_value FROM site_settings");
    $settings = [];
    while ($row = $settings_result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

function s($key) { global $settings; return htmlspecialchars($settings[$key] ?? ''); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site Settings - Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f1f5f9; display: flex; min-height: 100vh; font-family: 'Outfit', sans-serif; }
        .sidebar { background: #1e293b; color: white; min-height: 100vh; position: sticky; top: 0; }
        .sidebar-link { color: #94a3b8; padding: 10px 16px; text-decoration: none; border-radius: 8px; margin-bottom: 3px; display: flex; align-items: center; transition: all 0.2s; font-size: 0.95rem; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); color: white; }
        .sidebar-section-label { color: #475569; font-size: 0.68rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 0 16px; margin-bottom: 4px; margin-top: 0; }
        .section-card { background: white; border-radius: 16px; padding: 28px; margin-bottom: 24px; border: 1px solid #f1f5f9; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .section-title { font-size: 1rem; font-weight: 700; color: #1e293b; border-bottom: 2px solid #f1f5f9; padding-bottom: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .form-control, .form-select { border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 10px 14px; font-size: 0.95rem; transition: all 0.2s; }
        .form-control:focus, .form-select:focus { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.12); }
        .save-btn { background: linear-gradient(135deg, #4f46e5, #7c3aed); color: white; border: none; border-radius: 12px; padding: 12px 40px; font-weight: 600; font-size: 1rem; transition: all 0.2s; }
        .save-btn:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(79,70,229,0.35); }
        .toggle-label { cursor: pointer; display: flex; align-items: center; gap: 12px; }
        .form-check-input { width: 45px; height: 24px; cursor: pointer; }
    </style>
</head>
<body>

<div class="d-flex flex-grow-1 flex-column flex-lg-row">
    <?php include 'includes/admin_sidebar.php'; ?>

    <div class="flex-grow-1 p-4 p-md-5">
        <div class="d-flex align-items-center gap-3 mb-5">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                <i class="bi bi-gear-wide-connected fs-3"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0">Website Settings</h2>
                <p class="text-muted mb-0">Manage your platform's global configuration</p>
            </div>
        </div>

        <?php if ($msg === 'success'): ?>
            <div class="alert alert-success d-flex align-items-center gap-2 rounded-3 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <strong>Settings saved successfully!</strong> Changes are now live on the website.
            </div>
        <?php endif; ?>

        <form action="" method="POST">
        <div class="row g-4">

            <!-- General Settings -->
            <div class="col-lg-8">
                <div class="section-card">
                    <div class="section-title"><i class="bi bi-info-circle text-primary"></i> General Information</div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Site Name</label>
                            <input type="text" name="site_name" class="form-control" value="<?= s('site_name') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Tagline</label>
                            <input type="text" name="site_tagline" class="form-control" value="<?= s('site_tagline') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Contact Email</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 bg-light rounded-start-3"><i class="bi bi-envelope text-primary"></i></span>
                                <input type="email" name="contact_email" class="form-control border-start-0" value="<?= s('contact_email') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Contact Phone</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 bg-light rounded-start-3"><i class="bi bi-telephone text-success"></i></span>
                                <input type="text" name="contact_phone" class="form-control border-start-0" value="<?= s('contact_phone') ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Office Address</label>
                            <input type="text" name="contact_address" class="form-control" value="<?= s('contact_address') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Currency Symbol</label>
                            <input type="text" name="currency_symbol" class="form-control" value="<?= s('currency_symbol') ?>" style="max-width: 100px;">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Max Images / Property</label>
                            <input type="number" name="max_images_per_property" class="form-control" value="<?= s('max_images_per_property') ?>" min="1" max="20" style="max-width: 120px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Footer Text</label>
                            <textarea name="footer_text" class="form-control" rows="2"><?= s('footer_text') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Theme Settings -->
                <div class="section-card">
                    <div class="section-title"><i class="bi bi-palette text-primary"></i> Theme & Aesthetics</div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Primary Theme Color</label>
                            <div class="d-flex align-items-center gap-3">
                                <input type="color" name="primary_color" class="form-control form-control-color border-2" value="<?= s('primary_color') ?: '#6366f1' ?>" title="Choose primary color">
                                <span class="text-muted small fw-mono"><?= s('primary_color') ?: '#6366f1' ?></span>
                            </div>
                            <small class="text-muted d-block mt-1">Main buttons, navigation highlights, and brand identity.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Secondary Accent</label>
                            <div class="d-flex align-items-center gap-3">
                                <input type="color" name="secondary_color" class="form-control form-control-color border-2" value="<?= s('secondary_color') ?: '#06b6d4' ?>" title="Choose secondary color">
                                <span class="text-muted small fw-mono"><?= s('secondary_color') ?: '#06b6d4' ?></span>
                            </div>
                            <small class="text-muted d-block mt-1">Secondary icons, gradients, and secondary CTA elements.</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted small text-uppercase">Alerts & Accents</label>
                            <div class="d-flex align-items-center gap-3">
                                <input type="color" name="accent_color" class="form-control form-control-color border-2" value="<?= s('accent_color') ?: '#fbbf24' ?>" title="Choose accent color">
                                <span class="text-muted small fw-mono"><?= s('accent_color') ?: '#fbbf24' ?></span>
                            </div>
                            <small class="text-muted d-block mt-1">Warning badges, rating stars, and special highlights.</small>
                        </div>
                    </div>
                </div>

                <!-- Social Media -->
                <div class="section-card">
                    <div class="section-title"><i class="bi bi-share text-info"></i> Social Media Links</div>
                    <div class="row g-3">
                        <?php
                        $socials = [
                            'facebook_url'  => ['Facebook', 'bi-facebook', '#2563eb'],
                            'instagram_url' => ['Instagram', 'bi-instagram', '#db2777'],
                            'twitter_url'   => ['Twitter (X)', 'bi-twitter-x', '#1e293b'],
                            'linkedin_url'  => ['LinkedIn', 'bi-linkedin', '#1d4ed8'],
                        ];
                        foreach ($socials as $key => [$label, $icon, $color]): ?>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase"><?= $label ?></label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0 bg-light rounded-start-3" style="color:<?= $color ?>"><i class="bi <?= $icon ?>"></i></span>
                                <input type="url" name="<?= $key ?>" class="form-control border-start-0" value="<?= s($key) ?>" placeholder="https://...">
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Platform Controls -->
            <div class="col-lg-4">
                <div class="section-card">
                    <div class="section-title"><i class="bi bi-toggle-on text-warning"></i> Platform Controls</div>
                    
                    <div class="d-flex flex-column gap-4">
                        <!-- Maintenance Mode -->
                        <div class="p-3 rounded-3 border <?= ($settings['maintenance_mode'] ?? '0') == '1' ? 'border-danger bg-danger bg-opacity-5' : 'bg-light' ?>">
                            <label class="toggle-label form-check form-switch d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold <?= ($settings['maintenance_mode'] ?? '0') == '1' ? 'text-danger' : 'text-dark' ?>">
                                        <i class="bi bi-tools me-1"></i> Maintenance Mode
                                    </div>
                                    <small class="text-muted">Site will show maintenance page to visitors</small>
                                </div>
                                <input class="form-check-input ms-3" type="checkbox" name="maintenance_mode" value="1" 
                                    <?= ($settings['maintenance_mode'] ?? '0') == '1' ? 'checked' : '' ?>>
                            </label>
                        </div>

                        <!-- Allow Registration -->
                        <div class="p-3 rounded-3 border bg-light">
                            <label class="toggle-label form-check form-switch d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold text-dark"><i class="bi bi-person-plus me-1"></i> Allow Registration</div>
                                    <small class="text-muted">Enable or disable new user sign-ups</small>
                                </div>
                                <input class="form-check-input ms-3" type="checkbox" name="allow_registration" value="1"
                                    <?= ($settings['allow_registration'] ?? '1') == '1' ? 'checked' : '' ?>>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats Summary -->
                <div class="section-card">
                    <div class="section-title"><i class="bi bi-database text-success"></i> Database Snapshot</div>
                    <?php
                    $snap = [
                        ['Users', "SELECT COUNT(*) FROM users", 'bi-people', '#4f46e5'],
                        ['Properties', "SELECT COUNT(*) FROM properties WHERE status = 'approved'", 'bi-houses', '#10b981'],
                        ['Bookings', "SELECT COUNT(*) FROM bookings", 'bi-calendar-check', '#f59e0b'],
                        ['Messages', "SELECT COUNT(*) FROM contact_messages WHERE is_read = 0", 'bi-envelope', '#ec4899'],
                    ];
                    foreach ($snap as [$label, $q, $ico, $col]): 
                        $val = $conn->query($q)->fetch_row()[0];
                    ?>
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <span class="text-muted small"><i class="bi <?= $ico ?> me-2" style="color:<?= $col ?>"></i><?= $label ?></span>
                        <span class="fw-bold text-dark"><?= $val ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="mt-2 d-flex gap-3">
            <button type="submit" class="save-btn">
                <i class="bi bi-check2-circle me-2"></i>Save All Settings
            </button>
            <a href="dashboard.php" class="btn btn-light border rounded-3 px-4">Cancel</a>
        </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('input[type="color"]').forEach(picker => {
        picker.addEventListener('input', function() {
            this.nextElementSibling.innerText = this.value.toUpperCase();
        });
    });
</script>
</body>
</html>
