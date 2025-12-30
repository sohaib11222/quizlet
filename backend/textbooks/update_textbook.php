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

// Allow both admin and superadmin to update textbooks
if (!isAdmin() && !isSuperAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : null;
$subject_id = isset($_POST['subject_id']) ? intval($_POST['subject_id']) : null;
$title = isset($_POST['title']) ? mysqli_real_escape_string($conn, trim($_POST['title'])) : null;
$edition = isset($_POST['edition']) ? mysqli_real_escape_string($conn, trim($_POST['edition'])) : null;
$isbn = isset($_POST['isbn']) ? mysqli_real_escape_string($conn, trim($_POST['isbn'])) : null;
$authors = isset($_POST['authors']) ? mysqli_real_escape_string($conn, trim($_POST['authors'])) : null;
$description = isset($_POST['description']) ? mysqli_real_escape_string($conn, trim($_POST['description'])) : null;
$cover_image = isset($_POST['cover_image']) ? mysqli_real_escape_string($conn, trim($_POST['cover_image'])) : null;
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;

if (!$id || !$subject_id || !$title || !$isbn) {
    echo json_encode(['success' => false, 'message' => 'ID, subject ID, title, and ISBN are required']);
    exit();
}

// Check if ISBN already exists for another textbook
$check_sql = "SELECT id FROM textbooks WHERE isbn = '$isbn' AND id != $id";
$check_result = mysqli_query($conn, $check_sql);
if ($check_result && mysqli_num_rows($check_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'ISBN already exists']);
    exit();
}

$sql = "UPDATE textbooks SET 
        subject_id = $subject_id,
        title = '$title',
        edition = " . ($edition ? "'$edition'" : "NULL") . ",
        isbn = '$isbn',
        authors = " . ($authors ? "'$authors'" : "NULL") . ",
        cover_image = " . ($cover_image ? "'$cover_image'" : "NULL") . ",
        description = " . ($description ? "'$description'" : "NULL") . ",
        is_active = $is_active
        WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Textbook updated successfully'
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update textbook: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
ob_end_flush();
?>

