<?php
/**
 * Property Comparison Page
 */
$pageTitle = 'Compare Properties';
require_once __DIR__ . '/../includes/header.php';

$ids = $_GET['ids'] ?? '';
$properties = [];

if (!empty($ids)) {
    $idArray = array_map('intval', explode(',', $ids));
    $idArray = array_filter($idArray);
    $idArray = array_slice($idArray, 0, 4); // Max 4

    if (!empty($idArray)) {
        $placeholders = implode(',', array_fill(0, count($idArray), '?'));
        $stmt = $pdo->prepare("SELECT p.*, pi.image_path FROM properties p LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 WHERE p.id IN ($placeholders)");
        $stmt->execute($idArray);
        $properties = $stmt->fetchAll();
    }
}
?>

<div class="page-banner">
    <div class="container">
        <h1 class="gradient-text">Compare Properties</h1>
        <p>Side-by-side comparison of selected properties</p>
    </div>
</div>

<div class="container section-padding">
    <?php if (empty($properties)): ?>
        <div class="text-center py-5">
            <i class="bi bi-arrow-left-right fs-1 d-block mb-3" style="color:var(--text-muted)"></i>
            <h4>No Properties to Compare</h4>
            <p class="text-muted">Add property IDs in the URL, e.g., <code>?ids=1,2,3</code></p>
            <a href="<?= SITE_URL ?>/properties/listing.php" class="btn btn-gradient mt-3">Browse Properties</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-dark-custom compare-table">
                <thead>
                    <tr>
                        <th>Feature</th>
                        <?php foreach ($properties as $prop): ?>
                            <th class="text-center">
                                <img src="<?= getPropertyImageUrl($prop['image_path']) ?>" class="rounded mb-2" style="width:100%;height:150px;object-fit:cover;" alt="<?= sanitize($prop['title']) ?>">
                                <br><a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $prop['id'] ?>" class="text-decoration-none" style="color:var(--text-primary)"><?= sanitize($prop['title']) ?></a>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th>Price</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><span class="gradient-text fw-bold"><?= formatPrice($prop['price']) ?></span></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Type</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><?= sanitize($prop['property_type']) ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Location</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><?= sanitize($prop['location']) ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Bedrooms</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><?= $prop['bedrooms'] ?: '-' ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Bathrooms</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><?= $prop['bathrooms'] ?: '-' ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Area</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><?= $prop['area'] ? $prop['area'] . ' ' . $prop['area_unit'] : '-' ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Price/sq.ft</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><?= $prop['area'] > 0 ? '₹' . number_format($prop['price'] / $prop['area'], 0) : '-' ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><span class="badge <?= $prop['status'] === 'Available' ? 'badge-available' : ($prop['status'] === 'Sold' ? 'badge-sold' : 'badge-construction') ?>"><?= $prop['status'] ?></span></td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Amenities</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center">
                                <?php
                                $ams = !empty($prop['amenities']) ? explode(',', $prop['amenities']) : [];
                                foreach ($ams as $a) {
                                    echo '<span class="amenity-tag" style="font-size:0.75rem;padding:4px 10px;"><i class="bi ' . getAmenityIcon(trim($a)) . '"></i> ' . getAmenityLabel(trim($a)) . '</span>';
                                }
                                if (empty($ams)) echo '-';
                                ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <th>Action</th>
                        <?php foreach ($properties as $prop): ?>
                            <td class="text-center"><a href="<?= SITE_URL ?>/properties/detail.php?id=<?= $prop['id'] ?>" class="btn btn-gradient btn-sm">View Details</a></td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
