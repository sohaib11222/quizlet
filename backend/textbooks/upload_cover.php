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

// Allow both admin and superadmin to upload covers
if (!isAdmin() && !isSuperAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

if (!isset($_FILES['cover_image']) || $_FILES['cover_image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
    exit();
}

$file = $_FILES['cover_image'];
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
$max_size = 5 * 1024 * 1024; // 5MB

// Validate file type
if (!in_array($file['type'], $allowed_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed']);
    exit();
}

// Validate file size
if ($file['size'] > $max_size) {
    echo json_encode(['success' => false, 'message' => 'File size exceeds 5MB limit']);
    exit();
}

// Create upload directory if it doesn't exist
$upload_dir = __DIR__ . '/../../assets/uploads/textbooks/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Generate unique filename
$file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid('textbook_cover_', true) . '.' . $file_extension;
$filepath = $upload_dir . $filename;

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $filepath)) {
    $relative_path = 'assets/uploads/textbooks/' . $filename;
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'Cover image uploaded successfully',
        'path' => $relative_path
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Failed to upload cover image'
    ]);
}

ob_end_flush();
?>

