<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get notification ID
$notification_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($notification_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
    exit();
}

try {
    $notification_id_escaped = mysqli_real_escape_string($conn, $notification_id);
    
    $sql = "SELECT n.*, u.username as created_by_name
            FROM notifications n
            LEFT JOIN users u ON n.created_by = u.id
            WHERE n.id = '$notification_id_escaped'";
    
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $notification = mysqli_fetch_assoc($result);
        echo json_encode([
            'success' => true,
            'notification' => $notification
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Notification not found'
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

