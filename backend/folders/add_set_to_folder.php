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
$folder_id = isset($_POST['folder_id']) ? intval($_POST['folder_id']) : null;
$set_id = isset($_POST['set_id']) ? intval($_POST['set_id']) : null;

if (!$folder_id || !$set_id) {
    echo json_encode(['success' => false, 'message' => 'Folder ID and Set ID are required']);
    exit();
}

try {
    // Check if folder exists and belongs to user
    $folder_id_escaped = mysqli_real_escape_string($conn, $folder_id);
    $check_folder = "SELECT id FROM folders WHERE id = '$folder_id_escaped' AND user_id = '$user_id'";
    $folder_result = mysqli_query($conn, $check_folder);
    
    if (!$folder_result || mysqli_num_rows($folder_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Folder not found or you do not have permission']);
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
    
    // Check if folder_id column exists in flashcard_sets
    $check_folder_id = "SHOW COLUMNS FROM flashcard_sets LIKE 'folder_id'";
    $folder_id_result = mysqli_query($conn, $check_folder_id);
    $has_folder_id = ($folder_id_result && mysqli_num_rows($folder_id_result) > 0);
    
    if (!$has_folder_id) {
        // Add folder_id column if it doesn't exist
        $alter_sql = "ALTER TABLE flashcard_sets ADD COLUMN folder_id int(11) DEFAULT NULL AFTER editable_by";
        if (!mysqli_query($conn, $alter_sql)) {
            echo json_encode(['success' => false, 'message' => 'Failed to add folder_id column: ' . mysqli_error($conn)]);
            exit();
        }
    }
    
    // Update flashcard set to add it to folder
    $update_sql = "UPDATE flashcard_sets SET folder_id = '$folder_id_escaped' WHERE id = '$set_id_escaped'";
    
    if (mysqli_query($conn, $update_sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Flashcard set added to folder successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to add flashcard set to folder: ' . mysqli_error($conn)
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

