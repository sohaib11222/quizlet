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

// Get optional parameters
$set_id = isset($_GET['set_id']) ? intval($_GET['set_id']) : null;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 20;

try {
    if ($set_id) {
        // Get user role
        $user_role = getUserRole();
        
        // Get specific set with flashcards
        // Students can only see approved sets OR their own sets (regardless of status)
        // Admins can see all sets
        if ($user_role === 'student') {
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                    FROM flashcard_sets fs 
                    WHERE fs.id = '$set_id' AND (fs.status = 'approved' OR fs.user_id = '$user_id')";
        } else {
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                    FROM flashcard_sets fs 
                    WHERE fs.id = '$set_id'";
        }
        
        $result = mysqli_query($conn, $sql);
        
        if (!$result || mysqli_num_rows($result) === 0) {
            echo json_encode(['success' => false, 'message' => 'Flashcard set not found or not approved']);
            exit();
        }

        $set = mysqli_fetch_assoc($result);

        // Get flashcards for this set
        $sql_cards = "SELECT * FROM flashcards WHERE set_id = '$set_id' ORDER BY card_order ASC";
        $result_cards = mysqli_query($conn, $sql_cards);
        
        $flashcards = [];
        while ($card = mysqli_fetch_assoc($result_cards)) {
            $flashcards[] = [
                'id' => $card['id'],
                'term' => $card['term'],
                'definition' => $card['definition'],
                'image_path' => $card['image_path'],
                'card_order' => $card['card_order']
            ];
        }

        $set['flashcards'] = $flashcards;

        echo json_encode([
            'success' => true,
            'set' => $set
        ]);

    } else {
        // Get user role
        $user_role = getUserRole();
        
        // For students (non-admin), only show approved sets (so pending/rejected sets don't show in library)
        // For admins, show all their sets regardless of status
        if ($user_role === 'student') {
            // Students can only see approved sets in library/dashboard
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                    FROM flashcard_sets fs 
                    WHERE fs.user_id = '$user_id' AND fs.status = 'approved'
                    ORDER BY fs.created_at DESC 
                    LIMIT $limit";
        } else {
            // Admins can see all their sets regardless of status
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                    FROM flashcard_sets fs 
                    WHERE fs.user_id = '$user_id' 
                    ORDER BY fs.created_at DESC 
                    LIMIT $limit";
        }
        
        $result = mysqli_query($conn, $sql);
        
        $sets = [];
        while ($row = mysqli_fetch_assoc($result)) {
            // Get creator username
            $creator_id = $row['user_id'];
            $creator_username = 'Unknown';
            if ($creator_id) {
                $creator_query = mysqli_query($conn, "SELECT username FROM users WHERE id = '$creator_id'");
                if ($creator_query && $creator_row = mysqli_fetch_assoc($creator_query)) {
                    $creator_username = $creator_row['username'];
                }
            }
            
            $sets[] = [
                'id' => $row['id'],
                'title' => $row['title'],
                'description' => $row['description'],
                'visibility' => $row['visibility'],
                'editable_by' => $row['editable_by'],
                'card_count' => $row['card_count'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at'],
                'status' => $row['status'] ?? 'pending',
                'user_id' => $row['user_id'],
                'creator_username' => $creator_username
            ];
        }

        echo json_encode([
            'success' => true,
            'sets' => $sets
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

