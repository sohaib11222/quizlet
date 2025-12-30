<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
require_once '../../../../backend/database/conn.php';

// Get set_id from URL
$set_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($set_id > 0) {
    // Update status to rejected
    $sql = "UPDATE flashcard_sets SET status = 'rejected' WHERE id = '$set_id'";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $_SESSION['success_message'] = 'Study set rejected successfully.';
    } else {
        $_SESSION['error_message'] = 'Failed to reject study set: ' . mysqli_error($conn);
    }
} else {
    $_SESSION['error_message'] = 'Invalid study set ID.';
}

// Redirect back to study set management
header('Location: /quizyall/study-set-management');
exit();
?>

