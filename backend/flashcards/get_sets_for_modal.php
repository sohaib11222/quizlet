<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

// Auth
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id   = getUserId();
$user_role = getUserRole();
$tab       = $_GET['tab'] ?? 'recents';

try {

    // Check if status column exists
    $check_status = mysqli_query($conn, "SHOW COLUMNS FROM flashcard_sets LIKE 'status'");
    $has_status = ($check_status && mysqli_num_rows($check_status) > 0);
    
    $sql = "
        SELECT fs.id, fs.title, fs.status,
               (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) AS card_count,
               u.username AS creator_username
        FROM flashcard_sets fs
        LEFT JOIN users u ON u.id = fs.user_id
        WHERE 1=1
    ";

    if ($tab === 'library') {
        // User's own sets
        $sql .= " AND fs.user_id = '$user_id'";
    }
    elseif ($tab === 'others') {
        // Other users' sets - only approved ones
        if ($has_status) {
            $sql .= " AND fs.user_id != '$user_id' AND fs.status = 'approved'";
        } else {
            $sql .= " AND fs.user_id != '$user_id'";
        }
    }
    else {
        // Recents - all approved sets or user's own sets
        if ($user_role === 'student' && $has_status) {
            $sql .= " AND (fs.status = 'approved' OR fs.user_id = '$user_id')";
        } elseif ($has_status) {
            // For admins, show all approved sets
            $sql .= " AND fs.status = 'approved'";
        }
    }

    $sql .= " ORDER BY fs.created_at DESC LIMIT 100";

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
        exit();
    }

    $sets = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $sets[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'card_count' => (int)$row['card_count'],
            'creator_username' => $row['creator_username'] ?? 'Unknown',
            'status' => $row['status'] ?? 'pending'
        ];
    }

    echo json_encode(['success' => true, 'sets' => $sets]);

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($conn);
