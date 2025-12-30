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
$flashcard_id = isset($_POST['flashcard_id']) ? intval($_POST['flashcard_id']) : 0;
$term = isset($_POST['term']) ? trim($_POST['term']) : '';
$definition = isset($_POST['definition']) ? trim($_POST['definition']) : '';

// Validate input
if ($flashcard_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid flashcard ID']);
    exit();
}

if (empty($term) && empty($definition)) {
    echo json_encode(['success' => false, 'message' => 'Term or definition is required']);
    exit();
}

try {
    // Check if flashcard exists and get set_id
    $flashcard_id_escaped = mysqli_real_escape_string($conn, $flashcard_id);
    $check_sql = "SELECT f.id, f.set_id, fs.user_id 
                  FROM flashcards f
                  INNER JOIN flashcard_sets fs ON f.set_id = fs.id
                  WHERE f.id = '$flashcard_id_escaped'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (!$check_result || mysqli_num_rows($check_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Flashcard not found']);
        exit();
    }
    
    $flashcard_data = mysqli_fetch_assoc($check_result);
    $set_user_id = $flashcard_data['user_id'];
    
    // Check permissions: user must own the set OR be admin
    if ($user_role !== 'admin' && $set_user_id != $user_id) {
        echo json_encode(['success' => false, 'message' => 'You do not have permission to edit this flashcard']);
        exit();
    }
    
    // Escape input
    $term_escaped = mysqli_real_escape_string($conn, $term);
    $definition_escaped = mysqli_real_escape_string($conn, $definition);
    
    // Update flashcard
    $sql = "UPDATE flashcards 
            SET term = '$term_escaped', 
                definition = '$definition_escaped'
            WHERE id = '$flashcard_id_escaped'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Flashcard updated successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update flashcard: ' . mysqli_error($conn)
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

