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

// Allow both admin and superadmin to save chapters
if (!isAdmin() && !isSuperAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

$id = isset($_POST['id']) ? intval($_POST['id']) : null;
$textbook_id = isset($_POST['textbook_id']) ? intval($_POST['textbook_id']) : null;
$chapter_number = isset($_POST['chapter_number']) ? intval($_POST['chapter_number']) : null;
$title = isset($_POST['title']) ? mysqli_real_escape_string($conn, trim($_POST['title'])) : null;
$display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;

if (!$textbook_id || !$chapter_number || !$title) {
    echo json_encode(['success' => false, 'message' => 'Textbook ID, chapter number, and title are required']);
    exit();
}

if ($id) {
    // Update existing chapter
    $sql = "UPDATE textbook_chapters SET 
            textbook_id = $textbook_id,
            chapter_number = $chapter_number,
            title = '$title',
            display_order = $display_order
            WHERE id = $id";
} else {
    // Create new chapter
    $sql = "INSERT INTO textbook_chapters (textbook_id, chapter_number, title, display_order)
            VALUES ($textbook_id, $chapter_number, '$title', $display_order)";
}

if (mysqli_query($conn, $sql)) {
    $chapter_id = $id ? $id : mysqli_insert_id($conn);
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => $id ? 'Chapter updated successfully' : 'Chapter created successfully',
        'chapter_id' => $chapter_id
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to save chapter: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
ob_end_flush();
?>

