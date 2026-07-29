<?php
/**
 * Home Page
 */
$pageTitle = 'Home';
$pageDescription = 'Find your dream home with DreamHome Realty - India\'s trusted real estate platform.';
require_once __DIR__ . '/includes/header.php';

// Fetch featured properties
$stmt = $pdo->query("SELECT p.*, pi.image_path FROM properties p LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 WHERE p.featured = 1 AND p.status = 'Available' ORDER BY p.created_at DESC LIMIT 6");
$featuredProperties = $stmt->fetchAll();

// Fetch stats
$totalProperties = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
$totalAgents = $pdo->query("SELECT COUNT(*) FROM users WHERE role IN ('agent','builder')")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

// Fetch approved testimonials
$stmt = $pdo->query("SELECT * FROM testimonials WHERE approved = 1 ORDER BY created_at DESC LIMIT 4");
$testimonials = $stmt->fetchAll();

// Fetch distinct cities
$cities = $pdo->query("SELECT DISTINCT city FROM properties WHERE city IS NOT NULL AND city != '' ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="hero-title fade-in-up">
                    Find Your <span class="gradient-text">Dream Home</span><br>In India
                </h1>
                <p class="hero-subtitle fade-in-up">Discover premium properties across India's most sought-after locations. From luxury apartments to independent villas, we have it all.</p>
                <div class="d-flex gap-3 mb-4 fade-in-up">
                    <a href="<?= SITE_URL ?>/properties/listing.php" class="btn btn-gradient btn-lg">
                        <i class="bi bi-search me-2"></i>Explore Properties
                    </a>
                    <button class="btn btn-outline-glass btn-lg" data-bs-toggle="modal" data-bs-target="#emiModal">
                        <i class="bi bi-calculator me-2"></i>EMI Calculator
                    </button>
                </div>
            </div>
            <div class="col-lg-5">
                <!-- Quick Search Box -->
                <div class="search-box fade-in-up">
                    <h5 class="mb-3"><i class="bi bi-search me-2"></i>Quick Property Search</h5>
                    <form action="<?= SITE_URL ?>/properties/listing.php" method="GET">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="search" placeholder="Enter location, city or keyword..." id="heroSearchLocation">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <select class="form-select" name="type">
                                    <option value="">Property Type</option>
                                    <?php foreach (PROPERTY_TYPES as $type): ?>
                                        <option value="<?= $type ?>"><?= $type ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <select class="form-select" name="bedrooms">
                                    <option value="">Bedrooms</option>
                                    <option value="1">1 BHK</option>
                                    <option value="2">2 BHK</option>
                                    <option value="3">3 BHK</option>
                                    <option value="4">4 BHK</option>
                                    <option value="5">5+ BHK</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <select class="form-select" name="min_price">
                                    <option value="">Min Budget</option>
                                    <option value="1000000">₹10 Lakh</option>
                                    <option value="2500000">₹25 Lakh</option>
                                    <option value="5000000">₹50 Lakh</option>
                                    <option value="10000000">₹1 Cr</option>
                                    <option value="25000000">₹2.5 Cr</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <select class="form-select" name="max_price">
                                    <option value="">Max Budget</option>
                                    <option value="2500000">₹25 Lakh</option>
                                    <option value="5000000">₹50 Lakh</option>
                                    <option value="10000000">₹1 Cr</option>
                                    <option value="25000000">₹2.5 Cr</option>
                                    <option value="50000000">₹5 Cr</option>
                                    <option value="100000000">₹10 Cr+</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gradient w-100">
                            <i class="bi bi-search me-2"></i>Search Properties
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section-padding" style="background:var(--dark-light);">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card animate-on-scroll">
                    <div class="stat-number"><?= $totalProperties ?>+</div>
                    <div class="stat-label">Listed Properties</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card animate-on-scroll">
                    <div class="stat-number"><?= $totalUsers ?>+</div>
                    <div class="stat-label">Happy Customers</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card animate-on-scroll">
                    <div class="stat-number"><?= $totalAgents ?>+</div>
                    <div class="stat-label">Expert Agents</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card animate-on-scroll">
                    <div class="stat-number"><?= count($cities) ?>+</div>
                    <div class="stat-label">Cities Covered</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Properties -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title"><span class="gradient-text">Featured</span> Properties</h2>
            <p class="section-subtitle">Hand-picked premium properties for you</p>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($featuredProperties as $prop): ?>
            <div class="col-lg-4 col-md-6 animate-on-scroll">
                <div class="property-card">
                    <a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $prop['id'] ?>" class="text-decoration-none">
                        <div class="card-img-wrapper">
                            <img src="<?= getPropertyImageUrl($prop['image_path']) ?>" class="card-img-top" alt="<?= sanitize($prop['title']) ?>" loading="lazy">
                            <div class="property-badge">
                                <span class="badge badge-featured">★ Featured</span>
                                <span class="badge <?= $prop['status'] === 'Available' ? 'badge-available' : ($prop['status'] === 'Sold' ? 'badge-sold' : 'badge-construction') ?>"><?= $prop['status'] ?></span>
                            </div>
                        </div>
                    </a>
                    <div class="card-body">
                        <div class="price-tag mb-2"><?= formatPrice($prop['price']) ?></div>
                        <h6 class="mb-2">
                            <a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $prop['id'] ?>" class="text-decoration-none" style="color:var(--text-primary)">
                                <?= sanitize($prop['title']) ?>
                            </a>
                        </h6>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-geo-alt me-1"></i><?= sanitize($prop['location']) ?>
                        </p>
                        <div class="property-meta">
                            <?php if ($prop['bedrooms'] > 0): ?>
                                <span><i class="bi bi-door-open me-1"></i><?= $prop['bedrooms'] ?> Beds</span>
                            <?php endif; ?>
                            <?php if ($prop['bathrooms'] > 0): ?>
                                <span><i class="bi bi-droplet me-1"></i><?= $prop['bathrooms'] ?> Baths</span>
                            <?php endif; ?>
                            <?php if ($prop['area']): ?>
                                <span><i class="bi bi-aspect-ratio me-1"></i><?= $prop['area'] ?> <?= $prop['area_unit'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-5">
            <a href="<?= SITE_URL ?>/properties/listing.php" class="btn btn-outline-glass btn-lg">
                <i class="bi bi-grid me-2"></i>View All Properties
            </a>
        </div>
    </div>
</section>

<!-- Browse by City -->
<?php if (!empty($cities)): ?>
<section class="section-padding" style="background:var(--dark-light);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Browse by <span class="gradient-text">City</span></h2>
            <p class="section-subtitle">Explore properties in India's top cities</p>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-3 justify-content-center">
            <?php foreach ($cities as $city): ?>
            <div class="col-lg-2 col-md-3 col-4">
                <a href="<?= SITE_URL ?>/properties/listing.php?city=<?= urlencode($city) ?>" class="text-decoration-none">
                    <div class="stat-card text-center animate-on-scroll" style="padding:20px;">
                        <i class="bi bi-building fs-2 d-block mb-2" style="color:var(--primary-light);"></i>
                        <span class="fw-semibold" style="color:var(--text-primary)"><?= sanitize($city) ?></span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Client <span class="gradient-text">Reviews</span></h2>
            <p class="section-subtitle">Real stories from real homeowners</p>
            <div class="section-divider center"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
            <div class="col-lg-3 col-md-6 animate-on-scroll">
                <div class="testimonial-card h-100">
                    <div class="stars">
                        <?php for ($i = 0; $i < $t['rating']; $i++): ?>
                            <i class="bi bi-star-fill"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="message">"<?= sanitize(truncateText($t['message'], 150)) ?>"</p>
                    <div class="mt-auto">
                        <p class="author mb-0"><?= sanitize($t['name']) ?></p>
                        <?php if ($t['designation']): ?>
                            <p class="designation"><?= sanitize($t['designation']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA Section -->
<section class="section-padding" style="background:linear-gradient(135deg, rgba(108,92,231,0.15), rgba(0,206,201,0.05)); border-top:1px solid var(--glass-border); border-bottom:1px solid var(--glass-border);">
    <div class="container text-center">
        <h2 class="section-title mb-3">Ready to Find Your <span class="gradient-text">Dream Home</span>?</h2>
        <p class="section-subtitle mb-4">Connect with our expert agents and start your property journey today.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="<?= SITE_URL ?>/properties/listing.php" class="btn btn-gradient btn-lg">
                <i class="bi bi-search me-2"></i>Browse Properties
            </a>
            <a href="<?= SITE_URL ?>/contact.php" class="btn btn-outline-glass btn-lg">
                <i class="bi bi-telephone me-2"></i>Contact Us
            </a>
            <button class="btn btn-outline-glass btn-lg" data-bs-toggle="modal" data-bs-target="#emiModal">
                <i class="bi bi-calculator me-2"></i>Calculate EMI
            </button>
        </div>
    </div>
</section>

<script>
    window.SITE_URL = '<?= SITE_URL ?>';
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
