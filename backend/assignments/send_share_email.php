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
$assignment_id = isset($_POST['assignment_id']) ? intval($_POST['assignment_id']) : null;
$emails_json = isset($_POST['emails']) ? $_POST['emails'] : '[]';

if (!$assignment_id) {
    echo json_encode(['success' => false, 'message' => 'Assignment ID is required']);
    exit();
}

$emails = json_decode($emails_json, true);
if (!is_array($emails) || empty($emails)) {
    echo json_encode(['success' => false, 'message' => 'Please provide at least one email address']);
    exit();
}

try {
    // Get assignment details
    $assignment_id_escaped = mysqli_real_escape_string($conn, $assignment_id);
    $assignment_query = "SELECT a.*, fs.title as set_title 
                        FROM assignments a 
                        INNER JOIN flashcard_sets fs ON a.set_id = fs.id 
                        WHERE a.id = '$assignment_id_escaped' AND a.user_id = '$user_id'";
    $assignment_result = mysqli_query($conn, $assignment_query);
    
    if (!$assignment_result || mysqli_num_rows($assignment_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Assignment not found or you do not have permission']);
        exit();
    }
    
    $assignment = mysqli_fetch_assoc($assignment_result);
    
    // Load mail helper
    $mail_helper_path = __DIR__ . '/../helpers/mail_helper.php';
    if (!file_exists($mail_helper_path)) {
        echo json_encode(['success' => false, 'message' => 'Mail helper not found']);
        exit();
    }
    
    require_once $mail_helper_path;
    
    // Build join link
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $basePath = dirname(dirname(dirname($_SERVER['SCRIPT_NAME'])));
    $joinLink = $protocol . "://" . $host . $basePath . "/view/admin/pages/join-activity.php?code=" . $assignment['share_link'];
    
    // Format join code with spaces
    $joinCode = strtoupper($assignment['share_link']);
    $joinCodeFormatted = implode(' ', str_split($joinCode));
    
    $sent = 0;
    $failed = 0;
    
    foreach ($emails as $email) {
        $email = trim($email);
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $failed++;
            error_log("Invalid email format: $email");
            continue;
        }
        
        // Send email (use email as name if we don't have username)
        $result = sendAssignmentEmail(
            $email,
            explode('@', $email)[0], // Use email prefix as name
            $assignment['title'],
            $assignment['set_title'],
            $assignment['activity_type'],
            $assignment['due_at'],
            $joinLink,
            $joinCodeFormatted,
            $assignment['note'] ?? ''
        );
        
        if ($result['success']) {
            $sent++;
            error_log("Successfully sent share email to: $email");
        } else {
            $failed++;
            error_log("Failed to send share email to $email: {$result['message']}");
        }
        
        // Small delay to avoid rate limiting
        usleep(100000); // 0.1 second delay between emails
    }
    
    echo json_encode([
        'success' => true,
        'message' => "Emails sent successfully",
        'sent' => $sent,
        'failed' => $failed,
        'total' => count($emails)
    ]);
    
} catch (Exception $e) {
    error_log("Error in send_share_email.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Error sending emails: ' . $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

