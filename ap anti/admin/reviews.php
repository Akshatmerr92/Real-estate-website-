<?php
/**
 * Admin - Manage Reviews
 */
$pageTitle = 'Manage Reviews';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

if (isset($_GET['approve'])) {
    $pdo->prepare("UPDATE testimonials SET approved = 1 WHERE id = ?")->execute([intval($_GET['approve'])]);
    setFlash('success', 'Testimonial approved.');
    redirect(SITE_URL . '/admin/reviews.php');
}
if (isset($_GET['reject'])) {
    $pdo->prepare("UPDATE testimonials SET approved = 0 WHERE id = ?")->execute([intval($_GET['reject'])]);
    setFlash('success', 'Review rejected.');
    redirect(SITE_URL . '/admin/reviews.php');
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM testimonials WHERE id = ?")->execute([intval($_GET['delete'])]);
    setFlash('success', 'Review deleted.');
    redirect(SITE_URL . '/admin/reviews.php');
}

$testimonials = $pdo->query("SELECT * FROM testimonials ORDER BY created_at DESC")->fetchAll();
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
        <div class="admin-header"><h3>Manage Reviews</h3></div>
        <?php displayFlash(); ?>
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table table-dark-custom">
                    <thead><tr><th>#</th><th>Name / Phone</th><th>Message</th><th>Rating</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($testimonials as $t): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><strong><?= sanitize($t['name']) ?></strong><br>
                                <small class="text-muted"><?= sanitize($t['phone'] ?? 'No Phone') ?></small><br>
                                <small class="text-info"><?= sanitize($t['designation'] ?? '') ?></small>
                            </td>
                            <td><?= sanitize(truncateText($t['message'], 80)) ?></td>
                            <td><span style="color:#ffd700;"><?php for($i=0;$i<$t['rating'];$i++) echo '★'; ?></span></td>
                            <td><span class="badge bg-<?= $t['approved'] ? 'success' : 'warning' ?>"><?= $t['approved'] ? 'Approved' : 'Pending' ?></span></td>
                            <td class="small"><?= date('d M Y', strtotime($t['created_at'])) ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if (!$t['approved']): ?>
                                        <a href="?approve=<?= $t['id'] ?>" class="btn btn-sm btn-outline-glass" title="Approve"><i class="bi bi-check-lg"></i></a>
                                    <?php else: ?>
                                        <a href="?reject=<?= $t['id'] ?>" class="btn btn-sm btn-outline-glass" title="Reject"><i class="bi bi-x-lg"></i></a>
                                    <?php endif; ?>
                                    <a href="?delete=<?= $t['id'] ?>" class="btn btn-sm btn-outline-glass" title="Delete" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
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
</body></html>
