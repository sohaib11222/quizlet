<?php
ob_start();
error_reporting(0);
ini_set('display_errors', 0);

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

// Allow both admin and superadmin to delete exercises
if (!isAdmin() && !isSuperAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : null;

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Exercise ID is required']);
    exit();
}

// Delete exercise (cascade will delete solution steps)
$sql = "DELETE FROM textbook_exercises WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Exercise deleted successfully'
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete exercise: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
ob_end_flush();
?>

