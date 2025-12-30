<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$assignment_id = isset($_POST['assignment_id']) ? intval($_POST['assignment_id']) : null;
$score = isset($_POST['score']) ? floatval($_POST['score']) : null;
$total_questions = isset($_POST['total_questions']) ? intval($_POST['total_questions']) : 0;
$correct_answers = isset($_POST['correct_answers']) ? intval($_POST['correct_answers']) : 0;
$status = isset($_POST['status']) ? $_POST['status'] : 'completed';

if (!$assignment_id) {
    echo json_encode(['success' => false, 'message' => 'Assignment ID is required']);
    exit();
}

// Validate status
$valid_statuses = ['in_progress', 'completed', 'abandoned'];
if (!in_array($status, $valid_statuses)) {
    $status = 'completed';
}

try {
    // Get user info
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
        $email = isset($_POST['email']) ? trim($_POST['email']) : null;
    }
    
    if (!$user_id && !$email) {
        echo json_encode(['success' => false, 'message' => 'User identification required']);
        exit();
    }
    
    // Check if assignment exists
    $assignment_id_escaped = mysqli_real_escape_string($conn, $assignment_id);
    $check_assignment = "SELECT id FROM assignments WHERE id = '$assignment_id_escaped'";
    $assignment_result = mysqli_query($conn, $check_assignment);
    
    if (!$assignment_result || mysqli_num_rows($assignment_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Assignment not found']);
        exit();
    }
    
    // Check if results table exists, create if not
    $check_results = "SHOW TABLES LIKE 'assignment_results'";
    $results_result = mysqli_query($conn, $check_results);
    
    if (!$results_result || mysqli_num_rows($results_result) === 0) {
        $create_results = "CREATE TABLE IF NOT EXISTS `assignment_results` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `assignment_id` int(11) NOT NULL,
            `user_id` int(11) DEFAULT NULL,
            `email` varchar(255) DEFAULT NULL,
            `score` decimal(5,2) DEFAULT NULL,
            `total_questions` int(11) DEFAULT 0,
            `correct_answers` int(11) DEFAULT 0,
            `completed_at` timestamp NULL DEFAULT NULL,
            `started_at` timestamp NULL DEFAULT NULL,
            `status` enum('in_progress','completed','abandoned') DEFAULT 'in_progress',
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `assignment_id` (`assignment_id`),
            KEY `user_id` (`user_id`),
            KEY `email` (`email`),
            KEY `status` (`status`),
            CONSTRAINT `fk_results_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        mysqli_query($conn, $create_results);
    }
    
    // Check if result already exists
    $check_existing = "SELECT id FROM assignment_results 
                       WHERE assignment_id = '$assignment_id_escaped' AND (";
    $conditions = [];
    if ($user_id) {
        $user_id_escaped = mysqli_real_escape_string($conn, $user_id);
        $conditions[] = "user_id = '$user_id_escaped'";
    }
    if ($email) {
        $email_escaped = mysqli_real_escape_string($conn, $email);
        $conditions[] = "email = '$email_escaped'";
    }
    $check_existing .= implode(' OR ', $conditions) . ")";
    $existing_result = mysqli_query($conn, $check_existing);
    
    $user_id_value = $user_id ? "'" . mysqli_real_escape_string($conn, $user_id) . "'" : "NULL";
    $email_value = $email ? "'" . mysqli_real_escape_string($conn, $email) . "'" : "NULL";
    $score_value = $score !== null ? "'" . mysqli_real_escape_string($conn, $score) . "'" : "NULL";
    $total_questions_escaped = mysqli_real_escape_string($conn, $total_questions);
    $correct_answers_escaped = mysqli_real_escape_string($conn, $correct_answers);
    $status_escaped = mysqli_real_escape_string($conn, $status);
    
    $completed_at_value = ($status === 'completed') ? "NOW()" : "NULL";
    
    if ($existing_result && mysqli_num_rows($existing_result) > 0) {
        // Update existing result
        $existing_row = mysqli_fetch_assoc($existing_result);
        $result_id = $existing_row['id'];
        
        $update_sql = "UPDATE assignment_results 
                       SET score = $score_value,
                           total_questions = '$total_questions_escaped',
                           correct_answers = '$correct_answers_escaped',
                           status = '$status_escaped',
                           completed_at = $completed_at_value,
                           updated_at = NOW()";
        
        if (!$existing_row['started_at']) {
            $update_sql .= ", started_at = NOW()";
        }
        
        $update_sql .= " WHERE id = '$result_id'";
        
        if (mysqli_query($conn, $update_sql)) {
            echo json_encode([
                'success' => true,
                'message' => 'Result updated successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to update result: ' . mysqli_error($conn)
            ]);
        }
    } else {
        // Insert new result
        $insert_sql = "INSERT INTO assignment_results 
                       (assignment_id, user_id, email, score, total_questions, correct_answers, status, started_at, completed_at) 
                       VALUES ('$assignment_id_escaped', $user_id_value, $email_value, $score_value, 
                               '$total_questions_escaped', '$correct_answers_escaped', '$status_escaped', 
                               NOW(), $completed_at_value)";
        
        if (mysqli_query($conn, $insert_sql)) {
            echo json_encode([
                'success' => true,
                'message' => 'Result submitted successfully'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Failed to submit result: ' . mysqli_error($conn)
            ]);
        }
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

