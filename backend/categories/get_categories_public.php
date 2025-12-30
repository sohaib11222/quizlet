<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is logged in (but allow all logged-in users, not just admins)
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if categories table exists
$check_table = "SHOW TABLES LIKE 'categories'";
$result = mysqli_query($conn, $check_table);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => true, 'categories' => []]);
    exit();
}

// Check if flashcard_sets has category_id column
$check_column = "SHOW COLUMNS FROM flashcard_sets LIKE 'category_id'";
$column_result = mysqli_query($conn, $check_column);
$has_category_id = ($column_result && mysqli_num_rows($column_result) > 0);

// Get all categories
if ($has_category_id) {
    $sql = "SELECT c.*, 
            (SELECT COUNT(*) FROM flashcard_sets WHERE category_id = c.id) as set_count
            FROM categories c 
            ORDER BY c.name ASC";
} else {
    $sql = "SELECT c.*, 0 as set_count
            FROM categories c 
            ORDER BY c.name ASC";
}

$result = mysqli_query($conn, $sql);

if ($result) {
    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'icon' => $row['icon'],
            'color' => $row['color'],
            'description' => $row['description'],
            'set_count' => $row['set_count'] ?? 0,
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'categories' => $categories
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch categories: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

