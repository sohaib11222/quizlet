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

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get notification ID
$notification_id = isset($_POST['notification_id']) ? intval($_POST['notification_id']) : 0;
$user_id = getUserId();

if ($notification_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
    exit();
}

try {
    $notification_id_escaped = mysqli_real_escape_string($conn, $notification_id);
    
    // Update or insert user_notification
    $sql = "INSERT INTO user_notifications (notification_id, user_id, is_read, read_at) 
            VALUES ($notification_id_escaped, $user_id, 1, NOW())
            ON DUPLICATE KEY UPDATE is_read = 1, read_at = NOW()";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to mark notification as read: ' . mysqli_error($conn)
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

