<?php
/**
 * Admin - Site Settings
 */
$pageTitle = 'Site Settings';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCsrf($_POST['csrf_token'] ?? '')) {
        $settings = [
            'about_title', 'about_content', 'about_mission', 'about_vision',
            'contact_address', 'contact_phone', 'contact_email', 'footer_text'
        ];
        foreach ($settings as $key) {
            if (isset($_POST[$key])) {
                updateSetting($pdo, $key, $_POST[$key]);
            }
        }
        setFlash('success', 'Settings updated successfully!');
        redirect(SITE_URL . '/admin/settings.php');
    }
}

// Load current settings
$settingValues = [];
$allSettings = $pdo->query("SELECT * FROM site_settings")->fetchAll();
foreach ($allSettings as $s) { $settingValues[$s['setting_key']] = $s['setting_value']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | <?= SITE_NAME ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="<?= SITE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    <div class="admin-content">
        <button class="btn btn-outline-glass d-lg-none mb-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <div class="admin-header"><h3>Site Settings</h3></div>
        <?php displayFlash(); ?>
        <form method="POST">
            <?= csrfField() ?>
            
            <!-- About Page Settings -->
            <div class="glass-card p-4 mb-4">
                <h5 class="mb-3"><i class="bi bi-info-circle me-2"></i>About Page Settings</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">About Title</label>
                        <input type="text" class="form-control" name="about_title" value="<?= sanitize($settingValues['about_title'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label">About Content</label>
                        <textarea class="form-control" name="about_content" rows="5"><?= sanitize($settingValues['about_content'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mission Statement</label>
                        <textarea class="form-control" name="about_mission" rows="3"><?= sanitize($settingValues['about_mission'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vision Statement</label>
                        <textarea class="form-control" name="about_vision" rows="3"><?= sanitize($settingValues['about_vision'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Contact Settings -->
            <div class="glass-card p-4 mb-4">
                <h5 class="mb-3"><i class="bi bi-telephone me-2"></i>Contact Information</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Address</label>
                        <textarea class="form-control" name="contact_address" rows="2"><?= sanitize($settingValues['contact_address'] ?? '') ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" class="form-control" name="contact_phone" value="<?= sanitize($settingValues['contact_phone'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="contact_email" value="<?= sanitize($settingValues['contact_email'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Footer Settings -->
            <div class="glass-card p-4 mb-4">
                <h5 class="mb-3"><i class="bi bi-layout-text-sidebar me-2"></i>Footer</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Footer Text</label>
                        <input type="text" class="form-control" name="footer_text" value="<?= sanitize($settingValues['footer_text'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="glass-card p-4 mb-4">
                <h5 class="mb-3"><i class="bi bi-cpu me-2"></i>System Information</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--glass-border)!important;">
                            <span class="text-muted">PHP Version</span>
                            <strong><?= phpversion() ?></strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--glass-border)!important;">
                            <span class="text-muted">Server Software</span>
                            <strong><?= sanitize($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') ?></strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--glass-border)!important;">
                            <span class="text-muted">Database</span>
                            <strong>MySQL <?= $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) ?></strong>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--glass-border)!important;">
                            <span class="text-muted">Max Upload Size</span>
                            <strong><?= ini_get('upload_max_filesize') ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-gradient btn-lg"><i class="bi bi-check-lg me-2"></i>Save Settings</button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body></html>
