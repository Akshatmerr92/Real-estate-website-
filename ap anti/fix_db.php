<?php
require_once __DIR__ . '/config/database.php';

try {
    // Check if columns exist
    $stmt = $pdo->query("SHOW COLUMNS FROM testimonials");
    $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $toAdd = [];
    if (!in_array('phone', $columns)) {
        $toAdd[] = "ADD COLUMN phone VARCHAR(20) DEFAULT NULL AFTER email";
    }
    if (!in_array('designation', $columns)) {
        $toAdd[] = "ADD COLUMN designation VARCHAR(100) DEFAULT NULL AFTER phone";
    }
    if (!in_array('approved', $columns)) {
        $toAdd[] = "ADD COLUMN approved TINYINT(1) DEFAULT 0 AFTER rating";
    }

    if (!empty($toAdd)) {
        $sql = "ALTER TABLE testimonials " . implode(", ", $toAdd);
        $pdo->exec($sql);
        echo "Successfully updated 'testimonials' table. Added: " . implode(", ", array_map(function($c){ return explode(' ', $c)[2]; }, $toAdd)) . "<br>";
    } else {
        echo "Database schema for 'testimonials' is already up to date.<br>";
    }
    
    echo "Check completed successfully.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column 'phone' already exists.";
    } else {
        echo "Error adding column: " . $e->getMessage();
    }
}
?>
