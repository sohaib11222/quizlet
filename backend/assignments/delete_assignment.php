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

if (!$assignment_id) {
    echo json_encode(['success' => false, 'message' => 'Assignment ID is required']);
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
    
    // Delete assignment
    $sql = "DELETE FROM assignments WHERE id = '$assignment_id_escaped' AND user_id = '$user_id'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Assignment deleted successfully'
        ]);
    } else {
        throw new Exception('Failed to delete assignment: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

