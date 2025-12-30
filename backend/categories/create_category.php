<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || getUserRole() !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Check if categories table exists, create if not
$check_table = "SHOW TABLES LIKE 'categories'";
$result = mysqli_query($conn, $check_table);
if (!$result || mysqli_num_rows($result) == 0) {
    // Create table
    $create_table = "CREATE TABLE IF NOT EXISTS `categories` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `icon` varchar(50) NOT NULL,
        `color` varchar(20) NOT NULL,
        `description` text DEFAULT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `created_at` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!mysqli_query($conn, $create_table)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Failed to create categories table: ' . mysqli_error($conn)
        ]);
        exit();
    }
}

// Get form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$icon = isset($_POST['icon']) ? trim($_POST['icon']) : '';
$color = isset($_POST['color']) ? trim($_POST['color']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

// Validate input
if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Category name is required']);
    exit();
}

if (empty($icon)) {
    echo json_encode(['success' => false, 'message' => 'Icon is required']);
    exit();
}

if (empty($color)) {
    echo json_encode(['success' => false, 'message' => 'Color is required']);
    exit();
}

// Escape input
$name_escaped = mysqli_real_escape_string($conn, $name);
$icon_escaped = mysqli_real_escape_string($conn, $icon);
$color_escaped = mysqli_real_escape_string($conn, $color);
$description_escaped = mysqli_real_escape_string($conn, $description);

// Check if category name already exists
$check_sql = "SELECT id FROM categories WHERE name = '$name_escaped'";
$check_result = mysqli_query($conn, $check_sql);
if ($check_result && mysqli_num_rows($check_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'Category name already exists']);
    exit();
}

// Insert category
$sql = "INSERT INTO `categories` (`name`, `icon`, `color`, `description`) 
        VALUES ('$name_escaped', '$icon_escaped', '$color_escaped', '$description_escaped')";

if (mysqli_query($conn, $sql)) {
    $category_id = mysqli_insert_id($conn);
    
    echo json_encode([
        'success' => true,
        'message' => 'Category created successfully',
        'category_id' => $category_id,
        'category' => [
            'id' => $category_id,
            'name' => $name,
            'icon' => $icon,
            'color' => $color,
            'description' => $description,
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create category: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

