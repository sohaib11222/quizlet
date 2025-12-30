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

// Get flashcard ID
$flashcard_id = isset($_POST['flashcard_id']) ? intval($_POST['flashcard_id']) : 0;
$user_id = getUserId();
$user_role = getUserRole();

if ($flashcard_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid flashcard ID']);
    exit();
}

try {
    $flashcard_id_escaped = mysqli_real_escape_string($conn, $flashcard_id);
    
    // Check if flashcard exists and get set info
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
        echo json_encode(['success' => false, 'message' => 'You do not have permission to delete this flashcard']);
        exit();
    }
    
    // Delete flashcard
    $sql = "DELETE FROM flashcards WHERE id = '$flashcard_id_escaped'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Flashcard deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete flashcard: ' . mysqli_error($conn)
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

