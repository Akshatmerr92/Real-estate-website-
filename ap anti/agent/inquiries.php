<?php
/**
 * Agent - View Inquiries
 */
$pageTitle = 'My Inquiries';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole(['agent', 'builder']);

$agentId = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT cq.*, p.title AS property_title, p.id AS prop_id 
    FROM contact_queries cq 
    JOIN properties p ON cq.property_id = p.id 
    WHERE p.agent_id = ? 
    ORDER BY cq.created_at DESC");
$stmt->execute([$agentId]);
$inquiries = $stmt->fetchAll();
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
            <a href="<?= SITE_URL ?>/agent/properties.php" class="nav-link"><i class="bi bi-buildings"></i> My Properties</a>
            <a href="<?= SITE_URL ?>/agent/inquiries.php" class="nav-link active"><i class="bi bi-envelope"></i> Inquiries</a>
            <hr style="border-color:var(--glass-border);margin:15px 20px;">
            <a href="<?= SITE_URL ?>" class="nav-link"><i class="bi bi-globe"></i> View Website</a>
            <a href="<?= SITE_URL ?>/auth/profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </div>
    <div class="admin-content">
        <button class="btn btn-outline-glass d-lg-none mb-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <div class="admin-header"><h3>Inquiries on My Properties</h3></div>
        <?php displayFlash(); ?>
        <div class="glass-card p-4">
            <?php if (empty($inquiries)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-envelope fs-1 d-block mb-3" style="color:var(--text-muted)"></i>
                    <h5>No inquiries yet</h5>
                    <p class="text-muted">Inquiries from potential buyers will appear here.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark-custom">
                        <thead><tr><th>#</th><th>From</th><th>Email</th><th>Phone</th><th>Property</th><th>Message</th><th>Date</th></tr></thead>
                        <tbody>
                            <?php foreach ($inquiries as $q): ?>
                            <tr>
                                <td><?= $q['id'] ?></td>
                                <td><strong><?= sanitize($q['name']) ?></strong></td>
                                <td class="small"><a href="mailto:<?= sanitize($q['email']) ?>"><?= sanitize($q['email']) ?></a></td>
                                <td class="small"><?= sanitize($q['phone'] ?? '-') ?></td>
                                <td class="small"><a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $q['prop_id'] ?>" target="_blank"><?= sanitize(truncateText($q['property_title'], 25)) ?></a></td>
                                <td class="small"><?= sanitize(truncateText($q['message'], 60)) ?></td>
                                <td class="small"><?= date('d M Y, h:i A', strtotime($q['created_at'])) ?></td>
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
