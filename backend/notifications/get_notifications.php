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

// Check if notifications table exists
$check_tables = "SHOW TABLES LIKE 'notifications'";
$result = mysqli_query($conn, $check_tables);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Notifications table not found. Please run: backend/database/structure/setup_notifications.php',
        'notifications' => []
    ]);
    exit();
}

$user_id = getUserId();
$user_role = getUserRole();
$is_admin = isAdmin();

try {
    // If admin, get all notifications for management
    if ($is_admin && isset($_GET['admin']) && $_GET['admin'] == '1') {
        $sql = "SELECT n.*, u.username as created_by_name,
                (SELECT COUNT(*) FROM user_notifications un WHERE un.notification_id = n.id) as recipient_count,
                (SELECT COUNT(*) FROM user_notifications un WHERE un.notification_id = n.id AND un.is_read = 1) as read_count
                FROM notifications n
                LEFT JOIN users u ON n.created_by = u.id
                ORDER BY n.created_at DESC";
    } else {
        // For regular users, get their notifications
        $sql = "SELECT n.*, un.is_read, un.read_at
                FROM notifications n
                INNER JOIN user_notifications un ON n.id = un.notification_id
                WHERE un.user_id = $user_id
                ORDER BY n.created_at DESC
                LIMIT 50";
    }
    
    $result = mysqli_query($conn, $sql);
    $notifications = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $notifications[] = $row;
        }
    }
    
    echo json_encode([
        'success' => true,
        'notifications' => $notifications
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'notifications' => []
    ]);
}

mysqli_close($conn);
?>

