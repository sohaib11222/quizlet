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

// Get user ID
$user_id = getUserId();

try {
    // Check if folders table exists
    $check_tables = "SHOW TABLES LIKE 'folders'";
    $result_check = mysqli_query($conn, $check_tables);
    
    if (!$result_check || mysqli_num_rows($result_check) == 0) {
        echo json_encode([
            'success' => true,
            'folders' => [],
            'message' => 'Folders table not found. Run setup_folders.php to create it.'
        ]);
        exit();
    }
    
    // Check if flashcard_sets has folder_id column
    $check_folder_id = "SHOW COLUMNS FROM flashcard_sets LIKE 'folder_id'";
    $folder_id_result = mysqli_query($conn, $check_folder_id);
    $has_folder_id = ($folder_id_result && mysqli_num_rows($folder_id_result) > 0);
    
    // Get all folders for user with set count
    if ($has_folder_id) {
        $sql = "SELECT f.id, f.name, f.created_at, f.updated_at,
                (SELECT COUNT(*) FROM flashcard_sets WHERE folder_id = f.id) as set_count
                FROM folders f
                WHERE f.user_id = '$user_id' 
                ORDER BY f.created_at DESC";
    } else {
        $sql = "SELECT id, name, created_at, updated_at, 0 as set_count
                FROM folders 
                WHERE user_id = '$user_id' 
                ORDER BY created_at DESC";
    }
    
    $result = mysqli_query($conn, $sql);
    
    $folders = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $folders[] = [
                'id' => $row['id'],
                'name' => $row['name'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
                'set_count' => isset($row['set_count']) ? intval($row['set_count']) : 0
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'folders' => $folders
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

