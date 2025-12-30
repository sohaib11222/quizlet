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
$assignment_id = isset($_GET['id']) ? intval($_GET['id']) : null;

try {
    // Check if assignments table exists
    $check_table = "SHOW TABLES LIKE 'assignments'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) === 0) {
        echo json_encode(['success' => true, 'assignments' => []]);
        exit();
    }
    
    if ($assignment_id) {
        // Get single assignment
        $assignment_id_escaped = mysqli_real_escape_string($conn, $assignment_id);
        $sql = "SELECT a.*, fs.title as set_title, fs.id as set_id
                FROM assignments a
                INNER JOIN flashcard_sets fs ON a.set_id = fs.id
                WHERE a.id = '$assignment_id_escaped' AND a.user_id = '$user_id'";
        
        $result = mysqli_query($conn, $sql);
        
        if (!$result || mysqli_num_rows($result) === 0) {
            echo json_encode(['success' => false, 'message' => 'Assignment not found']);
            exit();
        }
        
        $assignment = mysqli_fetch_assoc($result);
        echo json_encode(['success' => true, 'assignment' => $assignment]);
        
    } else {
        // Get all assignments for user
        $sql = "SELECT a.*, fs.title as set_title, fs.id as set_id
                FROM assignments a
                INNER JOIN flashcard_sets fs ON a.set_id = fs.id
                WHERE a.user_id = '$user_id'
                ORDER BY a.created_at DESC";
        
        $result = mysqli_query($conn, $sql);
        
        $assignments = [];
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $assignments[] = $row;
            }
        }
        
        echo json_encode(['success' => true, 'assignments' => $assignments]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

