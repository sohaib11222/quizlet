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

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get form data
$notification_id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$type = isset($_POST['type']) ? $_POST['type'] : 'in-app';
$status = isset($_POST['status']) ? $_POST['status'] : 'active';

// Validate input
if ($notification_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid notification ID']);
    exit();
}

if (empty($title)) {
    echo json_encode(['success' => false, 'message' => 'Title is required']);
    exit();
}

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Message is required']);
    exit();
}

if (!in_array($type, ['email', 'push', 'in-app'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid notification type']);
    exit();
}

if (!in_array($status, ['active', 'inactive', 'sent', 'scheduled'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit();
}

try {
    // Check if notification exists
    $notification_id_escaped = mysqli_real_escape_string($conn, $notification_id);
    $check_sql = "SELECT id FROM notifications WHERE id = '$notification_id_escaped'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (!$check_result || mysqli_num_rows($check_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Notification not found']);
        exit();
    }
    
    // Escape input
    $title_escaped = mysqli_real_escape_string($conn, $title);
    $message_escaped = mysqli_real_escape_string($conn, $message);
    $type_escaped = mysqli_real_escape_string($conn, $type);
    $status_escaped = mysqli_real_escape_string($conn, $status);
    
    // Update notification
    $sql = "UPDATE notifications 
            SET title = '$title_escaped', 
                message = '$message_escaped', 
                type = '$type_escaped', 
                status = '$status_escaped'
            WHERE id = '$notification_id_escaped'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Notification updated successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update notification: ' . mysqli_error($conn)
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

