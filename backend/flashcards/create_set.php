<?php
// Enable error reporting for debugging (remove in production)
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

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
$user_role = getUserRole();

// Check if tables exist
$check_tables = "SHOW TABLES LIKE 'flashcard_sets'";
$result = mysqli_query($conn, $check_tables);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Database tables not found. Please run the setup script: backend/database/structure/setup_flashcards.php'
    ]);
    exit();
}

// Check user limits before creating set (only for students, admins have unlimited)
if ($user_role === 'student') {
    $check_limits_table = "SHOW TABLES LIKE 'user_limits'";
    $limits_table_result = mysqli_query($conn, $check_limits_table);
    $has_limits_table = ($limits_table_result && mysqli_num_rows($limits_table_result) > 0);
    
    if ($has_limits_table) {
        // Get user's limit
        $role_escaped = mysqli_real_escape_string($conn, $user_role);
        $limit_sql = "SELECT max_sets FROM user_limits WHERE role = '$role_escaped'";
        $limit_result = mysqli_query($conn, $limit_sql);
        
        if ($limit_result && mysqli_num_rows($limit_result) > 0) {
            $limit_row = mysqli_fetch_assoc($limit_result);
            $max_sets = intval($limit_row['max_sets']);
            
            // Count current sets for this user (only approved sets count for students, or all sets if status column doesn't exist)
            $check_status = "SHOW COLUMNS FROM flashcard_sets LIKE 'status'";
            $status_result = mysqli_query($conn, $check_status);
            $has_status = ($status_result && mysqli_num_rows($status_result) > 0);
            
            if ($has_status) {
                // Count only approved sets for students
                $count_sql = "SELECT COUNT(*) as set_count FROM flashcard_sets WHERE user_id = '$user_id' AND status = 'approved'";
            } else {
                // If no status column, count all sets
                $count_sql = "SELECT COUNT(*) as set_count FROM flashcard_sets WHERE user_id = '$user_id'";
            }
            
            $count_result = mysqli_query($conn, $count_sql);
            
            if ($count_result) {
                $count_row = mysqli_fetch_assoc($count_result);
                $current_sets = intval($count_row['set_count']);
                
                if ($current_sets >= $max_sets) {
                    echo json_encode([
                        'success' => false,
                        'message' => "You have reached the maximum limit of $max_sets flashcard sets. Please contact an administrator to increase your limit."
                    ]);
                    exit();
                }
            }
        }
    }
}

// Get form data
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$visibility = isset($_POST['visibility']) ? $_POST['visibility'] : 'everyone';
$editable_by = isset($_POST['editable_by']) ? $_POST['editable_by'] : 'justme';
$category_id = isset($_POST['category_id']) ? intval($_POST['category_id']) : null;
$flashcards_json = isset($_POST['flashcards']) ? $_POST['flashcards'] : '[]';
$flashcards = json_decode($flashcards_json, true);

// Debug: Log received data (remove in production)
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid flashcards JSON: ' . json_last_error_msg(),
        'debug' => ['received' => $flashcards_json]
    ]);
    exit();
}

// Validate input
if (empty($title)) {
    echo json_encode(['success' => false, 'message' => 'Title is required']);
    exit();
}

