<?php
/**
 * Admin - Contact Queries
 */
$pageTitle = 'Contact Queries';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

if (isset($_GET['mark_read'])) {
    $pdo->prepare("UPDATE contact_queries SET is_read = 1 WHERE id = ?")->execute([intval($_GET['mark_read'])]);
    redirect(SITE_URL . '/admin/contacts.php');
}
if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contact_queries WHERE id = ?")->execute([intval($_GET['delete'])]);
    setFlash('success', 'Query deleted.');
    redirect(SITE_URL . '/admin/contacts.php');
}

$queries = $pdo->query("SELECT cq.*, p.title AS property_title FROM contact_queries cq LEFT JOIN properties p ON cq.property_id = p.id ORDER BY cq.is_read ASC, cq.created_at DESC")->fetchAll();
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
        <div class="admin-header"><h3>Contact Queries</h3></div>
        <?php displayFlash(); ?>
        <div class="glass-card p-4">
            <div class="table-responsive">
                <table class="table table-dark-custom">
                    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Message</th><th>Property</th><th>Date</th><th>Actions</th></tr></thead>
                    <tbody>
                        <?php foreach ($queries as $q): ?>
                        <tr style="<?= !$q['is_read'] ? 'background:rgba(108,92,231,0.05);' : '' ?>">
                            <td><?= $q['id'] ?> <?= !$q['is_read'] ? '<span class="badge bg-primary">New</span>' : '' ?></td>
                            <td><strong><?= sanitize($q['name']) ?></strong></td>
                            <td class="small"><?= sanitize($q['email']) ?></td>
                            <td class="small"><?= sanitize($q['phone'] ?? '-') ?></td>
                            <td class="small"><?= sanitize($q['subject'] ?? '-') ?></td>
                            <td class="small"><?= sanitize(truncateText($q['message'], 60)) ?></td>
                            <td class="small"><?= $q['property_title'] ? '<a href="' . SITE_URL . '/properties/detail.php?id=' . $q['property_id'] . '" target="_blank">' . sanitize(truncateText($q['property_title'], 20)) . '</a>' : '-' ?></td>
                            <td class="small"><?= date('d M Y', strtotime($q['created_at'])) ?></td>
                            <td>
                                <div class="d-flex gap-1">
                                    <?php if (!$q['is_read']): ?>
                                        <a href="?mark_read=<?= $q['id'] ?>" class="btn btn-sm btn-outline-glass" title="Mark Read"><i class="bi bi-check"></i></a>
                                    <?php endif; ?>
                                    <a href="<?= SITE_URL ?>/admin/send_sms.php?phone=<?= urlencode($q['phone']) ?>&name=<?= urlencode($q['name']) ?>" class="btn btn-sm btn-outline-glass" title="Send SMS"><i class="bi bi-chat-left-dots"></i></a>
                                    <a href="?delete=<?= $q['id'] ?>" class="btn btn-sm btn-outline-glass" title="Delete" onclick="return confirm('Delete?')"><i class="bi bi-trash"></i></a>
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
