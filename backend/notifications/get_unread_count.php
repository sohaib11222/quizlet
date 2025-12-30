<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'count' => 0]);
    exit();
}

// Check if notifications table exists
$check_tables = "SHOW TABLES LIKE 'user_notifications'";
$result = mysqli_query($conn, $check_tables);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => true, 'count' => 0]);
    exit();
}

$user_id = getUserId();

try {
    $sql = "SELECT COUNT(*) as unread_count
            FROM user_notifications un
            INNER JOIN notifications n ON un.notification_id = n.id
            WHERE un.user_id = $user_id AND un.is_read = 0";
    
    $result = mysqli_query($conn, $sql);
    $count = 0;
    
    if ($result && $row = mysqli_fetch_assoc($result)) {
        $count = intval($row['unread_count']);
    }
    
    echo json_encode([
        'success' => true,
        'count' => $count
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'count' => 0
    ]);
}

mysqli_close($conn);
?>

