<?php
/**
 * Helper Functions
 * Real Estate Booking System
 */

/**
 * Sanitize user input
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to URL
 */
function redirect($url) {
    if (!headers_sent()) {
        header("Location: $url");
        exit();
    } else {
        echo '<script>window.location.href="' . $url . '";</script>';
        echo '<noscript><meta http-equiv="refresh" content="0;url=' . $url . '" /></noscript>';
        exit();
    }
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Check user role
 */
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Require login – redirect to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $_SESSION['flash_error'] = 'Please login to access this page.';
        redirect(SITE_URL . '/auth/login.php');
    }
}

/**
 * Require specific role
 */
function requireRole($roles) {
    requireLogin();
    if (is_string($roles)) $roles = [$roles];
    if (!in_array($_SESSION['user_role'], $roles)) {
        $_SESSION['flash_error'] = 'You do not have permission to access this page.';
        redirect(SITE_URL . '/index.php');
    }
}

/**
 * Set flash message
 */
function setFlash($type, $message) {
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Get and clear flash message
 */
function getFlash($type) {
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $msg = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $msg;
    }
    return null;
}

/**
 * Display flash messages
 */
function displayFlash() {
    $types = ['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'];
    foreach ($types as $key => $class) {
        $msg = getFlash($key);
        if ($msg) {
            echo '<div class="alert alert-' . $class . ' alert-dismissible fade show" role="alert">'
                . $msg
                . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        }
    }
}

/**
 * Format price in INR
 */
function formatPrice($price) {
    if ($price >= 10000000) {
        return '₹' . number_format($price / 10000000, 2) . ' Cr';
    } elseif ($price >= 100000) {
        return '₹' . number_format($price / 100000, 2) . ' Lakh';
    }
    return '₹' . number_format($price, 0);
}

/**
 * Upload image with validation and compression
 */
function uploadImage($file, $uploadDir = null) {
    if ($uploadDir === null) $uploadDir = UPLOAD_DIR;
    
    // Create directory if not exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = $file['name'];
    $fileSize = $file['size'];
    $fileTmp = $file['tmp_name'];
    $fileError = $file['error'];

    if ($fileError !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error occurred.'];
    }

    if ($fileSize > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File too large. Max 5MB allowed.'];
    }

    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type. Allowed: ' . implode(', ', ALLOWED_EXTENSIONS)];
    }

    // Verify it's a real image
    $imageInfo = getimagesize($fileTmp);
    if ($imageInfo === false) {
        return ['success' => false, 'message' => 'File is not a valid image.'];
    }

    $newName = uniqid('prop_', true) . '.' . $ext;
    $destination = $uploadDir . $newName;

    // Compress and save (Requires GD extension)
    if (function_exists('imagecreatefromjpeg') && in_array($ext, ['jpg', 'jpeg'])) {
        $img = imagecreatefromjpeg($fileTmp);
        imagejpeg($img, $destination, 80);
        imagedestroy($img);
    } elseif (function_exists('imagecreatefrompng') && $ext === 'png') {
        $img = imagecreatefrompng($fileTmp);
        imagepng($img, $destination, 6);
        imagedestroy($img);
    } elseif (function_exists('imagecreatefromwebp') && $ext === 'webp') {
        $img = imagecreatefromwebp($fileTmp);
        imagewebp($img, $destination, 80);
        imagedestroy($img);
    } else {
        // Fallback if GD is not installed or file is gif
        move_uploaded_file($fileTmp, $destination);
    }

    return ['success' => true, 'filename' => $newName];
}

/**
 * Get property images
 */
function getPropertyImages($pdo, $propertyId) {
    $stmt = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ? ORDER BY is_primary DESC, sort_order ASC");
    $stmt->execute([$propertyId]);
    return $stmt->fetchAll();
}

/**
 * Get primary image for a property
 */
function getPrimaryImage($pdo, $propertyId) {
    $stmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ? ORDER BY is_primary DESC, sort_order ASC LIMIT 1");
    $stmt->execute([$propertyId]);
    $img = $stmt->fetch();
    return $img ? $img['image_path'] : null;
}

/**
 * Get property image URL (returns placeholder if no image)
 */
