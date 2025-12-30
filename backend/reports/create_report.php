<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$content_type = isset($_POST['content_type']) ? trim($_POST['content_type']) : 'flashcard_set';
$content_id = isset($_POST['content_id']) ? intval($_POST['content_id']) : null;
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

if (!$content_id) {
    echo json_encode(['success' => false, 'message' => 'Content ID is required']);
    exit();
}

$valid_types = ['flashcard_set', 'flashcard', 'user', 'comment'];
if (!in_array($content_type, $valid_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid content type']);
    exit();
}

if (empty($reason)) {
    echo json_encode(['success' => false, 'message' => 'Reason is required']);
    exit();
}

try {
    $user_id = getUserId();
    
    // Check if table exists, create if not
    $check_table = "SHOW TABLES LIKE 'content_reports'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) === 0) {
        // Create table
        $create_table_sql = "CREATE TABLE IF NOT EXISTS `content_reports` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `content_type` enum('flashcard_set','flashcard','user','comment') NOT NULL DEFAULT 'flashcard_set',
            `content_id` int(11) NOT NULL,
            `reporter_id` int(11) NOT NULL,
            `reason` varchar(255) NOT NULL,
            `description` text DEFAULT NULL,
            `status` enum('pending','resolved','dismissed') NOT NULL DEFAULT 'pending',
            `resolved_by` int(11) DEFAULT NULL,
            `resolved_at` timestamp NULL DEFAULT NULL,
            `resolution_notes` text DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `content_type_id` (`content_type`, `content_id`),
            KEY `reporter_id` (`reporter_id`),
            KEY `status` (`status`),
            KEY `resolved_by` (`resolved_by`),
            KEY `created_at` (`created_at`),
            CONSTRAINT `fk_reports_reporter` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_reports_resolver` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!mysqli_query($conn, $create_table_sql)) {
            throw new Exception('Failed to create content_reports table: ' . mysqli_error($conn));
        }
    }
    
    // Check if user already reported this content
    $content_type_escaped = mysqli_real_escape_string($conn, $content_type);
    $content_id_escaped = mysqli_real_escape_string($conn, $content_id);
    $check_existing = "SELECT id FROM content_reports 
                       WHERE content_type = '$content_type_escaped' 
                       AND content_id = '$content_id_escaped' 
                       AND reporter_id = '$user_id' 
                       AND status = 'pending'";
    $existing_result = mysqli_query($conn, $check_existing);
    
    if ($existing_result && mysqli_num_rows($existing_result) > 0) {
        echo json_encode([
            'success' => false,
            'message' => 'You have already reported this content. Please wait for moderation.'
        ]);
        exit();
    }
    
    // Insert report
    $reason_escaped = mysqli_real_escape_string($conn, $reason);
    $description_escaped = mysqli_real_escape_string($conn, $description);
    
    $insert_sql = "INSERT INTO content_reports (content_type, content_id, reporter_id, reason, description) 
                   VALUES ('$content_type_escaped', '$content_id_escaped', '$user_id', '$reason_escaped', '$description_escaped')";
    
    if (mysqli_query($conn, $insert_sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Report submitted successfully. Thank you for helping keep our community safe.'
        ]);
    } else {
        throw new Exception('Failed to create report: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    error_log("Error in create_report.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

