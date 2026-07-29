<?php
/**
 * Property Detail Page
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: " . SITE_URL . "/properties/listing.php"); exit(); }

// Fetch property
$stmt = $pdo->prepare("SELECT p.*, u.name AS agent_name, u.email AS agent_email, u.phone AS agent_phone, u.company AS agent_company, u.bio AS agent_bio, u.role AS agent_role, u.avatar AS agent_avatar
    FROM properties p LEFT JOIN users u ON p.agent_id = u.id WHERE p.id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) { header("Location: " . SITE_URL . "/properties/listing.php"); exit(); }

// Increment views
$pdo->prepare("UPDATE properties SET views = views + 1 WHERE id = ?")->execute([$id]);

// Fetch images
$images = getPropertyImages($pdo, $id);

// Fetch similar properties
$stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM properties p LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 
    WHERE p.id != ? AND p.property_type = ? AND p.status = 'Available' ORDER BY RAND() LIMIT 3");
$stmt->execute([$id, $property['property_type']]);
$similarProperties = $stmt->fetchAll();

$pageTitle = $property['title'];
$amenities = !empty($property['amenities']) ? explode(',', $property['amenities']) : [];

// Handle inquiry form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_inquiry'])) {
    if (verifyCsrf($_POST['csrf_token'] ?? '')) {
        $name = sanitize($_POST['inquiry_name'] ?? '');
        $email = sanitize($_POST['inquiry_email'] ?? '');
        $phone = sanitize($_POST['inquiry_phone'] ?? '');
        $message = sanitize($_POST['inquiry_message'] ?? '');

        if (!empty($name) && !empty($email) && !empty($message)) {
            $stmt = $pdo->prepare("INSERT INTO contact_queries (name, email, phone, subject, message, property_id) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, 'Inquiry: ' . $property['title'], $message, $id]);
            setFlash('success', 'Your inquiry has been sent successfully!');
            redirect(SITE_URL . '/properties/detail.php?id=' . $id);
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<!-- Breadcrumb -->
<div class="container mt-3">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= SITE_URL ?>/properties/listing.php">Properties</a></li>
            <li class="breadcrumb-item active"><?= sanitize($property['title']) ?></li>
        </ol>
    </nav>
</div>

<div class="container section-padding" style="padding-top:20px;">
    <div class="row g-4">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Image Carousel -->
            <div class="property-detail-hero mb-4">
                <?php if (!empty($images)): ?>
                <div id="propertyCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators">
                        <?php foreach ($images as $i => $img): ?>
                            <button type="button" data-bs-target="#propertyCarousel" data-bs-slide-to="<?= $i ?>" <?= $i === 0 ? 'class="active"' : '' ?>></button>
                        <?php endforeach; ?>
                    </div>
                    <div class="carousel-inner">
                        <?php foreach ($images as $i => $img): ?>
                        <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                            <img src="<?= getPropertyImageUrl($img['image_path']) ?>" class="d-block w-100" alt="<?= sanitize($property['title']) ?>">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($images) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#propertyCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#propertyCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                    <?php endif; ?>
                </div>
                <?php else: ?>
                <img src="https://via.placeholder.com/800x500/1a1a2e/e94560?text=No+Image" class="w-100 rounded" alt="No image">
                <?php endif; ?>
            </div>

            <!-- Title and Price -->
            <div class="detail-info-card mb-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h2 class="mb-2"><?= sanitize($property['title']) ?></h2>
                        <p class="text-muted mb-1"><i class="bi bi-geo-alt me-1"></i><?= sanitize($property['location']) ?></p>
                        <?php if ($property['city']): ?>
                            <p class="text-muted small"><?= sanitize($property['city']) ?>, <?= sanitize($property['state'] ?? '') ?> <?= sanitize($property['zipcode'] ?? '') ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="text-end">
                        <h3 class="gradient-text mb-1"><?= formatPrice($property['price']) ?></h3>
                        <span class="badge <?= $property['status'] === 'Available' ? 'badge-available' : ($property['status'] === 'Sold' ? 'badge-sold' : 'badge-construction') ?>"><?= $property['status'] ?></span>
                        <?php if ($property['featured']): ?>
                            <span class="badge badge-featured">★ Featured</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Key Details -->
            <div class="detail-info-card mb-4">
                <h5><i class="bi bi-grid me-2"></i>Property Details</h5>
                <div class="row g-3">
                    <div class="col-md-3 col-6">
                        <div class="text-center p-3 rounded" style="background:rgba(108,92,231,0.08);">
                            <i class="bi bi-building fs-4 d-block mb-1" style="color:var(--primary-light)"></i>
                            <small class="text-muted d-block">Type</small>
                            <strong><?= sanitize($property['property_type']) ?></strong>
                        </div>
                    </div>
                    <?php if ($property['bedrooms'] > 0): ?>
                    <div class="col-md-3 col-6">
                        <div class="text-center p-3 rounded" style="background:rgba(0,206,201,0.08);">
                            <i class="bi bi-door-open fs-4 d-block mb-1" style="color:var(--secondary)"></i>
                            <small class="text-muted d-block">Bedrooms</small>
                            <strong><?= $property['bedrooms'] ?> BHK</strong>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($property['bathrooms'] > 0): ?>
                    <div class="col-md-3 col-6">
                        <div class="text-center p-3 rounded" style="background:rgba(253,121,168,0.08);">
                            <i class="bi bi-droplet fs-4 d-block mb-1" style="color:var(--accent)"></i>
                            <small class="text-muted d-block">Bathrooms</small>
                            <strong><?= $property['bathrooms'] ?></strong>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($property['area']): ?>
                    <div class="col-md-3 col-6">
                        <div class="text-center p-3 rounded" style="background:rgba(108,92,231,0.08);">
                            <i class="bi bi-aspect-ratio fs-4 d-block mb-1" style="color:var(--primary-light)"></i>
                            <small class="text-muted d-block">Area</small>
                            <strong><?= $property['area'] ?> <?= $property['area_unit'] ?></strong>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Description -->
            <div class="detail-info-card mb-4">
                <h5><i class="bi bi-text-paragraph me-2"></i>Description</h5>
                <p class="text-muted" style="line-height:1.9;"><?= nl2br(sanitize($property['description'])) ?></p>
                <?php if (!empty($property['features'])): ?>
                    <h6 class="mt-3 mb-2">Key Features</h6>
                    <div class="row g-2">
                        <?php foreach (explode(',', $property['features']) as $feature): ?>
                            <div class="col-md-6">
                                <span class="text-muted"><i class="bi bi-check-circle-fill me-2" style="color:var(--secondary)"></i><?= sanitize(trim($feature)) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Amenities -->
            <?php if (!empty($amenities)): ?>
            <div class="detail-info-card mb-4">
                <h5><i class="bi bi-star me-2"></i>Amenities</h5>
                <div>
                    <?php foreach ($amenities as $key): ?>
                        <span class="amenity-tag">
                            <i class="bi <?= getAmenityIcon(trim($key)) ?>"></i>
                            <?= getAmenityLabel(trim($key)) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- MapmyIndia Location Map -->
            <?php if (!empty($property['lat']) && !empty($property['lng'])): ?>
            <div class="detail-info-card mb-4" id="map-section">
                <h5><i class="bi bi-geo-alt-fill me-2 gradient-text"></i>Location on Map</h5>
                <p class="text-muted small mb-3">📍 <?= sanitize($property['location']) ?></p>
                <div id="propertyMap" class="w-100 rounded shadow-sm border border-light" style="height: 350px;"></div>
            </div>
            <?php endif; ?>

            <!-- EMI Calculator Inline -->
            <div class="detail-info-card mb-4">
                <h5><i class="bi bi-calculator me-2"></i>EMI Calculator</h5>
                <p class="text-muted small">Calculate your monthly EMI for this property</p>
                <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#emiModal">
                    <i class="bi bi-calculator me-2"></i>Open EMI Calculator
                </button>
                <p class="text-muted small mt-2">Property Price: <strong class="gradient-text"><?= formatPrice($property['price']) ?></strong></p>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Agent Info -->
            <?php if ($property['agent_name']): ?>
            <div class="detail-info-card mb-4">
                <h5><i class="bi bi-person me-2"></i><?= $property['agent_role'] === 'builder' ? 'Builder' : 'Agent' ?> Details</h5>
                <div class="agent-card" style="border:none;padding:0;">
                    <?php if (!empty($property['agent_avatar']) && file_exists(__DIR__ . '/../uploads/profiles/' . $property['agent_avatar'])): ?>
                        <img src="<?= SITE_URL ?>/uploads/profiles/<?= $property['agent_avatar'] ?>" alt="<?= sanitize($property['agent_name']) ?>" class="rounded-circle mb-3 object-fit-cover" style="width: 80px; height: 80px; border: 2px solid var(--primary);">
                    <?php else: ?>
                        <div class="agent-avatar mx-auto">
                            <?= strtoupper(substr($property['agent_name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    <h6><?= sanitize($property['agent_name']) ?></h6>
                    <?php if ($property['agent_company']): ?>
                        <p class="text-muted small"><?= sanitize($property['agent_company']) ?></p>
                    <?php endif; ?>
                    <?php if ($property['agent_phone']): ?>
                        <p class="small"><i class="bi bi-telephone me-1" style="color:var(--primary-light)"></i><?= sanitize($property['agent_phone']) ?></p>
                    <?php endif; ?>
                    <?php if ($property['agent_email']): ?>
                        <p class="small mb-3"><i class="bi bi-envelope me-1" style="color:var(--primary-light)"></i><?= sanitize($property['agent_email']) ?></p>
                    <?php endif; ?>
                    <?php if ($property['agent_phone']): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $property['agent_phone']) ?>?text=<?= urlencode('Hi ' . $property['agent_name'] . ', I am interested in this property: ' . $property['title'] . ' (ID: ' . $property['id'] . '). Please provide more details.') ?>" target="_blank" class="btn btn-whatsapp w-100 mt-2 shadow-sm">
                            <i class="bi bi-whatsapp me-2"></i>Chat on WhatsApp
                        </a>
                    <?php endif; ?>
                    <?php if ($property['agent_bio']): ?>
                        <p class="text-muted small mt-2"><?= sanitize(truncateText($property['agent_bio'], 120)) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Inquiry Form -->
            <div class="inquiry-card mb-4">
                <h5><i class="bi bi-envelope me-2"></i>Send Inquiry</h5>
                <form method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="send_inquiry" value="1">
                    <div class="mb-3">
                        <input type="text" class="form-control" name="inquiry_name" placeholder="Your Name *" value="<?= isLoggedIn() ? sanitize($_SESSION['user_name']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="form-control" name="inquiry_email" placeholder="Email Address *" value="<?= isLoggedIn() ? sanitize($_SESSION['user_email']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <input type="tel" class="form-control" name="inquiry_phone" placeholder="Phone Number">
                    </div>
                    <div class="mb-3">
                        <textarea class="form-control" name="inquiry_message" rows="4" placeholder="I am interested in this property..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-gradient w-100">
                        <i class="bi bi-send me-2"></i>Send Inquiry
                    </button>
                </form>
            </div>

            <!-- Property Stats -->
            <div class="detail-info-card mb-4">
                <h5><i class="bi bi-bar-chart me-2"></i>Property Info</h5>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--glass-border)!important;">
                        <span class="text-muted">Property ID</span>
                        <strong>#<?= $property['id'] ?></strong>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--glass-border)!important;">
                        <span class="text-muted">Listed On</span>
                        <strong><?= date('d M Y', strtotime($property['created_at'])) ?></strong>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom" style="border-color:var(--glass-border)!important;">
                        <span class="text-muted">Views</span>
                        <strong><?= $property['views'] ?></strong>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span class="text-muted">Price per sq.ft</span>
                        <strong><?= $property['area'] > 0 ? '₹' . number_format($property['price'] / $property['area'], 0) : 'N/A' ?></strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Similar Properties -->
    <?php if (!empty($similarProperties)): ?>
    <div class="mt-5">
        <h3 class="section-title mb-4">Similar <span class="gradient-text">Properties</span></h3>
        <div class="row g-4">
            <?php foreach ($similarProperties as $sim): ?>
            <div class="col-md-4">
                <div class="property-card">
                    <div class="card-img-wrapper">
                        <img src="<?= getPropertyImageUrl($sim['image_path']) ?>" class="card-img-top" alt="<?= sanitize($sim['title']) ?>" loading="lazy">
                    </div>
                    <div class="card-body">
                        <div class="price-tag mb-2"><?= formatPrice($sim['price']) ?></div>
                        <h6><a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $sim['id'] ?>" class="text-decoration-none" style="color:var(--text-primary)"><?= sanitize($sim['title']) ?></a></h6>
                        <p class="text-muted small"><i class="bi bi-geo-alt me-1"></i><?= sanitize($sim['location']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if ($property['lat'] && $property['lng']): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let attempts = 0;
        function tryMapInit() {
            if (typeof window.initPropertyMap === 'function' && typeof mappls !== 'undefined') {
                window.initPropertyMap(<?= $property['lat'] ?>, <?= $property['lng'] ?>, '<?= addslashes(str_replace("'", "\\'", $property['title'])) ?>');
            } else if (typeof window.initPropertyMap === 'function') {
                // If main.js loaded but mappls hasn't yet, queue it.
                window.initPropertyMap(<?= $property['lat'] ?>, <?= $property['lng'] ?>, '<?= addslashes(str_replace("'", "\\'", $property['title'])) ?>');
            } else if (attempts < 20) {
                attempts++;
                setTimeout(tryMapInit, 200);
            }
        }
        setTimeout(tryMapInit, 500); // Give DOM more time
    });
</script>
<?php endif; ?>
<script>window.SITE_URL = '<?= SITE_URL ?>';</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
