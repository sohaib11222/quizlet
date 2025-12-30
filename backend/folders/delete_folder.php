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

// Check if request is POST or DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && $_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get user ID
$user_id = getUserId();

// Get folder ID from POST or DELETE request
$folder_id = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $folder_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
} else {
    // For DELETE method, get from URL or body
    $folder_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    if ($folder_id === 0) {
        $input = json_decode(file_get_contents('php://input'), true);
        $folder_id = isset($input['id']) ? intval($input['id']) : 0;
    }
}

if ($folder_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid folder ID']);
    exit();
}

try {
    // Check if folders table exists
    $check_tables = "SHOW TABLES LIKE 'folders'";
    $result_check = mysqli_query($conn, $check_tables);
    
    if (!$result_check || mysqli_num_rows($result_check) == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Folders table not found'
        ]);
        exit();
    }
    
    // Check if folder exists and belongs to user
    $folder_id_escaped = mysqli_real_escape_string($conn, $folder_id);
    $check_sql = "SELECT id, user_id FROM folders WHERE id = '$folder_id_escaped' AND user_id = '$user_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (!$check_result || mysqli_num_rows($check_result) == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Folder not found or you do not have permission to delete it'
        ]);
        exit();
    }
    
    // Check if flashcard_sets has folder_id column and update sets to remove folder reference
    $check_folder_id = "SHOW COLUMNS FROM flashcard_sets LIKE 'folder_id'";
    $folder_id_result = mysqli_query($conn, $check_folder_id);
    $has_folder_id = ($folder_id_result && mysqli_num_rows($folder_id_result) > 0);
    
    if ($has_folder_id) {
        // Remove folder_id from all sets in this folder (set to NULL)
        $update_sets_sql = "UPDATE flashcard_sets SET folder_id = NULL WHERE folder_id = '$folder_id_escaped'";
        mysqli_query($conn, $update_sets_sql);
    }
    
    // Delete the folder
    $delete_sql = "DELETE FROM folders WHERE id = '$folder_id_escaped' AND user_id = '$user_id'";
    $delete_result = mysqli_query($conn, $delete_sql);
    
    if ($delete_result) {
        echo json_encode([
            'success' => true,
            'message' => 'Folder deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete folder: ' . mysqli_error($conn)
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

