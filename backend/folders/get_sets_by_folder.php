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
$folder_id = isset($_GET['folder_id']) ? intval($_GET['folder_id']) : null;

if (!$folder_id) {
    echo json_encode(['success' => false, 'message' => 'Folder ID is required']);
    exit();
}

try {
    // Check if folder exists and belongs to user
    $folder_id_escaped = mysqli_real_escape_string($conn, $folder_id);
    $check_folder = "SELECT id, name FROM folders WHERE id = '$folder_id_escaped' AND user_id = '$user_id'";
    $folder_result = mysqli_query($conn, $check_folder);
    
    if (!$folder_result || mysqli_num_rows($folder_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Folder not found or you do not have permission']);
        exit();
    }
    
    $folder = mysqli_fetch_assoc($folder_result);
    
    // Check if folder_id column exists in flashcard_sets
    $check_folder_id = "SHOW COLUMNS FROM flashcard_sets LIKE 'folder_id'";
    $folder_id_result = mysqli_query($conn, $check_folder_id);
    $has_folder_id = ($folder_id_result && mysqli_num_rows($folder_id_result) > 0);
    
    if (!$has_folder_id) {
        echo json_encode([
            'success' => true,
            'sets' => [],
            'folder' => $folder
        ]);
        exit();
    }
    
    // Get user role
    $user_role = getUserRole();
    
    // Check if status column exists
    $check_status = "SHOW COLUMNS FROM flashcard_sets LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = ($status_result && mysqli_num_rows($status_result) > 0);
    
    // Build query
    $where_clause = "fs.folder_id = '$folder_id_escaped'";
    
    if ($user_role === 'student' && $has_status) {
        // Students can only see approved sets OR their own sets
        $where_clause .= " AND (fs.status = 'approved' OR fs.user_id = '$user_id')";
    }
    
    $sql = "SELECT fs.id, fs.title, fs.description, fs.status,
            (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) AS card_count,
            u.username AS creator_username
            FROM flashcard_sets fs
            LEFT JOIN users u ON u.id = fs.user_id
            WHERE $where_clause
            ORDER BY fs.created_at DESC";
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to fetch flashcard sets: ' . mysqli_error($conn)
        ]);
        exit();
    }
    
    $sets = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $sets[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'description' => $row['description'],
            'card_count' => (int)$row['card_count'],
            'creator_username' => $row['creator_username'] ?? 'Unknown',
            'status' => $row['status'] ?? 'pending'
        ];
    }
    
    echo json_encode([
        'success' => true,
        'sets' => $sets,
        'folder' => $folder
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

