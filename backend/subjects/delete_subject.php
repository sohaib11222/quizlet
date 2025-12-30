<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || getUserRole() !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Get POST data
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;

// Validate
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid subject ID']);
    exit();
}

// Check if subject exists
$check_sql = "SELECT id, name FROM subjects WHERE id = $id";
$check_result = mysqli_query($conn, $check_sql);
if (!$check_result || mysqli_num_rows($check_result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Subject not found']);
    exit();
}

// Delete subject
$sql = "DELETE FROM subjects WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Subject deleted successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to delete subject: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

