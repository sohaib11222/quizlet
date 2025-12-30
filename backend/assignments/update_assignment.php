<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = getUserId();
$assignment_id = isset($_POST['id']) ? intval($_POST['id']) : null;
$set_id = isset($_POST['set_id']) ? intval($_POST['set_id']) : null;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$note = isset($_POST['note']) ? trim($_POST['note']) : '';
$activity_type = isset($_POST['activity_type']) ? $_POST['activity_type'] : 'learn';
$starts_at = isset($_POST['starts_at']) ? $_POST['starts_at'] : '';
$due_at = isset($_POST['due_at']) ? $_POST['due_at'] : '';

// Validation
if (!$assignment_id || !$set_id || empty($title) || empty($starts_at) || empty($due_at)) {
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
    exit();
}

// Validate activity type
$valid_types = ['learn', 'flashcards', 'test', 'match'];
if (!in_array($activity_type, $valid_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid activity type']);
    exit();
}

// Validate dates
$starts_datetime = DateTime::createFromFormat('Y-m-d H:i:s', $starts_at);
$due_datetime = DateTime::createFromFormat('Y-m-d H:i:s', $due_at);

if (!$starts_datetime || !$due_datetime) {
    echo json_encode(['success' => false, 'message' => 'Invalid date format']);
    exit();
}

if ($due_datetime <= $starts_datetime) {
    echo json_encode(['success' => false, 'message' => 'Due date must be after start date']);
    exit();
}

try {
    // Check if assignment exists and belongs to user
    $assignment_id_escaped = mysqli_real_escape_string($conn, $assignment_id);
    $check_assignment = "SELECT id FROM assignments WHERE id = '$assignment_id_escaped' AND user_id = '$user_id'";
    $assignment_result = mysqli_query($conn, $check_assignment);
    
    if (!$assignment_result || mysqli_num_rows($assignment_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Assignment not found or you do not have permission']);
        exit();
    }
    
    // Check if set exists
    $set_id_escaped = mysqli_real_escape_string($conn, $set_id);
    $check_set = "SELECT id FROM flashcard_sets WHERE id = '$set_id_escaped'";
    $set_result = mysqli_query($conn, $check_set);
    
    if (!$set_result || mysqli_num_rows($set_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Flashcard set not found']);
        exit();
    }
    
    // Escape inputs
    $title_escaped = mysqli_real_escape_string($conn, $title);
    $note_escaped = mysqli_real_escape_string($conn, $note);
    $starts_at_escaped = mysqli_real_escape_string($conn, $starts_at);
    $due_at_escaped = mysqli_real_escape_string($conn, $due_at);
    
    // Update assignment
    $sql = "UPDATE assignments 
            SET set_id = '$set_id_escaped', 
                title = '$title_escaped', 
                note = '$note_escaped', 
                activity_type = '$activity_type', 
                starts_at = '$starts_at_escaped', 
                due_at = '$due_at_escaped'
            WHERE id = '$assignment_id_escaped' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Assignment updated successfully'
        ]);
    } else {
        throw new Exception('Failed to update assignment: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

