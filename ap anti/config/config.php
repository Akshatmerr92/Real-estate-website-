<?php
/**
 * Site Configuration
 * Real Estate Booking System
 */

// Site Settings
define('SITE_NAME', 'Dream Home Reality');
$isHttps = (isset($_SERVER['HTTPS']) && ($_SERVER['HTTPS'] === 'on' || $_SERVER['HTTPS'] == 1)) ||
           (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
$scheme = $isHttps ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$basePath = '';
if (strpos($_SERVER['REQUEST_URI'] ?? '', '/ap%20anti') !== false) {
    $basePath = '/ap%20anti';
} elseif (strpos($_SERVER['REQUEST_URI'] ?? '', '/ap anti') !== false) {
    $basePath = '/ap anti'; // Browsers might send space unencoded depending on context
}
define('SITE_URL', $scheme . $host . $basePath);
define('SITE_EMAIL', 'info@dreamhomerealty.com');

// API Keys (loaded from separate file)
require_once __DIR__ . '/keys.php';

// Upload Settings
define('UPLOAD_DIR', __DIR__ . '/../uploads/properties/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('MAX_IMAGES_PER_PROPERTY', 10);
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'webp', 'gif']);

// Currency
define('CURRENCY_SYMBOL', '₹');
define('CURRENCY_CODE', 'INR');

// Pagination
define('ITEMS_PER_PAGE', 12);

// Roles
define('ROLE_USER', 'user');
define('ROLE_ADMIN', 'admin');
define('ROLE_AGENT', 'agent');
define('ROLE_BUILDER', 'builder');

// Property Statuses
define('STATUS_AVAILABLE', 'Available');
define('STATUS_SOLD', 'Sold');
define('STATUS_UNDER_CONSTRUCTION', 'Under Construction');

// Property Types
define('PROPERTY_TYPES', ['Apartment', 'Villa', 'Plot', 'Commercial', 'Independent House', 'Penthouse']);

// Amenities
define('AMENITIES_LIST', [
    'parking' => 'Parking',
    'lift' => 'Lift/Elevator',
    'gym' => 'Gymnasium',
    'swimming_pool' => 'Swimming Pool',
    'garden' => 'Garden',
    'security' => '24/7 Security',
    'power_backup' => 'Power Backup',
    'water_supply' => '24/7 Water Supply',
    'clubhouse' => 'Clubhouse',
    'playground' => 'Children Playground',
    'cctv' => 'CCTV Surveillance',
    'intercom' => 'Intercom',
    'fire_safety' => 'Fire Safety',
    'rainwater_harvesting' => 'Rainwater Harvesting',
    'vastu_compliant' => 'Vastu Compliant'
]);

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
