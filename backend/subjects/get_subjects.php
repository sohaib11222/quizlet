<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if subjects table exists, create if not
$check_table = "SHOW TABLES LIKE 'subjects'";
$result = mysqli_query($conn, $check_table);
if (!$result || mysqli_num_rows($result) == 0) {
    // Create table
    $create_table = "CREATE TABLE IF NOT EXISTS `subjects` (
        `id` INT(11) NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(100) NOT NULL,
        `slug` VARCHAR(100) NOT NULL UNIQUE,
        `description` TEXT,
        `icon` VARCHAR(50) DEFAULT 'bi-grid',
        `color` VARCHAR(7) DEFAULT '#3b82f6',
        `image` VARCHAR(255) DEFAULT NULL,
        `is_active` TINYINT(1) DEFAULT 1,
        `display_order` INT(11) DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        INDEX `idx_slug` (`slug`),
        INDEX `idx_is_active` (`is_active`),
        INDEX `idx_display_order` (`display_order`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    if (!mysqli_query($conn, $create_table)) {
        echo json_encode(['success' => false, 'message' => 'Failed to create subjects table: ' . mysqli_error($conn)]);
        exit();
    }
} else {
    // Check if image column exists, add if not
    $check_column = "SHOW COLUMNS FROM subjects LIKE 'image'";
    $column_result = mysqli_query($conn, $check_column);
    if (!$column_result || mysqli_num_rows($column_result) == 0) {
        $add_column = "ALTER TABLE `subjects` ADD COLUMN `image` VARCHAR(255) DEFAULT NULL AFTER `color`";
        mysqli_query($conn, $add_column);
    }
}

// Get filter parameters
$is_active = isset($_GET['is_active']) ? intval($_GET['is_active']) : 1;
$include_inactive = isset($_GET['include_inactive']) && $_GET['include_inactive'] == '1';

// Build query
if ($include_inactive) {
    $sql = "SELECT * FROM subjects ORDER BY display_order ASC, name ASC";
} else {
    $sql = "SELECT * FROM subjects WHERE is_active = $is_active ORDER BY display_order ASC, name ASC";
}

$result = mysqli_query($conn, $sql);

if ($result) {
    $subjects = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $subjects[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'slug' => $row['slug'],
            'description' => $row['description'],
            'icon' => $row['icon'],
            'color' => $row['color'],
            'image' => $row['image'] ?? null,
            'is_active' => $row['is_active'],
            'display_order' => $row['display_order'],
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'subjects' => $subjects
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch subjects: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

