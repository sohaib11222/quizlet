<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
require_once '../../../../backend/database/conn.php';

// Get set_id from URL
$set_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($set_id > 0) {
    // Update status to approved
    $sql = "UPDATE flashcard_sets SET status = 'approved' WHERE id = '$set_id'";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $_SESSION['success_message'] = 'Study set approved successfully.';
    } else {
        $_SESSION['error_message'] = 'Failed to approve study set: ' . mysqli_error($conn);
    }
} else {
    $_SESSION['error_message'] = 'Invalid study set ID.';
}

// Redirect back to study set management
header('Location: /quizyall/study-set-management');
exit();
?>

