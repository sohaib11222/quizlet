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

// Get user ID and role
$user_id = getUserId();
$user_role = getUserRole();

// Get form data
$set_id = isset($_POST['set_id']) ? intval($_POST['set_id']) : 0;
$term = isset($_POST['term']) ? trim($_POST['term']) : '';
$definition = isset($_POST['definition']) ? trim($_POST['definition']) : '';
$image_path = isset($_POST['image_path']) ? trim($_POST['image_path']) : null;

// Validate input
if ($set_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid set ID']);
    exit();
}

if (empty($term) && empty($definition)) {
    echo json_encode(['success' => false, 'message' => 'Term or definition is required']);
    exit();
}

try {
    // Check if set exists and get user_id
    $set_id_escaped = mysqli_real_escape_string($conn, $set_id);
    $check_sql = "SELECT id, user_id FROM flashcard_sets WHERE id = '$set_id_escaped'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (!$check_result || mysqli_num_rows($check_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Flashcard set not found']);
        exit();
    }
    
    $set_data = mysqli_fetch_assoc($check_result);
    $set_user_id = $set_data['user_id'];
    
    // Check permissions: user must own the set OR be admin
    if ($user_role !== 'admin' && $set_user_id != $user_id) {
        echo json_encode(['success' => false, 'message' => 'You do not have permission to add flashcards to this set']);
        exit();
    }
    
    // Check which columns exist
    $check_columns = "SHOW COLUMNS FROM `flashcards`";
    $columns_result = mysqli_query($conn, $check_columns);
    $existing_columns = [];
    while ($row = mysqli_fetch_assoc($columns_result)) {
        $existing_columns[] = $row['Field'];
    }
    
    $has_image = in_array('image', $existing_columns);
    $has_image_path = in_array('image_path', $existing_columns);
    $has_card_order = in_array('card_order', $existing_columns);
    $has_order_index = in_array('order_index', $existing_columns);
    
    $image_column_name = $has_image ? 'image' : ($has_image_path ? 'image_path' : null);
    $order_column_name = $has_order_index ? 'order_index' : ($has_card_order ? 'card_order' : null);
    
    // Get the next order number
    $order = 0;
    if ($order_column_name) {
        $max_order_sql = "SELECT MAX($order_column_name) as max_order FROM flashcards WHERE set_id = '$set_id_escaped'";
        $max_order_result = mysqli_query($conn, $max_order_sql);
        if ($max_order_result && $row = mysqli_fetch_assoc($max_order_result)) {
            $order = intval($row['max_order'] ?? 0) + 1;
        }
    }
    
    // Escape input
    $term_escaped = mysqli_real_escape_string($conn, $term);
    $definition_escaped = mysqli_real_escape_string($conn, $definition);
    $image_path_escaped = $image_path ? mysqli_real_escape_string($conn, $image_path) : null;
    
    // Build column list and values
    $columns = ['set_id', 'term', 'definition'];
    $values = ["'$set_id_escaped'", "'$term_escaped'", "'$definition_escaped'"];
    
    if ($image_column_name && $image_path_escaped) {
        $columns[] = $image_column_name;
        $values[] = "'$image_path_escaped'";
    }
    
    if ($order_column_name) {
        $columns[] = $order_column_name;
        $values[] = "'$order'";
    }
    
    $columns_str = '`' . implode('`, `', $columns) . '`';
    $values_str = implode(', ', $values);
    
    // Insert flashcard
    $sql = "INSERT INTO flashcards ($columns_str) VALUES ($values_str)";
    
    if (mysqli_query($conn, $sql)) {
        $flashcard_id = mysqli_insert_id($conn);
        echo json_encode([
            'success' => true,
            'message' => 'Flashcard added successfully',
            'flashcard_id' => $flashcard_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add flashcard: ' . mysqli_error($conn)
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

