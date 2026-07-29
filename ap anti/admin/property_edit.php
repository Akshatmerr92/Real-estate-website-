<?php
/**
 * Admin - Edit Property
 */
$pageTitle = 'Edit Property';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$id = intval($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/admin/properties.php');
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();
if (!$property) redirect(SITE_URL . '/admin/properties.php');

$images = getPropertyImages($pdo, $id);
$agents = $pdo->query("SELECT id, name, company FROM users WHERE role IN ('agent','builder') AND status='active' ORDER BY name")->fetchAll();
$errors = [];
$existingAmenities = !empty($property['amenities']) ? explode(',', $property['amenities']) : [];

// Handle image delete
if (isset($_GET['delete_image'])) {
    $imgId = intval($_GET['delete_image']);
    $imgStmt = $pdo->prepare("SELECT image_path FROM property_images WHERE id = ? AND property_id = ?");
    $imgStmt->execute([$imgId, $id]);
    $img = $imgStmt->fetch();
    if ($img) {
        $path = UPLOAD_DIR . $img['image_path'];
        if (file_exists($path)) unlink($path);
        $pdo->prepare("DELETE FROM property_images WHERE id = ?")->execute([$imgId]);
    }
    setFlash('success', 'Image deleted.');
    redirect(SITE_URL . '/admin/property_edit.php?id=' . $id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? '')) { $errors[] = 'Invalid request.'; }
    else {
        $title = sanitize($_POST['title'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $propertyType = sanitize($_POST['property_type'] ?? 'Apartment');
        $price = floatval($_POST['price'] ?? 0);
        $location = sanitize($_POST['location'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $city = sanitize($_POST['city'] ?? '');
        $state = sanitize($_POST['state'] ?? '');
        $zipcode = sanitize($_POST['zipcode'] ?? '');
        $lat = floatval($_POST['lat'] ?? 0);
        $lng = floatval($_POST['lng'] ?? 0);
        $bedrooms = intval($_POST['bedrooms'] ?? 0);
        $bathrooms = intval($_POST['bathrooms'] ?? 0);
        $area = floatval($_POST['area'] ?? 0);
        $areaUnit = sanitize($_POST['area_unit'] ?? 'sq.ft');
        $amenitiesArr = $_POST['amenities'] ?? [];
        $amenities = implode(',', array_map('sanitize', $amenitiesArr));
        $features = sanitize($_POST['features'] ?? '');
        $status = sanitize($_POST['status'] ?? 'Available');
        $featured = isset($_POST['featured']) ? 1 : 0;
        $agentId = intval($_POST['agent_id'] ?? 0) ?: null;

        if (empty($title)) $errors[] = 'Title is required.';
        if ($price <= 0) $errors[] = 'Valid price is required.';

        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE properties SET title=?, description=?, property_type=?, price=?, location=?, address=?, city=?, state=?, zipcode=?, lat=?, lng=?, bedrooms=?, bathrooms=?, area=?, area_unit=?, amenities=?, features=?, status=?, featured=?, agent_id=? WHERE id=?");
            $stmt->execute([$title, $description, $propertyType, $price, $location, $address, $city, $state, $zipcode, $lat ?: null, $lng ?: null, $bedrooms, $bathrooms, $area, $areaUnit, $amenities, $features, $status, $featured, $agentId, $id]);

            // New images
            if (!empty($_FILES['images']['name'][0])) {
                $currentCount = count($images);
                $imageCount = min(count($_FILES['images']['name']), MAX_IMAGES_PER_PROPERTY - $currentCount);
                for ($i = 0; $i < $imageCount; $i++) {
                    if ($_FILES['images']['error'][$i] === UPLOAD_ERR_OK) {
                        $file = ['name' => $_FILES['images']['name'][$i], 'size' => $_FILES['images']['size'][$i], 'tmp_name' => $_FILES['images']['tmp_name'][$i], 'error' => $_FILES['images']['error'][$i]];
                        $result = uploadImage($file);
                        if ($result['success']) {
                            $isPrimary = ($currentCount === 0 && $i === 0) ? 1 : 0;
                            $pdo->prepare("INSERT INTO property_images (property_id, image_path, is_primary, sort_order) VALUES (?,?,?,?)")
                                ->execute([$id, $result['filename'], $isPrimary, $currentCount + $i]);
                        }
                    }
                }
            }

            setFlash('success', 'Property updated successfully!');
            redirect(SITE_URL . '/admin/properties.php');
        }
    }
}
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
            <div class="admin-header">
                <h3>Edit Property</h3>
                <a href="<?= SITE_URL ?>/admin/properties.php" class="btn btn-outline-glass"><i class="bi bi-arrow-left me-2"></i>Back</a>
            </div>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= $e ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>

            <!-- Existing Images -->
            <?php if (!empty($images)): ?>
            <div class="glass-card p-4 mb-4">
                <h6>Current Images</h6>
                <div class="row g-2">
                    <?php foreach ($images as $img): ?>
                    <div class="col-md-2 col-4 position-relative">
                        <img src="<?= getPropertyImageUrl($img['image_path']) ?>" class="img-fluid rounded" style="height:100px;object-fit:cover;width:100%;" alt="">
                        <a href="?id=<?= $id ?>&delete_image=<?= $img['id'] ?>" class="btn btn-sm btn-danger position-absolute" style="top:5px;right:15px;padding:2px 6px;" onclick="return confirm('Delete this image?')"><i class="bi bi-x"></i></a>
                        <?php if ($img['is_primary']): ?>
                            <span class="badge bg-success position-absolute" style="bottom:5px;left:15px;font-size:0.65rem;">Primary</span>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <div class="glass-card p-4">
                <form method="POST" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" name="title" value="<?= sanitize($property['title']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="property_type">
                                <?php foreach (PROPERTY_TYPES as $type): ?>
                                    <option value="<?= $type ?>" <?= $property['property_type'] === $type ? 'selected' : '' ?>><?= $type ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4"><?= sanitize($property['description']) ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Price (₹) *</label>
                            <input type="number" class="form-control" name="price" value="<?= $property['price'] ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Location (Search via MapmyIndia) *</label>
                            <input type="text" class="form-control" name="location" value="<?= sanitize($property['location']) ?>" id="propertyLocation" placeholder="Enter area or city" autocomplete="off" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" name="address" value="<?= sanitize($property['address'] ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" name="city" value="<?= sanitize($property['city'] ?? '') ?>" id="propertyCity">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">State</label>
                            <input type="text" class="form-control" name="state" value="<?= sanitize($property['state'] ?? '') ?>" id="propertyState">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Zipcode</label>
                            <input type="text" class="form-control" name="zipcode" value="<?= sanitize($property['zipcode'] ?? '') ?>" id="propertyZipcode">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Agent/Builder</label>
                            <select class="form-select" name="agent_id">
                                <option value="">-- Select --</option>
                                <?php foreach ($agents as $a): ?>
                                    <option value="<?= $a['id'] ?>" <?= $property['agent_id'] == $a['id'] ? 'selected' : '' ?>><?= sanitize($a['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 mt-3 mb-2">
                            <label class="form-label text-muted small fw-bold"><i class="bi bi-map"></i> Location Preview</label>
                            <div id="mapPreview" class="rounded w-100" style="height: 300px; background: #f8f9fa; border: 1px solid #dee2e6;"></div>
                        </div>
                        <input type="hidden" name="lat" id="propertyLat" value="<?= $property['lat'] ?>">
                        <input type="hidden" name="lng" id="propertyLng" value="<?= $property['lng'] ?>">
                        <div class="col-md-3">
                            <label class="form-label">Bedrooms</label>
                            <input type="number" class="form-control" name="bedrooms" value="<?= $property['bedrooms'] ?>" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Bathrooms</label>
                            <input type="number" class="form-control" name="bathrooms" value="<?= $property['bathrooms'] ?>" min="0">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Area</label>
                            <input type="number" class="form-control" name="area" value="<?= $property['area'] ?>" min="0" step="0.01">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Area Unit</label>
                            <select class="form-select" name="area_unit">
                                <?php foreach (['sq.ft','sq.m','sq.yd','acres'] as $u): ?>
                                    <option value="<?= $u ?>" <?= $property['area_unit'] === $u ? 'selected' : '' ?>><?= $u ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                <option value="Available" <?= $property['status'] === 'Available' ? 'selected' : '' ?>>Available</option>
                                <option value="Under Construction" <?= $property['status'] === 'Under Construction' ? 'selected' : '' ?>>Under Construction</option>
                                <option value="Sold" <?= $property['status'] === 'Sold' ? 'selected' : '' ?>>Sold</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="featured" <?= $property['featured'] ? 'checked' : '' ?>>
                                <label class="form-check-label">Featured</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Features</label>
                            <input type="text" class="form-control" name="features" value="<?= sanitize($property['features'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Amenities</label>
                            <div class="row">
                                <?php foreach (AMENITIES_LIST as $key => $label): ?>
                                <div class="col-md-3 col-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="amenities[]" value="<?= $key ?>" <?= in_array($key, $existingAmenities) ? 'checked' : '' ?>>
                                        <label class="form-check-label small"><?= $label ?></label>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Add More Images</label>
                            <input type="file" class="form-control" name="images[]" multiple accept="image/*" onchange="previewImages(this)">
                            <div id="imagePreview" class="row mt-2"></div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-gradient btn-lg"><i class="bi bi-check-lg me-2"></i>Update Property</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= SITE_URL ?>/assets/js/main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                if (typeof initAutocomplete === 'function') initAutocomplete('propertyLocation');
            }, 1000);
        });
    </script>
</body>
</html>
