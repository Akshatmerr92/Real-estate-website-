<?php
/**
 * Agent - My Properties
 */
$pageTitle = 'My Properties';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole(['agent', 'builder']);

$agentId = $_SESSION['user_id'];

// Delete (own properties only)
if (isset($_GET['delete'])) {
    $propId = intval($_GET['delete']);
    $check = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND agent_id = ?");
    $check->execute([$propId, $agentId]);
    if ($check->fetch()) {
        $imgs = getPropertyImages($pdo, $propId);
        foreach ($imgs as $img) { $path = UPLOAD_DIR . $img['image_path']; if (file_exists($path)) unlink($path); }
        $pdo->prepare("DELETE FROM properties WHERE id = ? AND agent_id = ?")->execute([$propId, $agentId]);
        setFlash('success', 'Property deleted.');
    }
    redirect(SITE_URL . '/agent/properties.php');
}

$stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM properties p LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 WHERE p.agent_id = ? ORDER BY p.created_at DESC");
$stmt->execute([$agentId]);
$properties = $stmt->fetchAll();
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
    <div class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand"><h4><i class="bi bi-house-heart-fill me-2"></i><?= SITE_NAME ?></h4><small class="text-muted"><?= ucfirst($_SESSION['user_role']) ?> Panel</small></div>
        <nav class="mt-3">
            <a href="<?= SITE_URL ?>/agent/" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/agent/properties.php" class="nav-link active"><i class="bi bi-buildings"></i> My Properties</a>
            <a href="<?= SITE_URL ?>/agent/inquiries.php" class="nav-link"><i class="bi bi-envelope"></i> Inquiries</a>
            <hr style="border-color:var(--glass-border);margin:15px 20px;">
            <a href="<?= SITE_URL ?>" class="nav-link"><i class="bi bi-globe"></i> View Website</a>
            <a href="<?= SITE_URL ?>/auth/profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </div>
    <div class="admin-content">
        <button class="btn btn-outline-glass d-lg-none mb-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <div class="admin-header">
            <h3>My Properties</h3>
            <a href="<?= SITE_URL ?>/agent/property_add.php" class="btn btn-gradient"><i class="bi bi-plus-lg me-2"></i>Add Property</a>
        </div>
        <?php displayFlash(); ?>
        <div class="glass-card p-4">
            <?php if (empty($properties)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-buildings fs-1 d-block mb-3" style="color:var(--text-muted)"></i>
                    <h5>No properties yet</h5>
                    <a href="<?= SITE_URL ?>/agent/property_add.php" class="btn btn-gradient mt-2">Add Your First Property</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead><tr><th>Image</th><th>Title</th><th>Price</th><th>Type</th><th>Status</th><th>Views</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($properties as $prop): ?>
                            <tr>
                                <td><img src="<?= getPropertyImageUrl($prop['image_path']) ?>" style="width:60px;height:45px;object-fit:cover;border-radius:6px;"></td>
                                <td><strong><?= sanitize(truncateText($prop['title'], 30)) ?></strong></td>
                                <td class="gradient-text fw-bold" style="white-space:nowrap;"><?= formatPrice($prop['price']) ?></td>
                                <td class="small"><?= $prop['property_type'] ?></td>
                                <td><span class="badge <?= $prop['status'] === 'Available' ? 'badge-available' : ($prop['status'] === 'Sold' ? 'badge-sold' : 'badge-construction') ?>"><?= $prop['status'] ?></span></td>
                                <td><?= $prop['views'] ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-glass" target="_blank"><i class="bi bi-eye"></i></a>
                                        <a href="<?= SITE_URL ?>/agent/property_edit.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-glass"><i class="bi bi-pencil"></i></a>
                                        <a href="?delete=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-glass" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body></html>
