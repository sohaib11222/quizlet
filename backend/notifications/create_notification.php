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
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';
$type = isset($_POST['type']) ? $_POST['type'] : 'in-app';
$recipient_type = isset($_POST['recipient_type']) ? $_POST['recipient_type'] : 'all';
$schedule = isset($_POST['schedule']) ? $_POST['schedule'] : 'immediate';
$scheduled_at = isset($_POST['scheduled_at']) ? trim($_POST['scheduled_at']) : null;

// Validate input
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

if (!in_array($recipient_type, ['all', 'students', 'teachers', 'custom'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid recipient type']);
    exit();
}

// Get user ID
$user_id = getUserId();

// Check if notifications table exists
$check_tables = "SHOW TABLES LIKE 'notifications'";
$result = mysqli_query($conn, $check_tables);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Notifications table not found. Please run: backend/database/structure/setup_notifications.php'
    ]);
    exit();
}

try {
    // Prepare scheduled_at
    $scheduled_at_value = null;
    $status = 'active';
    
    if ($schedule === 'scheduled' && !empty($scheduled_at)) {
        $scheduled_at_value = date('Y-m-d H:i:s', strtotime($scheduled_at));
        $status = 'scheduled';
    } else {
        $status = 'active';
    }
    
    // Escape input
    $title_escaped = mysqli_real_escape_string($conn, $title);
    $message_escaped = mysqli_real_escape_string($conn, $message);
    $type_escaped = mysqli_real_escape_string($conn, $type);
    $recipient_type_escaped = mysqli_real_escape_string($conn, $recipient_type);
    
    // Insert notification
    $sql = "INSERT INTO notifications (title, message, type, recipient_type, status, scheduled_at, created_by) 
            VALUES ('$title_escaped', '$message_escaped', '$type_escaped', '$recipient_type_escaped', '$status', " . 
            ($scheduled_at_value ? "'$scheduled_at_value'" : "NULL") . ", $user_id)";
    
    if (mysqli_query($conn, $sql)) {
        $notification_id = mysqli_insert_id($conn);
        
        // If immediate send, create user_notifications entries
        if ($status === 'active' && $recipient_type !== 'custom') {
            // Get users based on recipient type
            $user_query = "SELECT id FROM users WHERE 1=1";
            if ($recipient_type === 'students') {
                $user_query .= " AND role = 'student'";
            } elseif ($recipient_type === 'teachers') {
                $user_query .= " AND role = 'admin'";
            }
            
            $users_result = mysqli_query($conn, $user_query);
            if ($users_result) {
                while ($user = mysqli_fetch_assoc($users_result)) {
                    $user_id_val = intval($user['id']);
                    $insert_user_notif = "INSERT INTO user_notifications (notification_id, user_id) 
                                         VALUES ($notification_id, $user_id_val)";
                    mysqli_query($conn, $insert_user_notif);
                }
            }
            
            // Update status to sent
            $update_sql = "UPDATE notifications SET status = 'sent', sent_at = NOW() WHERE id = $notification_id";
            mysqli_query($conn, $update_sql);
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Notification created successfully',
            'notification_id' => $notification_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create notification: ' . mysqli_error($conn)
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

