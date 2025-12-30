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

// Get category_id parameter
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;

if (!$category_id) {
    echo json_encode(['success' => false, 'message' => 'Category ID is required']);
    exit();
}

// Get user ID and role
$user_id = getUserId();
$user_role = getUserRole();

try {
    // Check if category_id column exists
    $check_column = "SHOW COLUMNS FROM flashcard_sets LIKE 'category_id'";
    $column_result = mysqli_query($conn, $check_column);
    $has_category_id = ($column_result && mysqli_num_rows($column_result) > 0);
    
    if (!$has_category_id) {
        echo json_encode(['success' => true, 'sets' => []]);
        exit();
    }
    
    // Check if status column exists
    $check_status = "SHOW COLUMNS FROM flashcard_sets LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = ($status_result && mysqli_num_rows($status_result) > 0);
    
    // Build query based on user role
    if ($user_role === 'student') {
        // Students can only see approved sets OR their own sets
        if ($has_status) {
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count,
                    u.username as creator_username
                    FROM flashcard_sets fs
                    LEFT JOIN users u ON fs.user_id = u.id
                    WHERE fs.category_id = '$category_id' 
                    AND (fs.status = 'approved' OR fs.user_id = '$user_id')
                    ORDER BY fs.created_at DESC";
        } else {
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count,
                    u.username as creator_username
                    FROM flashcard_sets fs
                    LEFT JOIN users u ON fs.user_id = u.id
                    WHERE fs.category_id = '$category_id'
                    ORDER BY fs.created_at DESC";
        }
    } else {
        // Admins can see all sets
        $sql = "SELECT fs.*, 
                (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count,
                u.username as creator_username
                FROM flashcard_sets fs
                LEFT JOIN users u ON fs.user_id = u.id
                WHERE fs.category_id = '$category_id'
                ORDER BY fs.created_at DESC";
    }
    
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
            'description' => $row['description'] ?? '',
            'card_count' => intval($row['card_count']),
            'creator_username' => $row['creator_username'] ?? 'Unknown',
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at'] ?? null
        ];
    }
    
    echo json_encode([
        'success' => true,
        'sets' => $sets
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

