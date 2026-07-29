<?php
/**
 * Property Listing with AJAX Search & Filter
 */
$pageTitle = 'Properties';
require_once __DIR__ . '/../includes/header.php';

// Get URL params for initial filter state
$initSearch = sanitize($_GET['search'] ?? '');
$initType = sanitize($_GET['type'] ?? '');
$initBedrooms = sanitize($_GET['bedrooms'] ?? '');
$initCity = sanitize($_GET['city'] ?? '');
$initMinPrice = sanitize($_GET['min_price'] ?? '');
$initMaxPrice = sanitize($_GET['max_price'] ?? '');
$initStatus = sanitize($_GET['status'] ?? '');
?>

<div class="page-banner">
    <div class="container">
        <h1 class="gradient-text">Properties</h1>
        <p>Find your perfect property from our extensive collection</p>
    </div>
</div>

<div class="container section-padding">
    <div class="row g-4">
        <!-- Filter Sidebar -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filters</h5>
                    <button class="btn btn-sm btn-outline-glass" id="clearFilters"><i class="bi bi-x-lg me-1"></i>Clear</button>
                </div>

                <!-- Location Search -->
                <div class="filter-group">
                    <label>Location (MapmyIndia)</label>
                    <input type="text" class="form-control" id="propertyLocation" placeholder="Enter area, city or landmark..." value="<?= $initSearch ?>" autocomplete="off">
                    <input type="hidden" id="propertyLat">
                    <input type="hidden" id="propertyLng">
                </div>

                <!-- Radius (km) -->
                <div class="filter-group mt-3">
                    <label>Radius: <span id="radiusValue">10</span> km</label>
                    <input type="range" class="form-range" id="searchRadius" min="1" max="100" value="10" oninput="document.getElementById('radiusValue').innerText = this.value; loadProperties();">
                </div>

                <!-- City -->
                <div class="filter-group">
                    <label>City</label>
                    <select class="form-select" id="filterCity">
                        <option value="">All Cities</option>
                        <?php
                        $cStmt = $pdo->query("SELECT DISTINCT city FROM properties WHERE city IS NOT NULL AND city != '' ORDER BY city");
                        while ($c = $cStmt->fetch()): ?>
                            <option value="<?= sanitize($c['city']) ?>" <?= $initCity === $c['city'] ? 'selected' : '' ?>><?= sanitize($c['city']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Property Type -->
                <div class="filter-group">
                    <label>Property Type</label>
                    <select class="form-select" id="filterType">
                        <option value="">All Types</option>
                        <?php foreach (PROPERTY_TYPES as $type): ?>
                            <option value="<?= $type ?>" <?= $initType === $type ? 'selected' : '' ?>><?= $type ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Price Range -->
                <div class="filter-group">
                    <label>Price Range (₹)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <select class="form-select" id="filterMinPrice">
                                <option value="">Min</option>
                                <option value="500000" <?= $initMinPrice == '500000' ? 'selected' : '' ?>>₹5L</option>
                                <option value="1000000" <?= $initMinPrice == '1000000' ? 'selected' : '' ?>>₹10L</option>
                                <option value="2500000" <?= $initMinPrice == '2500000' ? 'selected' : '' ?>>₹25L</option>
                                <option value="5000000" <?= $initMinPrice == '5000000' ? 'selected' : '' ?>>₹50L</option>
                                <option value="10000000" <?= $initMinPrice == '10000000' ? 'selected' : '' ?>>₹1Cr</option>
                                <option value="25000000" <?= $initMinPrice == '25000000' ? 'selected' : '' ?>>₹2.5Cr</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <select class="form-select" id="filterMaxPrice">
                                <option value="">Max</option>
                                <option value="2500000" <?= $initMaxPrice == '2500000' ? 'selected' : '' ?>>₹25L</option>
                                <option value="5000000" <?= $initMaxPrice == '5000000' ? 'selected' : '' ?>>₹50L</option>
                                <option value="10000000" <?= $initMaxPrice == '10000000' ? 'selected' : '' ?>>₹1Cr</option>
                                <option value="25000000" <?= $initMaxPrice == '25000000' ? 'selected' : '' ?>>₹2.5Cr</option>
                                <option value="50000000" <?= $initMaxPrice == '50000000' ? 'selected' : '' ?>>₹5Cr</option>
                                <option value="100000000" <?= $initMaxPrice == '100000000' ? 'selected' : '' ?>>₹10Cr+</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Bedrooms -->
                <div class="filter-group">
                    <label>Bedrooms</label>
                    <select class="form-select" id="filterBedrooms">
                        <option value="">Any</option>
                        <option value="1" <?= $initBedrooms == '1' ? 'selected' : '' ?>>1 BHK</option>
                        <option value="2" <?= $initBedrooms == '2' ? 'selected' : '' ?>>2 BHK</option>
                        <option value="3" <?= $initBedrooms == '3' ? 'selected' : '' ?>>3 BHK</option>
                        <option value="4" <?= $initBedrooms == '4' ? 'selected' : '' ?>>4 BHK</option>
                        <option value="5" <?= $initBedrooms == '5' ? 'selected' : '' ?>>5+ BHK</option>
                    </select>
                </div>

                <!-- Bathrooms -->
                <div class="filter-group">
                    <label>Bathrooms</label>
                    <select class="form-select" id="filterBathrooms">
                        <option value="">Any</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3+</option>
                    </select>
                </div>

                <!-- Area -->
                <div class="filter-group">
                    <label>Area (sq.ft)</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="number" class="form-control" id="filterMinArea" placeholder="Min" min="0">
                        </div>
                        <div class="col-6">
                            <input type="number" class="form-control" id="filterMaxArea" placeholder="Max" min="0">
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="filter-group">
                    <label>Status</label>
                    <select class="form-select" id="filterStatus">
                        <option value="">All</option>
                        <option value="Available" <?= $initStatus === 'Available' ? 'selected' : '' ?>>Available</option>
                        <option value="Under Construction">Under Construction</option>
                        <option value="Sold">Sold</option>
                    </select>
                </div>

                <!-- Amenities -->
                <div class="filter-group">
                    <label>Amenities</label>
                    <div style="max-height:200px;overflow-y:auto;">
                        <?php foreach (AMENITIES_LIST as $key => $label): ?>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="amenities[]" value="<?= $key ?>" id="amenity_<?= $key ?>">
                            <label class="form-check-label small" for="amenity_<?= $key ?>"><?= $label ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Property Results -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="mb-0" id="resultCount">Loading...</h5>
                <div class="d-flex gap-2 align-items-center">
                    <label class="text-muted small me-1">Sort:</label>
                    <select class="form-select form-select-sm" id="sortBy" style="width:auto;">
                        <option value="newest">Newest First</option>
                        <option value="price_low">Price: Low to High</option>
                        <option value="price_high">Price: High to Low</option>
                        <option value="featured">Featured First</option>
                    </select>
                </div>
            </div>

            <div id="propertyResults">
                <!-- Populated via AJAX -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-3 text-muted">Loading properties...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.SITE_URL = '<?= SITE_URL ?>';
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            if (typeof initAutocomplete === 'function') initAutocomplete('propertyLocation');
        }, 1000);
    });
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
