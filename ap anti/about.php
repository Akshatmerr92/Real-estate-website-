<?php
/**
 * About Page
 */
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';

$aboutTitle = getSetting($pdo, 'about_title', 'About ' . SITE_NAME);
$aboutContent = getSetting($pdo, 'about_content', '');
$aboutMission = getSetting($pdo, 'about_mission', '');
$aboutVision = getSetting($pdo, 'about_vision', '');

// Stats
$totalProperties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$totalAgents = $pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('agent','builder')")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalCities = $pdo->query("SELECT COUNT(DISTINCT city) FROM properties WHERE city IS NOT NULL AND city != ''")->fetchColumn();
?>

<div class="page-banner">
    <div class="container">
        <h1 class="gradient-text"><?= sanitize($aboutTitle) ?></h1>
        <p>India's most trusted real estate platform</p>
    </div>
</div>

<div class="container section-padding">
    <!-- About Content -->
    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6">
            <h2 class="section-title">Who <span class="gradient-text">We Are</span></h2>
            <div class="section-divider"></div>
            <p class="text-muted" style="line-height:1.9;"><?= nl2br(sanitize($aboutContent)) ?></p>
        </div>
        <div class="col-lg-6">
            <div class="row g-3">
                <div class="col-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalProperties ?>+</div>
                        <div class="stat-label">Properties Listed</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalUsers ?>+</div>
                        <div class="stat-label">Happy Clients</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalAgents ?>+</div>
                        <div class="stat-label">Expert Agents</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-card">
                        <div class="stat-number"><?= $totalCities ?>+</div>
                        <div class="stat-label">Cities</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="row g-4 mb-5">
        <?php if (!empty($aboutMission)): ?>
        <div class="col-md-6">
            <div class="detail-info-card h-100">
                <h5><i class="bi bi-bullseye me-2" style="color:var(--primary-light)"></i>Our Mission</h5>
                <p class="text-muted mb-0"><?= nl2br(sanitize($aboutMission)) ?></p>
            </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($aboutVision)): ?>
        <div class="col-md-6">
            <div class="detail-info-card h-100">
                <h5><i class="bi bi-eye me-2" style="color:var(--secondary)"></i>Our Vision</h5>
                <p class="text-muted mb-0"><?= nl2br(sanitize($aboutVision)) ?></p>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Why Choose Us -->
    <div class="text-center mb-5">
        <h2 class="section-title">Why Choose <span class="gradient-text"><?= SITE_NAME ?></span></h2>
        <div class="section-divider center"></div>
    </div>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="bi bi-shield-check fs-1 d-block mb-3" style="color:var(--primary-light)"></i>
                <h5>Verified Listings</h5>
                <p class="text-muted small">Every property is verified by our team ensuring complete transparency and trust.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="bi bi-people fs-1 d-block mb-3" style="color:var(--secondary)"></i>
                <h5>Expert Agents</h5>
                <p class="text-muted small">Our certified agents have deep market knowledge to guide you through every step.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="bi bi-graph-up-arrow fs-1 d-block mb-3" style="color:var(--accent)"></i>
                <h5>Best Market Price</h5>
                <p class="text-muted small">Get the best deals with our market analytics and price comparison tools.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