function getPropertyImageUrl($imagePath) {
    if ($imagePath && file_exists(UPLOAD_DIR . $imagePath)) {
        return SITE_URL . '/uploads/properties/' . $imagePath;
    }
    return 'https://via.placeholder.com/600x400/1a1a2e/e94560?text=No+Image';
}

/**
 * Get user by ID
 */
function getUserById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Get site setting
 */
function getSetting($pdo, $key, $default = '') {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['setting_value'] : $default;
}

/**
 * Update site setting
 */
function updateSetting($pdo, $key, $value) {
    $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->execute([$key, $value, $value]);
}

/**
 * Generate CSRF token
 */
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * CSRF hidden input field
 */
function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

/**
 * Get pagination HTML
 */
function getPagination($totalItems, $currentPage, $perPage, $baseUrl) {
    $totalPages = ceil($totalItems / $perPage);
    if ($totalPages <= 1) return '';

    $html = '<nav><ul class="pagination justify-content-center">';
    
    // Previous
    $prevDisabled = $currentPage <= 1 ? 'disabled' : '';
    $html .= '<li class="page-item ' . $prevDisabled . '"><a class="page-link" href="' . $baseUrl . '?page=' . ($currentPage - 1) . '">«</a></li>';

    for ($i = 1; $i <= $totalPages; $i++) {
        $active = $i === $currentPage ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . $baseUrl . '?page=' . $i . '">' . $i . '</a></li>';
    }

    // Next
    $nextDisabled = $currentPage >= $totalPages ? 'disabled' : '';
    $html .= '<li class="page-item ' . $nextDisabled . '"><a class="page-link" href="' . $baseUrl . '?page=' . ($currentPage + 1) . '">»</a></li>';

    $html .= '</ul></nav>';
    return $html;
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Get amenity label 
 */
function getAmenityLabel($key) {
    $amenities = AMENITIES_LIST;
    return $amenities[$key] ?? ucfirst(str_replace('_', ' ', $key));
}

/**
 * Get amenity icon
 */
function getAmenityIcon($key) {
    $icons = [
        'parking' => 'bi-car-front',
        'lift' => 'bi-arrow-up-square',
        'gym' => 'bi-heart-pulse',
        'swimming_pool' => 'bi-water',
        'garden' => 'bi-tree',
        'security' => 'bi-shield-check',
        'power_backup' => 'bi-lightning',
        'water_supply' => 'bi-droplet',
        'clubhouse' => 'bi-building',
        'playground' => 'bi-bicycle',
        'cctv' => 'bi-camera-video',
        'intercom' => 'bi-telephone',
        'fire_safety' => 'bi-fire',
        'rainwater_harvesting' => 'bi-cloud-rain',
        'vastu_compliant' => 'bi-compass',
    ];
    return $icons[$key] ?? 'bi-check-circle';
}

/**
 * Send SMS via Smsindiahub API
 * @param string $msisdn Recipient phone number with country code (e.g., 919876543210)
 * @param string $message The message content
 * @return array Response from the API
 */
function sendSMS($msisdn, $message) {
    return sendFast2SMS($msisdn, $message);
}

/**
 * Send SMS via Fast2SMS API
 * @param string $numbers Recipient phone number(s) comma separated
 * @param string $message The message content
 * @return array Response from the API
 */
function sendFast2SMS($numbers, $message) {
    if (!defined('FAST2SMS_API_KEY') || empty(FAST2SMS_API_KEY)) {
        return ['success' => false, 'message' => 'Fast2SMS API key not configured.'];
    }

    // Strip non-numeric characters except comma
    $numbers = preg_replace('/[^0-9,]/', '', $numbers);
    
    $fields = array(
        "message" => $message,
        "language" => "english",
        "route" => "q",
        "numbers" => $numbers,
    );

    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($fields),
        CURLOPT_HTTPHEADER => array(
            "authorization: " . FAST2SMS_API_KEY,
            "accept: */*",
            "cache-control: no-cache",
            "content-type: application/json"
        ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if ($err) {
        return ['success' => false, 'message' => 'cURL Error: ' . $err];
    } else {
        $res = json_decode($response, true);
        if (isset($res['return']) && $res['return'] === true) {
            return ['success' => true, 'data' => $res];
        } else {
            return ['success' => false, 'message' => $res['message'] ?? 'Unknown error from Fast2SMS'];
        }
    }
}
