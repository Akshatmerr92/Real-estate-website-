<?php
/**
 * Agent/Builder Dashboard
 */
$pageTitle = 'My Dashboard';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole(['agent', 'builder']);

$agentId = $_SESSION['user_id'];
$totalProperties = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE agent_id = ?");
$totalProperties->execute([$agentId]);
$totalProperties = $totalProperties->fetchColumn();

$availableProperties = $pdo->prepare("SELECT COUNT(*) FROM properties WHERE agent_id = ? AND status = 'Available'");
$availableProperties->execute([$agentId]);
$availableProperties = $availableProperties->fetchColumn();

$totalInquiries = $pdo->prepare("SELECT COUNT(*) FROM contact_queries cq JOIN properties p ON cq.property_id = p.id WHERE p.agent_id = ?");
$totalInquiries->execute([$agentId]);
$totalInquiries = $totalInquiries->fetchColumn();

$totalViews = $pdo->prepare("SELECT COALESCE(SUM(views),0) FROM properties WHERE agent_id = ?");
$totalViews->execute([$agentId]);
$totalViews = $totalViews->fetchColumn();

// Recent inquiries
$stmt = $pdo->prepare("SELECT cq.*, p.title AS property_title FROM contact_queries cq JOIN properties p ON cq.property_id = p.id WHERE p.agent_id = ? ORDER BY cq.created_at DESC LIMIT 5");
$stmt->execute([$agentId]);
$recentInquiries = $stmt->fetchAll();

// Recent properties
$stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM properties p LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 WHERE p.agent_id = ? ORDER BY p.created_at DESC LIMIT 5");
$stmt->execute([$agentId]);
$recentProperties = $stmt->fetchAll();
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
    <!-- Agent Sidebar -->
    <div class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-house-heart-fill me-2"></i><?= SITE_NAME ?></h4>
            <small class="text-muted"><?= ucfirst($_SESSION['user_role']) ?> Panel</small>
        </div>
        <nav class="mt-3">
            <a href="<?= SITE_URL ?>/agent/" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="<?= SITE_URL ?>/agent/properties.php" class="nav-link <?= in_array(basename($_SERVER['PHP_SELF']), ['properties.php','property_add.php','property_edit.php']) ? 'active' : '' ?>"><i class="bi bi-buildings"></i> My Properties</a>
            <a href="<?= SITE_URL ?>/agent/inquiries.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'inquiries.php' ? 'active' : '' ?>"><i class="bi bi-envelope"></i> Inquiries</a>
            <hr style="border-color:var(--glass-border);margin:15px 20px;">
            <a href="<?= SITE_URL ?>" class="nav-link"><i class="bi bi-globe"></i> View Website</a>
            <a href="<?= SITE_URL ?>/auth/profile.php" class="nav-link"><i class="bi bi-person"></i> My Profile</a>
            <a href="<?= SITE_URL ?>/auth/logout.php" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>
    </div>

    <div class="admin-content">
        <button class="btn btn-outline-glass d-lg-none mb-3" id="sidebarToggle"><i class="bi bi-list"></i></button>
        <div class="admin-header">
            <div>
                <h3>Dashboard</h3>
                <p class="text-muted mb-0">Welcome, <?= sanitize($_SESSION['user_name']) ?>!</p>
            </div>
            <a href="<?= SITE_URL ?>/agent/property_add.php" class="btn btn-gradient"><i class="bi bi-plus-lg me-2"></i>Add Property</a>
        </div>

        <?php displayFlash(); ?>

        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-6">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between">
                        <div><h3 style="color:var(--primary-light)"><?= $totalProperties ?></h3><p>My Properties</p></div>
                        <div class="stat-icon" style="background:rgba(108,92,231,0.15);color:var(--primary-light);"><i class="bi bi-buildings"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between">
                        <div><h3 style="color:var(--secondary)"><?= $availableProperties ?></h3><p>Available</p></div>
                        <div class="stat-icon" style="background:rgba(0,206,201,0.15);color:var(--secondary);"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between">
                        <div><h3 style="color:var(--accent)"><?= $totalInquiries ?></h3><p>Inquiries</p></div>
                        <div class="stat-icon" style="background:rgba(253,121,168,0.15);color:var(--accent);"><i class="bi bi-envelope"></i></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="admin-stat-card">
                    <div class="d-flex justify-content-between">
                        <div><h3 style="color:#ffd700"><?= $totalViews ?></h3><p>Total Views</p></div>
                        <div class="stat-icon" style="background:rgba(255,215,0,0.15);color:#ffd700;"><i class="bi bi-eye"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="glass-card p-4">
                    <h5 class="mb-3">Recent Properties</h5>
                    <div class="table-responsive">
                        <table class="table table-dark-custom mb-0">
                            <thead><tr><th>Title</th><th>Price</th><th>Status</th><th>Views</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentProperties as $prop): ?>
                                <tr>
                                    <td><?= sanitize(truncateText($prop['title'], 30)) ?></td>
                                    <td class="gradient-text fw-bold"><?= formatPrice($prop['price']) ?></td>
                                    <td><span class="badge <?= $prop['status'] === 'Available' ? 'badge-available' : ($prop['status'] === 'Sold' ? 'badge-sold' : 'badge-construction') ?>"><?= $prop['status'] ?></span></td>
                                    <td><?= $prop['views'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="glass-card p-4">
                    <h5 class="mb-3">Recent Inquiries</h5>
                    <?php if (empty($recentInquiries)): ?>
                        <p class="text-muted">No inquiries yet.</p>
                    <?php else: ?>
                        <?php foreach ($recentInquiries as $q): ?>
                        <div class="p-2 mb-2 rounded" style="background:rgba(108,92,231,0.05);border:1px solid var(--glass-border);">
                            <strong class="small"><?= sanitize($q['name']) ?></strong>
                            <small class="text-muted d-block">Re: <?= sanitize(truncateText($q['property_title'], 25)) ?></small>
                            <small class="text-muted"><?= sanitize(truncateText($q['message'], 50)) ?></small>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body></html>
