<?php
/**
 * Admin Dashboard
 */
$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

// Stats
$totalProperties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$availableProperties = $pdo->query("SELECT COUNT(*) FROM properties WHERE status='Available'")->fetchColumn();
$soldProperties = $pdo->query("SELECT COUNT(*) FROM properties WHERE status='Sold'")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAgents = $pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('agent','builder')")->fetchColumn();
$totalQueries = $pdo->query("SELECT COUNT(*) FROM contact_queries")->fetchColumn();
$unreadQueries = $pdo->query("SELECT COUNT(*) FROM contact_queries WHERE is_read=0")->fetchColumn();
$pendingTestimonials = $pdo->query("SELECT COUNT(*) FROM testimonials WHERE approved=0")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(price),0) FROM properties WHERE status='Sold'")->fetchColumn();

// Recent properties
$recentProperties = $pdo->query("SELECT p.*, u.name AS agent_name FROM properties p LEFT JOIN users u ON p.agent_id = u.id ORDER BY p.created_at DESC LIMIT 5")->fetchAll();

// Recent queries
$recentQueries = $pdo->query("SELECT * FROM contact_queries ORDER BY created_at DESC LIMIT 5")->fetchAll();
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
                <div>
                    <h3>Dashboard</h3>
                    <p class="text-muted mb-0">Welcome back, <?= sanitize($_SESSION['user_name']) ?>!</p>
                </div>
                <div>
                    <span class="text-muted small"><?= date('d M Y, h:i A') ?></span>
                </div>
            </div>

            <?php displayFlash(); ?>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 style="color:var(--primary-light)"><?= $totalProperties ?></h3>
                                <p>Total Properties</p>
                            </div>
                            <div class="stat-icon" style="background:rgba(108,92,231,0.15);color:var(--primary-light);">
                                <i class="bi bi-buildings"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 style="color:var(--secondary)"><?= $totalUsers ?></h3>
                                <p>Total Users</p>
                            </div>
                            <div class="stat-icon" style="background:rgba(0,206,201,0.15);color:var(--secondary);">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 style="color:var(--accent)"><?= $unreadQueries ?></h3>
                                <p>Unread Queries</p>
                            </div>
                            <div class="stat-icon" style="background:rgba(253,121,168,0.15);color:var(--accent);">
                                <i class="bi bi-envelope-exclamation"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="admin-stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3 style="color:#ffd700"><?= formatPrice($totalRevenue) ?></h3>
                                <p>Sold Value</p>
                            </div>
                            <div class="stat-icon" style="background:rgba(255,215,0,0.15);color:#ffd700;">
                                <i class="bi bi-currency-rupee"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="glass-card p-3 text-center">
                        <span class="text-muted small">Available</span>
                        <h5 class="mb-0" style="color:var(--secondary)"><?= $availableProperties ?></h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-3 text-center">
                        <span class="text-muted small">Sold</span>
                        <h5 class="mb-0" style="color:#ff6b6b"><?= $soldProperties ?></h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-3 text-center">
                        <span class="text-muted small">Agents</span>
                        <h5 class="mb-0" style="color:var(--primary-light)"><?= $totalAgents ?></h5>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="glass-card p-3 text-center">
                        <span class="text-muted small">Pending Reviews</span>
                        <h5 class="mb-0" style="color:var(--accent)"><?= $pendingTestimonials ?></h5>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Recent Properties -->
                <div class="col-lg-7">
                    <div class="glass-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Recent Properties</h5>
                            <a href="<?= SITE_URL ?>/admin/properties.php" class="btn btn-sm btn-outline-glass">View All</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-dark-custom mb-0">
                                <thead>
                                    <tr><th>Title</th><th>Price</th><th>Agent</th><th>Status</th></tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentProperties as $prop): ?>
                                    <tr>
                                        <td><?= sanitize(truncateText($prop['title'], 30)) ?></td>
                                        <td class="gradient-text fw-bold"><?= formatPrice($prop['price']) ?></td>
                                        <td><?= sanitize($prop['agent_name'] ?? 'N/A') ?></td>
                                        <td><span class="badge <?= $prop['status'] === 'Available' ? 'badge-available' : ($prop['status'] === 'Sold' ? 'badge-sold' : 'badge-construction') ?>"><?= $prop['status'] ?></span></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Queries -->
                <div class="col-lg-5">
                    <div class="glass-card p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">Recent Inquiries</h5>
                            <a href="<?= SITE_URL ?>/admin/contacts.php" class="btn btn-sm btn-outline-glass">View All</a>
                        </div>
                        <?php foreach ($recentQueries as $q): ?>
                        <div class="d-flex gap-3 p-2 mb-2 rounded" style="background:rgba(108,92,231,0.05);border:1px solid var(--glass-border);">
                            <div>
                                <strong class="small"><?= sanitize($q['name']) ?></strong>
                                <p class="text-muted small mb-0"><?= sanitize(truncateText($q['message'], 60)) ?></p>
                                <small class="text-muted"><?= date('d M, h:i A', strtotime($q['created_at'])) ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
