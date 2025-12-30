<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
require_once '../../../../backend/database/conn.php';

// Get set_id from URL
$set_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($set_id > 0) {
    // Check if set exists
    $check_sql = "SELECT id FROM flashcard_sets WHERE id = '$set_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        // Delete all flashcards in this set first (if cascade doesn't work)
        $delete_cards_sql = "DELETE FROM flashcards WHERE set_id = '$set_id'";
        mysqli_query($conn, $delete_cards_sql);
        
        // Delete the flashcard set
        $delete_sql = "DELETE FROM flashcard_sets WHERE id = '$set_id'";
        $result = mysqli_query($conn, $delete_sql);
        
        if ($result) {
            $_SESSION['success_message'] = 'Study set deleted successfully.';
        } else {
            $_SESSION['error_message'] = 'Failed to delete study set: ' . mysqli_error($conn);
        }
    } else {
        $_SESSION['error_message'] = 'Study set not found.';
    }
} else {
    $_SESSION['error_message'] = 'Invalid study set ID.';
}

// Redirect back to study set management
header('Location: /quizyall/study-set-management');
exit();
?>

