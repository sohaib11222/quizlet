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

// Get set ID
$set_id = isset($_POST['set_id']) ? intval($_POST['set_id']) : 0;

if ($set_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid set ID']);
    exit();
}

// Check if set belongs to user
$check_sql = "SELECT id FROM flashcard_sets WHERE id = '$set_id' AND user_id = '$user_id'";
$check_result = mysqli_query($conn, $check_sql);

if (!$check_result || mysqli_num_rows($check_result) === 0) {
    echo json_encode(['success' => false, 'message' => 'Flashcard set not found or access denied']);
    exit();
}

// Delete set (cascade will delete flashcards automatically)
$sql = "DELETE FROM flashcard_sets WHERE id = '$set_id' AND user_id = '$user_id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Flashcard set deleted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete flashcard set: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

