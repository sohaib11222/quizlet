<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

$code = isset($_GET['code']) ? trim($_GET['code']) : '';
$code = isset($_POST['code']) ? trim($_POST['code']) : $code;

if (empty($code)) {
    echo json_encode(['success' => false, 'message' => 'Join code is required']);
    exit();
}

try {
    // Find assignment by share_link
    $code_escaped = mysqli_real_escape_string($conn, $code);
    $assignment_query = "SELECT id, title, set_id, activity_type, starts_at, due_at 
                         FROM assignments 
                         WHERE share_link = '$code_escaped'";
    $assignment_result = mysqli_query($conn, $assignment_query);
    
    if (!$assignment_result || mysqli_num_rows($assignment_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid join code']);
        exit();
    }
    
    $assignment = mysqli_fetch_assoc($assignment_result);
    $assignment_id = $assignment['id'];
    
    // Get user info (if logged in)
    $user_id = null;
    $email = null;
    
    if (isLoggedIn()) {
        $user_id = getUserId();
        $user_query = "SELECT email FROM users WHERE id = '$user_id'";
        $user_result = mysqli_query($conn, $user_query);
        if ($user_result && $user_row = mysqli_fetch_assoc($user_result)) {
            $email = $user_row['email'];
        }
    } else {
        // If not logged in, try to get email from POST
        $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    }
    
    // Check if tables exist, create if not
    $check_participants = "SHOW TABLES LIKE 'assignment_participants'";
    $participants_result = mysqli_query($conn, $check_participants);
    
    if (!$participants_result || mysqli_num_rows($participants_result) === 0) {
        $create_participants = "CREATE TABLE IF NOT EXISTS `assignment_participants` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `assignment_id` int(11) NOT NULL,
            `user_id` int(11) DEFAULT NULL,
            `email` varchar(255) DEFAULT NULL,
            `joined_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `assignment_id` (`assignment_id`),
            KEY `user_id` (`user_id`),
            KEY `email` (`email`),
            CONSTRAINT `fk_participants_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        mysqli_query($conn, $create_participants);
    }
    
    // Check if already joined
    $check_joined = "SELECT id FROM assignment_participants 
                     WHERE assignment_id = '$assignment_id' 
                     AND (";
    $conditions = [];
    if ($user_id) {
        $user_id_escaped = mysqli_real_escape_string($conn, $user_id);
        $conditions[] = "user_id = '$user_id_escaped'";
    }
    if ($email) {
        $email_escaped = mysqli_real_escape_string($conn, $email);
        $conditions[] = "email = '$email_escaped'";
    }
    
    if (empty($conditions)) {
        echo json_encode(['success' => false, 'message' => 'User identification required']);
        exit();
    }
    
    $check_joined .= implode(' OR ', $conditions) . ")";
    $joined_result = mysqli_query($conn, $check_joined);
    
    if ($joined_result && mysqli_num_rows($joined_result) > 0) {
        // Already joined, return success
        echo json_encode([
            'success' => true,
            'message' => 'Already joined',
            'assignment' => $assignment
        ]);
        exit();
    }
    
    // Record participation
    $user_id_value = $user_id ? "'" . mysqli_real_escape_string($conn, $user_id) . "'" : "NULL";
    $email_value = $email ? "'" . mysqli_real_escape_string($conn, $email) . "'" : "NULL";
    
    $insert_participant = "INSERT INTO assignment_participants (assignment_id, user_id, email) 
                           VALUES ('$assignment_id', $user_id_value, $email_value)";
    
    if (mysqli_query($conn, $insert_participant)) {
        echo json_encode([
            'success' => true,
            'message' => 'Successfully joined activity',
            'assignment' => $assignment
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to join activity: ' . mysqli_error($conn)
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

