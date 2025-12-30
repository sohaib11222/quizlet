<?php
session_start();
require_once 'database/conn.php';
require_once 'sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get user ID
$user_id = getUserId();

// Get optional parameters
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20;

try {
    $recent_items = [];
    
    // Get recent flashcard sets
    $folders_table_exists = false;
    $check_folders = "SHOW TABLES LIKE 'folders'";
    $result_check = mysqli_query($conn, $check_folders);
    if ($result_check && mysqli_num_rows($result_check) > 0) {
        $folders_table_exists = true;
    }
    
    // Check if status column exists
    $check_status = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = mysqli_num_rows($status_result) > 0;
    
    // Get user role
    $user_role = getUserRole();
    
    // Build WHERE clause - students only see approved sets, admins see all their sets
    $where_clause = "fs.user_id = '$user_id'";
    if ($has_status && $user_role === 'student') {
        // Students can only see approved sets in recents
        $where_clause .= " AND fs.status = 'approved'";
    }
    
    // Get recent flashcard sets
    $sql_sets = "SELECT fs.id, fs.title, fs.created_at, 
                 (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count,
                 'flashcard_set' as type
                 FROM flashcard_sets fs 
                 WHERE $where_clause
                 ORDER BY fs.created_at DESC 
                 LIMIT $limit";
    
    $result_sets = mysqli_query($conn, $sql_sets);
    
    if ($result_sets) {
        while ($row = mysqli_fetch_assoc($result_sets)) {
            $recent_items[] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'type' => 'flashcard_set',
                'card_count' => $row['card_count'],
                'created_at' => $row['created_at'],
                'meta' => $row['card_count'] . ' cards • by you'
            ];
        }
    }
    
    // Get recent folders if table exists
    if ($folders_table_exists) {
        $sql_folders = "SELECT id, name, created_at, 'folder' as type
                       FROM folders 
                       WHERE user_id = '$user_id' 
                       ORDER BY created_at DESC 
                       LIMIT $limit";
        
        $result_folders = mysqli_query($conn, $sql_folders);
        
        if ($result_folders) {
            while ($row = mysqli_fetch_assoc($result_folders)) {
                $recent_items[] = [
                    'id' => $row['id'],
                    'title' => $row['name'],
                    'type' => 'folder',
                    'created_at' => $row['created_at'],
                    'meta' => 'Folder • by you'
                ];
            }
        }
    }
    
    // Sort all items by created_at (most recent first)
    usort($recent_items, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
    // Limit to requested number
    $recent_items = array_slice($recent_items, 0, $limit);
    
    echo json_encode([
        'success' => true,
        'items' => $recent_items
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

