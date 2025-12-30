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

// Get category ID
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($category_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
    exit();
}

// Get category
$category_id_escaped = mysqli_real_escape_string($conn, $category_id);
$sql = "SELECT * FROM categories WHERE id = '$category_id_escaped'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $category = mysqli_fetch_assoc($result);
    
    echo json_encode([
        'success' => true,
        'category' => [
            'id' => $category['id'],
            'name' => $category['name'],
            'icon' => $category['icon'],
            'color' => $category['color'],
            'description' => $category['description'],
            'created_at' => $category['created_at'],
            'updated_at' => $category['updated_at']
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Category not found'
    ]);
}

mysqli_close($conn);
?>

