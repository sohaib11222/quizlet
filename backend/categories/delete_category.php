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

// Get category ID
$category_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($category_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid category ID']);
    exit();
}

// Escape input
$category_id_escaped = mysqli_real_escape_string($conn, $category_id);

// Check if category exists
$check_sql = "SELECT id FROM categories WHERE id = '$category_id_escaped'";
$check_result = mysqli_query($conn, $check_sql);
if (!$check_result || mysqli_num_rows($check_result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Category not found']);
    exit();
}

// Check if flashcard_sets has category_id column
$check_column = "SHOW COLUMNS FROM flashcard_sets LIKE 'category_id'";
$column_result = mysqli_query($conn, $check_column);
$has_category_id = ($column_result && mysqli_num_rows($column_result) > 0);

// Check if category is being used by any flashcard sets
if ($has_category_id) {
    $check_usage_sql = "SELECT COUNT(*) as count FROM flashcard_sets WHERE category_id = '$category_id_escaped'";
    $check_usage_result = mysqli_query($conn, $check_usage_sql);
    if ($check_usage_result) {
        $usage = mysqli_fetch_assoc($check_usage_result);
        if ($usage['count'] > 0) {
            echo json_encode([
                'success' => false, 
                'message' => 'Cannot delete category. It is being used by ' . $usage['count'] . ' flashcard set(s).'
            ]);
            exit();
        }
    }
}

// Delete category
$sql = "DELETE FROM categories WHERE id = '$category_id_escaped'";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Category deleted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete category: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

