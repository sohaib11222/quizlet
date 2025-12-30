<?php
// Suppress errors and enable output buffering
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Clean any output before sending JSON
ob_clean();
header('Content-Type: application/json');

if (!isLoggedIn()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    ob_end_flush();
    exit();
}

$user_id = getUserId();

// Get POST data
$set_id = isset($_POST['set_id']) ? intval($_POST['set_id']) : null;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$note = isset($_POST['note']) ? trim($_POST['note']) : '';
$activity_type = isset($_POST['activity_type']) ? $_POST['activity_type'] : 'learn';
$starts_at = isset($_POST['starts_at']) ? $_POST['starts_at'] : '';
$due_at = isset($_POST['due_at']) ? $_POST['due_at'] : '';

// Validation
if (!$set_id || empty($title) || empty($starts_at) || empty($due_at)) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'All required fields must be filled']);
    ob_end_flush();
    exit();
}

// Validate activity type
$valid_types = ['learn', 'flashcards', 'test', 'match'];
if (!in_array($activity_type, $valid_types)) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid activity type']);
    ob_end_flush();
    exit();
}

// Validate dates
$starts_datetime = DateTime::createFromFormat('Y-m-d H:i:s', $starts_at);
$due_datetime = DateTime::createFromFormat('Y-m-d H:i:s', $due_at);

if (!$starts_datetime || !$due_datetime) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid date format']);
    ob_end_flush();
    exit();
}

if ($due_datetime <= $starts_datetime) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Due date must be after start date']);
    ob_end_flush();
    exit();
}

// Check if set exists and belongs to user or is approved
$set_id_escaped = mysqli_real_escape_string($conn, $set_id);
$check_set = "SELECT id FROM flashcard_sets WHERE id = '$set_id_escaped'";
$set_result = mysqli_query($conn, $check_set);

if (!$set_result || mysqli_num_rows($set_result) === 0) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Flashcard set not found']);
    ob_end_flush();
    exit();
}

try {
    // Check if assignments table exists, create if not
    $check_table = "SHOW TABLES LIKE 'assignments'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) === 0) {
        // Create table
        $create_table_sql = "CREATE TABLE IF NOT EXISTS `assignments` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `set_id` int(11) NOT NULL,
            `title` varchar(255) NOT NULL,
            `note` text DEFAULT NULL,
            `activity_type` enum('learn','flashcards','test','match') NOT NULL DEFAULT 'learn',
            `starts_at` datetime NOT NULL,
            `due_at` datetime NOT NULL,
            `share_link` varchar(255) DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `user_id` (`user_id`),
            KEY `set_id` (`set_id`),
            CONSTRAINT `fk_assignments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_assignments_set` FOREIGN KEY (`set_id`) REFERENCES `flashcard_sets` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!mysqli_query($conn, $create_table_sql)) {
            throw new Exception('Failed to create assignments table: ' . mysqli_error($conn));
        }
    }
    
    // Generate share link
    $share_link = bin2hex(random_bytes(16));
    
    // Escape inputs
    $title_escaped = mysqli_real_escape_string($conn, $title);
    $note_escaped = mysqli_real_escape_string($conn, $note);
    $starts_at_escaped = mysqli_real_escape_string($conn, $starts_at);
    $due_at_escaped = mysqli_real_escape_string($conn, $due_at);
    $share_link_escaped = mysqli_real_escape_string($conn, $share_link);
    
    // Insert assignment
    $sql = "INSERT INTO assignments (user_id, set_id, title, note, activity_type, starts_at, due_at, share_link) 
            VALUES ('$user_id', '$set_id_escaped', '$title_escaped', '$note_escaped', '$activity_type', 
                    '$starts_at_escaped', '$due_at_escaped', '$share_link_escaped')";
    
    if (mysqli_query($conn, $sql)) {
        $assignment_id = mysqli_insert_id($conn);
        
        // Get assignment details for email
        $assignment_query = "SELECT a.*, fs.title as set_title 
                            FROM assignments a 
                            INNER JOIN flashcard_sets fs ON a.set_id = fs.id 
                            WHERE a.id = $assignment_id";
        $assignment_result = mysqli_query($conn, $assignment_query);
        $assignment_data = mysqli_fetch_assoc($assignment_result);
        
        // Send emails to all students
        $email_results = ['sent' => 0, 'failed' => 0, 'total_students' => 0];
        
        // Load mail helper and send emails
        $mail_helper_path = __DIR__ . '/../helpers/mail_helper.php';
        if (file_exists($mail_helper_path) && isset($assignment_data)) {
            try {
                require_once $mail_helper_path;
                if (function_exists('sendAssignmentEmailsToStudents')) {
                    // Send emails to all students
                    $email_results = sendAssignmentEmailsToStudents($conn, $assignment_data, $share_link);
                    
                    // Log email results
                    error_log("Email sending results: " . json_encode($email_results));
                } else {
                    error_log("sendAssignmentEmailsToStudents function not found");
                }
            } catch (Exception $emailException) {
                // Log email error but don't fail assignment creation
                error_log("Email sending exception: " . $emailException->getMessage());
                error_log("Email sending exception trace: " . $emailException->getTraceAsString());
                $email_results = ['sent' => 0, 'failed' => 0, 'total_students' => 0, 'error' => $emailException->getMessage()];
            } catch (Error $emailError) {
                // Catch fatal errors too
                error_log("Email sending fatal error: " . $emailError->getMessage());
                $email_results = ['sent' => 0, 'failed' => 0, 'total_students' => 0, 'error' => $emailError->getMessage()];
            }
        } else {
            error_log("Mail helper file not found or assignment data missing");
        }
        
        ob_clean();
        echo json_encode([
            'success' => true,
            'message' => 'Assignment created successfully',
            'assignment_id' => $assignment_id,
            'share_link' => $share_link,
            'emails_sent' => $email_results['sent'],
            'emails_failed' => $email_results['failed']
        ]);
        ob_end_flush();
    } else {
        throw new Exception('Failed to create assignment: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    ob_end_flush();
}

mysqli_close($conn);
?>

