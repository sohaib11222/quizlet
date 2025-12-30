<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = getUserId();
$assignment_id = isset($_GET['assignment_id']) ? intval($_GET['assignment_id']) : null;

if (!$assignment_id) {
    echo json_encode(['success' => false, 'message' => 'Assignment ID is required']);
    exit();
}

try {
    // Check if assignment exists and belongs to user
    $assignment_id_escaped = mysqli_real_escape_string($conn, $assignment_id);
    $check_assignment = "SELECT id FROM assignments WHERE id = '$assignment_id_escaped' AND user_id = '$user_id'";
    $assignment_result = mysqli_query($conn, $check_assignment);
    
    if (!$assignment_result || mysqli_num_rows($assignment_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Assignment not found or you do not have permission']);
        exit();
    }
    
    // Check if tables exist, create if not
    $check_participants = "SHOW TABLES LIKE 'assignment_participants'";
    $participants_result = mysqli_query($conn, $check_participants);
    
    if (!$participants_result || mysqli_num_rows($participants_result) === 0) {
        // Create participants table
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
    
    $check_results = "SHOW TABLES LIKE 'assignment_results'";
    $results_result = mysqli_query($conn, $check_results);
    
    if (!$results_result || mysqli_num_rows($results_result) === 0) {
        // Create results table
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
    
    // Get joined count (participants)
    $joined_query = "SELECT COUNT(DISTINCT COALESCE(user_id, email)) as count 
                     FROM assignment_participants 
                     WHERE assignment_id = '$assignment_id_escaped'";
    $joined_result = mysqli_query($conn, $joined_query);
    $joined_count = 0;
    if ($joined_result && $row = mysqli_fetch_assoc($joined_result)) {
        $joined_count = intval($row['count']);
    }
    
    // Get completed count
    $completed_query = "SELECT COUNT(*) as count 
                        FROM assignment_results 
                        WHERE assignment_id = '$assignment_id_escaped' AND status = 'completed'";
    $completed_result = mysqli_query($conn, $completed_query);
    $completed_count = 0;
    if ($completed_result && $row = mysqli_fetch_assoc($completed_result)) {
        $completed_count = intval($row['count']);
    }
    
    // Get in progress count
    $in_progress_query = "SELECT COUNT(*) as count 
                          FROM assignment_results 
                          WHERE assignment_id = '$assignment_id_escaped' AND status = 'in_progress'";
    $in_progress_result = mysqli_query($conn, $in_progress_query);
    $in_progress_count = 0;
    if ($in_progress_result && $row = mysqli_fetch_assoc($in_progress_result)) {
        $in_progress_count = intval($row['count']);
    }
    
    // Get average score
    $avg_score_query = "SELECT AVG(score) as avg_score 
                        FROM assignment_results 
                        WHERE assignment_id = '$assignment_id_escaped' AND status = 'completed' AND score IS NOT NULL";
    $avg_score_result = mysqli_query($conn, $avg_score_query);
    $average_score = 0;
    if ($avg_score_result && $row = mysqli_fetch_assoc($avg_score_result)) {
        $average_score = $row['avg_score'] ? round(floatval($row['avg_score']), 2) : 0;
    }
    
    // Get low score count (<50%)
    $low_score_query = "SELECT COUNT(*) as count 
                        FROM assignment_results 
                        WHERE assignment_id = '$assignment_id_escaped' 
                        AND status = 'completed' 
                        AND score IS NOT NULL 
                        AND score < 50";
    $low_score_result = mysqli_query($conn, $low_score_query);
    $low_score_count = 0;
    if ($low_score_result && $row = mysqli_fetch_assoc($low_score_result)) {
        $low_score_count = intval($row['count']);
    }
    
    // Get high score count (>80%)
    $high_score_query = "SELECT COUNT(*) as count 
                         FROM assignment_results 
                         WHERE assignment_id = '$assignment_id_escaped' 
                         AND status = 'completed' 
                         AND score IS NOT NULL 
                         AND score > 80";
    $high_score_result = mysqli_query($conn, $high_score_query);
    $high_score_count = 0;
    if ($high_score_result && $row = mysqli_fetch_assoc($high_score_result)) {
        $high_score_count = intval($row['count']);
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'joined' => $joined_count,
            'completed' => $completed_count,
            'in_progress' => $in_progress_count,
            'average_score' => $average_score,
            'low_score_count' => $low_score_count,
            'high_score_count' => $high_score_count
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

