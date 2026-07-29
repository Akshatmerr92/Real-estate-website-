<?php
/**
 * Property Search AJAX Endpoint
 * Returns filtered properties as JSON
 */
header('Content-Type: application/json');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$where = ["1=1"];
$params = [];

// Search query and Location properties
$search = sanitize($_GET['search'] ?? '');
$lat = floatval($_GET['lat'] ?? 0);
$lng = floatval($_GET['lng'] ?? 0);
$radius = floatval($_GET['radius'] ?? 0);

if ($lat != 0 && $lng != 0 && $radius > 0) {
    // Haversine formula for distance in kilometers
    $haversine = "(6371 * acos(cos(radians(?)) * cos(radians(p.lat)) * cos(radians(p.lng) - radians(?)) + sin(radians(?)) * sin(radians(p.lat))))";
    $where[] = "$haversine <= ?";
    array_push($params, $lat, $lng, $lat, $radius);
} elseif (!empty($search)) {
    // Fallback to text search if no map coordinates are selected
    $where[] = "(p.title LIKE ? OR p.location LIKE ? OR p.city LIKE ? OR p.description LIKE ?)";
    $searchParam = "%{$search}%";
    $params = array_merge($params, [$searchParam, $searchParam, $searchParam, $searchParam]);
}

// Property type
$type = sanitize($_GET['type'] ?? '');
if (!empty($type)) {
    $where[] = "p.property_type = ?";
    $params[] = $type;
}

// City
$city = sanitize($_GET['city'] ?? '');
if (!empty($city)) {
    $where[] = "p.city = ?";
    $params[] = $city;
}

// Price range
$minPrice = floatval($_GET['min_price'] ?? 0);
$maxPrice = floatval($_GET['max_price'] ?? 0);
if ($minPrice > 0) {
    $where[] = "p.price >= ?";
    $params[] = $minPrice;
}
if ($maxPrice > 0) {
    $where[] = "p.price <= ?";
    $params[] = $maxPrice;
}

// Bedrooms
$bedrooms = intval($_GET['bedrooms'] ?? 0);
if ($bedrooms > 0) {
    if ($bedrooms >= 5) {
        $where[] = "p.bedrooms >= ?";
    } else {
        $where[] = "p.bedrooms = ?";
    }
    $params[] = $bedrooms;
}

// Bathrooms
$bathrooms = intval($_GET['bathrooms'] ?? 0);
if ($bathrooms > 0) {
    if ($bathrooms >= 3) {
        $where[] = "p.bathrooms >= ?";
    } else {
        $where[] = "p.bathrooms = ?";
    }
    $params[] = $bathrooms;
}

// Area range
$minArea = floatval($_GET['min_area'] ?? 0);
$maxArea = floatval($_GET['max_area'] ?? 0);
if ($minArea > 0) {
    $where[] = "p.area >= ?";
    $params[] = $minArea;
}
if ($maxArea > 0) {
    $where[] = "p.area <= ?";
    $params[] = $maxArea;
}

// Status
$status = sanitize($_GET['status'] ?? '');
if (!empty($status)) {
    $where[] = "p.status = ?";
    $params[] = $status;
}

// Amenities
$amenities = $_GET['amenities'] ?? [];
if (!empty($amenities) && is_array($amenities)) {
    foreach ($amenities as $amenity) {
        $amenity = sanitize($amenity);
        $where[] = "FIND_IN_SET(?, p.amenities)";
        $params[] = $amenity;
    }
}

// Sorting
$sort = sanitize($_GET['sort'] ?? 'newest');
switch ($sort) {
    case 'price_low':
        $orderBy = "p.price ASC";
        break;
    case 'price_high':
        $orderBy = "p.price DESC";
        break;
    case 'featured':
        $orderBy = "p.featured DESC, p.created_at DESC";
        break;
    default:
        $orderBy = "p.created_at DESC";
}

$whereClause = implode(' AND ', $where);

// Get total count
$countSql = "SELECT COUNT(*) FROM properties p WHERE $whereClause";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

// Get properties
$sql = "SELECT p.*, pi.image_path 
        FROM properties p 
        LEFT JOIN property_images pi ON p.id = pi.property_id AND pi.is_primary = 1 
        WHERE $whereClause 
        ORDER BY $orderBy 
        LIMIT 50";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$properties = $stmt->fetchAll();

// Format response
$result = [];
foreach ($properties as $prop) {
    $result[] = [
        'id' => $prop['id'],
        'title' => $prop['title'],
        'description' => truncateText($prop['description'], 100),
        'property_type' => $prop['property_type'],
        'price' => $prop['price'],
        'price_formatted' => formatPrice($prop['price']),
        'location' => $prop['location'],
        'city' => $prop['city'],
        'bedrooms' => $prop['bedrooms'],
        'bathrooms' => $prop['bathrooms'],
        'area' => $prop['area'],
        'area_unit' => $prop['area_unit'],
        'status' => $prop['status'],
        'featured' => $prop['featured'],
        'image_url' => getPropertyImageUrl($prop['image_path']),
    ];
}

echo json_encode([
    'success' => true,
    'total' => $total,
    'properties' => $result
]);
