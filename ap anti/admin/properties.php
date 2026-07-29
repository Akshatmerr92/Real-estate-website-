<?php
/**
 * Admin - Manage Properties
 */
$pageTitle = 'Manage Properties';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

// Handle delete
if (isset($_GET['delete'])) {
    $propId = intval($_GET['delete']);
    // Delete images files
    $imgs = getPropertyImages($pdo, $propId);
    foreach ($imgs as $img) {
        $path = UPLOAD_DIR . $img['image_path'];
        if (file_exists($path)) unlink($path);
    }
    $pdo->prepare("DELETE FROM properties WHERE id = ?")->execute([$propId]);
    setFlash('success', 'Property deleted.');
    redirect(SITE_URL . '/admin/properties.php');
}

// Handle featured toggle
if (isset($_GET['toggle_featured'])) {
    $propId = intval($_GET['toggle_featured']);
    $pdo->prepare("UPDATE properties SET featured = NOT featured WHERE id = ?")->execute([$propId]);
    setFlash('success', 'Featured status updated.');
    redirect(SITE_URL . '/admin/properties.php');
}

$stmt = $pdo->query("SELECT p.*, u.name AS agent_name, pi.image_path FROM properties p LEFT JOIN users u ON p.agent_id = u.id LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 ORDER BY p.created_at DESC");
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            <div class="admin-header">
                <h3>Manage Properties</h3>
                <a href="<?= SITE_URL ?>/admin/property_add.php" class="btn btn-gradient"><i class="bi bi-plus-lg me-2"></i>Add Property</a>
            </div>
            <?php displayFlash(); ?>
            <div class="glass-card p-4">
                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead>
                            <tr><th>Image</th><th>Title</th><th>Type</th><th>Price</th><th>Location</th><th>Agent</th><th>Status</th><th>Featured</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($properties as $prop): ?>
                            <tr>
                                <td><img src="<?= getPropertyImageUrl($prop['image_path']) ?>" style="width:60px;height:45px;object-fit:cover;border-radius:6px;" alt=""></td>
                                <td><strong><?= sanitize(truncateText($prop['title'], 25)) ?></strong></td>
                                <td><span class="small"><?= $prop['property_type'] ?></span></td>
                                <td class="fw-bold" style="white-space:nowrap;"><?= formatPrice($prop['price']) ?></td>
                                <td class="small"><?= sanitize(truncateText($prop['location'], 20)) ?></td>
                                <td class="small"><?= sanitize($prop['agent_name'] ?? 'N/A') ?></td>
                                <td><span class="badge <?= $prop['status'] === 'Available' ? 'badge-available' : ($prop['status'] === 'Sold' ? 'badge-sold' : 'badge-construction') ?>"><?= $prop['status'] ?></span></td>
                                <td>
                                    <a href="?toggle_featured=<?= $prop['id'] ?>" class="btn btn-sm" style="color:<?= $prop['featured'] ? '#ffd700' : 'var(--text-muted)' ?>" title="Toggle Featured">
                                        <i class="bi bi-star<?= $prop['featured'] ? '-fill' : '' ?>"></i>
                                    </a>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-glass" title="View" target="_blank"><i class="bi bi-eye"></i></a>
                                        <a href="<?= SITE_URL ?>/admin/property_edit.php?id=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-glass" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <a href="?delete=<?= $prop['id'] ?>" class="btn btn-sm btn-outline-glass" title="Delete" onclick="return confirm('Delete this property?')"><i class="bi bi-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
