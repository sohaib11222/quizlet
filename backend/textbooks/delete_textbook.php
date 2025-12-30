<?php
ob_start();
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

ob_clean();
header('Content-Type: application/json');

if (!isLoggedIn()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Allow both admin and superadmin to delete textbooks
if (!isAdmin() && !isSuperAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Textbook ID required']);
    exit();
}

// Delete textbook (cascade will delete chapters, exercises, and steps)
$sql = "DELETE FROM textbooks WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Textbook deleted successfully'
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete textbook: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
ob_end_flush();
?>

