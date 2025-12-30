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

// Get form data
$category_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$icon = isset($_POST['icon']) ? trim($_POST['icon']) : '';
$color = isset($_POST['color']) ? trim($_POST['color']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

// Validate input
if ($category_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
    exit();
}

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
$category_id_escaped = mysqli_real_escape_string($conn, $category_id);
$name_escaped = mysqli_real_escape_string($conn, $name);
$icon_escaped = mysqli_real_escape_string($conn, $icon);
$color_escaped = mysqli_real_escape_string($conn, $color);
$description_escaped = mysqli_real_escape_string($conn, $description);

// Check if category exists
$check_sql = "SELECT id FROM categories WHERE id = '$category_id_escaped'";
$check_result = mysqli_query($conn, $check_sql);
if (!$check_result || mysqli_num_rows($check_result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Category not found']);
    exit();
}

// Check if category name already exists (excluding current category)
$check_name_sql = "SELECT id FROM categories WHERE name = '$name_escaped' AND id != '$category_id_escaped'";
$check_name_result = mysqli_query($conn, $check_name_sql);
if ($check_name_result && mysqli_num_rows($check_name_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'Category name already exists']);
    exit();
}

// Update category
$sql = "UPDATE categories 
        SET name = '$name_escaped', 
            icon = '$icon_escaped', 
            color = '$color_escaped', 
            description = '$description_escaped',
            updated_at = CURRENT_TIMESTAMP
        WHERE id = '$category_id_escaped'";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Category updated successfully',
        'category' => [
            'id' => $category_id,
            'name' => $name,
            'icon' => $icon,
            'color' => $color,
            'description' => $description
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update category: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

