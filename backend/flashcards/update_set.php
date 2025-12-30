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

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get user ID
$user_id = getUserId();

// Get form data
$set_id = isset($_POST['set_id']) ? intval($_POST['set_id']) : 0;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$visibility = isset($_POST['visibility']) ? $_POST['visibility'] : 'everyone';
$editable_by = isset($_POST['editable_by']) ? $_POST['editable_by'] : 'justme';
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;
$flashcards = isset($_POST['flashcards']) ? json_decode($_POST['flashcards'], true) : [];

// Validate input
if ($set_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid set ID']);
    exit();
}

if (empty($title)) {
    echo json_encode(['success' => false, 'message' => 'Title is required']);
    exit();
}

// Check if set exists and if user has permission to edit
// Superadmin (admin role) can edit any set, regular users can only edit their own
$user_role = getUserRole();
$check_sql = "SELECT id, user_id FROM flashcard_sets WHERE id = '$set_id'";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Flashcard set not found']);
    exit();
}

$set_data = mysqli_fetch_assoc($check_result);
// Only allow edit if user is admin (superadmin) or if set belongs to user
if ($user_role !== 'admin' && $set_data['user_id'] != $user_id) {
    echo json_encode(['success' => false, 'message' => 'Access denied']);
    exit();
}

// Validate visibility and editable_by values
$valid_visibility = ['everyone', 'classes', 'password', 'justme'];
$valid_editable = ['justme', 'everyone', 'classes'];

if (!in_array($visibility, $valid_visibility)) {
    $visibility = 'everyone';
}

if (!in_array($editable_by, $valid_editable)) {
    $editable_by = 'justme';
}

// Start transaction
mysqli_begin_transaction($conn);

try {
    // Update flashcard set
    $title_escaped = mysqli_real_escape_string($conn, $title);
    $description_escaped = mysqli_real_escape_string($conn, $description);
    $visibility_escaped = mysqli_real_escape_string($conn, $visibility);
    $editable_by_escaped = mysqli_real_escape_string($conn, $editable_by);
    
    // Check if category_id column exists
    $check_category = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'category_id'";
    $category_result = mysqli_query($conn, $check_category);
    $has_category = mysqli_num_rows($category_result) > 0;
    
    // Validate category_id if provided
    if ($category_id !== null && $category_id > 0 && $has_category) {
        $category_id_escaped = mysqli_real_escape_string($conn, $category_id);
        $check_category_exists = "SELECT id FROM categories WHERE id = '$category_id_escaped'";
        $category_check_result = mysqli_query($conn, $check_category_exists);
        if (!$category_check_result || mysqli_num_rows($category_check_result) == 0) {
            $category_id = null; // Invalid category, set to null
        }
    } else {
        $category_id = null;
    }
    
    // Build UPDATE query
    $update_fields = [
        "`title` = '$title_escaped'",
        "`description` = '$description_escaped'",
        "`visibility` = '$visibility_escaped'",
        "`editable_by` = '$editable_by_escaped'"
    ];
    
    if ($has_category) {
        if ($category_id !== null) {
            $update_fields[] = "`category_id` = '$category_id'";
        } else {
            $update_fields[] = "`category_id` = NULL";
        }
    }
    
    $update_fields_str = implode(', ', $update_fields);
    
    // Only check user_id if not admin (superadmin can edit any set)
    $where_clause = ($user_role === 'admin') ? "WHERE `id` = '$set_id'" : "WHERE `id` = '$set_id' AND `user_id` = '$user_id'";
    
    $sql_set = "UPDATE `flashcard_sets` 
                SET $update_fields_str
                $where_clause";
    
    if (!mysqli_query($conn, $sql_set)) {
        throw new Exception('Failed to update flashcard set: ' . mysqli_error($conn));
    }

    // Delete existing flashcards
    $sql_delete = "DELETE FROM flashcards WHERE set_id = '$set_id'";
    if (!mysqli_query($conn, $sql_delete)) {
        throw new Exception('Failed to delete existing flashcards: ' . mysqli_error($conn));
    }

    // Check which columns exist
    $check_columns = "SHOW COLUMNS FROM `flashcards`";
    $columns_result = mysqli_query($conn, $check_columns);
    $existing_columns = [];
    while ($row = mysqli_fetch_assoc($columns_result)) {
        $existing_columns[] = $row['Field'];
    }
    $has_image_column = in_array('image_path', $existing_columns);
    $has_card_order = in_array('card_order', $existing_columns);

    // Insert updated flashcards
    if (!empty($flashcards) && is_array($flashcards)) {
        $order = 0;
        foreach ($flashcards as $card) {
            $term = isset($card['term']) ? mysqli_real_escape_string($conn, trim($card['term'])) : '';
            $definition = isset($card['definition']) ? mysqli_real_escape_string($conn, trim($card['definition'])) : '';
            $image_path = isset($card['image_path']) ? mysqli_real_escape_string($conn, $card['image_path']) : null;

            // Skip empty cards
            if (empty($term) && empty($definition)) {
                continue;
            }

            // Build column list and values based on what exists
            $columns = ['set_id', 'term', 'definition'];
            $values = ["'$set_id'", "'$term'", "'$definition'"];
            
            if ($has_image_column) {
                $columns[] = 'image_path';
                $values[] = $image_path ? "'$image_path'" : 'NULL';
            }
            
            if ($has_card_order) {
                $columns[] = 'card_order';
                $values[] = "'$order'";
            }

            $columns_str = '`' . implode('`, `', $columns) . '`';
            $values_str = implode(', ', $values);
            
            $sql_card = "INSERT INTO `flashcards` ($columns_str) VALUES ($values_str)";
            
            if (!mysqli_query($conn, $sql_card)) {
                throw new Exception('Failed to update flashcard: ' . mysqli_error($conn));
            }

            $order++;
        }
    }

    // Commit transaction
    mysqli_commit($conn);

    echo json_encode([
        'success' => true,
        'message' => 'Flashcard set updated successfully'
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