if (empty($flashcards) || !is_array($flashcards)) {
    echo json_encode(['success' => false, 'message' => 'At least one flashcard is required']);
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
    // Insert flashcard set
    $title_escaped = mysqli_real_escape_string($conn, $title);
    $description_escaped = mysqli_real_escape_string($conn, $description);
    $visibility_escaped = mysqli_real_escape_string($conn, $visibility);
    $editable_by_escaped = mysqli_real_escape_string($conn, $editable_by);
    
    // Check if status column exists and set default status based on user role
    $check_status = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = mysqli_num_rows($status_result) > 0;
    
    // Check if category_id column exists
    $check_category = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'category_id'";
    $category_result = mysqli_query($conn, $check_category);
    $has_category = mysqli_num_rows($category_result) > 0;
    
    // Validate category_id if provided
    if ($category_id !== null && $category_id > 0) {
        $category_id_escaped = mysqli_real_escape_string($conn, $category_id);
        $check_category_exists = "SELECT id FROM categories WHERE id = '$category_id_escaped'";
        $category_check_result = mysqli_query($conn, $check_category_exists);
        if (!$category_check_result || mysqli_num_rows($category_check_result) == 0) {
            $category_id = null; // Invalid category, set to null
        }
    } else {
        $category_id = null;
    }
    
    // Get user role
    $user_role = getUserRole();
    
    // Set status: students default to 'pending', admins default to 'approved'
    $status = ($user_role === 'student') ? 'pending' : 'approved';
    
    // Build SQL query based on available columns
    $columns = ['user_id', 'title', 'description', 'visibility', 'editable_by'];
    $values = ["'$user_id'", "'$title_escaped'", "'$description_escaped'", "'$visibility_escaped'", "'$editable_by_escaped'"];
    
    if ($has_status) {
        $columns[] = 'status';
        $values[] = "'$status'";
    }
    
    if ($has_category && $category_id !== null) {
        $columns[] = 'category_id';
        $values[] = "'$category_id'";
    }
    
    $columns_str = '`' . implode('`, `', $columns) . '`';
    $values_str = implode(', ', $values);
    
    $sql_set = "INSERT INTO `flashcard_sets` ($columns_str) VALUES ($values_str)";
    
    if (!mysqli_query($conn, $sql_set)) {
        throw new Exception('Failed to create flashcard set: ' . mysqli_error($conn));
    }

    $set_id = mysqli_insert_id($conn);

    // Check which columns exist
    $check_columns = "SHOW COLUMNS FROM `flashcards`";
    $columns_result = mysqli_query($conn, $check_columns);
    $existing_columns = [];
    while ($row = mysqli_fetch_assoc($columns_result)) {
        $existing_columns[] = $row['Field'];
    }
    // Check for both 'image' and 'image_path' columns (database might have either)
    $has_image_column = in_array('image', $existing_columns) || in_array('image_path', $existing_columns);
    $image_column_name = in_array('image', $existing_columns) ? 'image' : 'image_path';
    $has_card_order = in_array('card_order', $existing_columns) || in_array('order_index', $existing_columns);
    $order_column_name = in_array('order_index', $existing_columns) ? 'order_index' : 'card_order';

    // Insert flashcards
    $order = 0;
    foreach ($flashcards as $card) {
        $term = isset($card['term']) ? mysqli_real_escape_string($conn, trim($card['term'])) : '';
        $definition = isset($card['definition']) ? mysqli_real_escape_string($conn, trim($card['definition'])) : '';
        // Get image path from either 'image_path' or 'image' key
        $image_path = isset($card['image_path']) ? trim($card['image_path']) : (isset($card['image']) ? trim($card['image']) : null);
        $image_path = $image_path ? mysqli_real_escape_string($conn, $image_path) : null;

        // Skip empty cards
        if (empty($term) && empty($definition)) {
            continue;
        }

        // Build column list and values based on what exists
        $columns = ['set_id', 'term', 'definition'];
        $values = ["'$set_id'", "'$term'", "'$definition'"];
        
        // Add image column if it exists and image_path is provided
        if ($has_image_column && $image_path) {
            $columns[] = $image_column_name;
            $values[] = "'$image_path'";
        }
        
        // Add order column if it exists
        if ($has_card_order) {
            $columns[] = $order_column_name;
            $values[] = "'$order'";
        }

        $columns_str = '`' . implode('`, `', $columns) . '`';
        $values_str = implode(', ', $values);
        
        $sql_card = "INSERT INTO `flashcards` ($columns_str) VALUES ($values_str)";
        
        if (!mysqli_query($conn, $sql_card)) {
            throw new Exception('Failed to create flashcard: ' . mysqli_error($conn) . ' | SQL: ' . $sql_card);
        }

        $order++;
    }

    // Commit transaction
    mysqli_commit($conn);

    $response = [
        'success' => true,
        'message' => 'Flashcard set created successfully',
        'set_id' => $set_id
    ];
    
    // Warn if image column is missing
    if (!$has_image_column) {
        $response['warning'] = 'Image column (image or image_path) not found. Images will not be saved.';
    } else {
        $response['image_column'] = $image_column_name;
    }
    
    echo json_encode($response);

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($conn);
    error_log('Flashcard create error: ' . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'debug' => [
            'user_id' => $user_id,
            'title' => $title,
            'flashcards_count' => is_array($flashcards) ? count($flashcards) : 0
        ]
    ]);
}

mysqli_close($conn);
?>

