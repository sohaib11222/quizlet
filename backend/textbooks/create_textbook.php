<?php
// Disable error display
error_reporting(0);
ini_set('display_errors', 0);

ob_start();
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Clear any output
ob_clean();
header('Content-Type: application/json');

if (!isLoggedIn()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Allow both admin and superadmin to create textbooks
if (!isAdmin() && !isSuperAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

$subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : null;
$title = isset($_POST['title']) ? mysqli_real_escape_string($conn, trim($_POST['title'])) : null;
$edition = isset($_POST['edition']) ? mysqli_real_escape_string($conn, trim($_POST['edition'])) : null;
$isbn = isset($_POST['isbn']) ? mysqli_real_escape_string($conn, trim($_POST['isbn'])) : null;
$authors = isset($_POST['authors']) ? mysqli_real_escape_string($conn, trim($_POST['authors'])) : null;
$description = isset($_POST['description']) ? mysqli_real_escape_string($conn, trim($_POST['description'])) : null;
$cover_image = isset($_POST['cover_image']) ? mysqli_real_escape_string($conn, trim($_POST['cover_image'])) : null;
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;

if (!$subject_id || !$title || !$isbn) {
    echo json_encode(['success' => false, 'message' => 'Subject ID, title, and ISBN are required']);
    exit();
}

// Check if ISBN already exists
$check_sql = "SELECT id FROM textbooks WHERE isbn = '$isbn'";
$check_result = mysqli_query($conn, $check_sql);
if ($check_result && mysqli_num_rows($check_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'ISBN already exists']);
    exit();
}

$sql = "INSERT INTO textbooks (subject_id, title, edition, isbn, authors, cover_image, description, is_active)
        VALUES ($subject_id, '$title', " . ($edition ? "'$edition'" : "NULL") . ", '$isbn', 
        " . ($authors ? "'$authors'" : "NULL") . ", " . ($cover_image ? "'$cover_image'" : "NULL") . ", 
        " . ($description ? "'$description'" : "NULL") . ", $is_active)";

if (mysqli_query($conn, $sql)) {
    $textbook_id = mysqli_insert_id($conn);
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Textbook created successfully',
        'textbook_id' => $textbook_id
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create textbook: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
ob_end_flush();
?>

