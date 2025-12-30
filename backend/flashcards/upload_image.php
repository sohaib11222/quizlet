<?php
session_start();
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Check if file was uploaded
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
    exit();
}

$file = $_FILES['image'];

// Validate file type
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
$file_type = $file['type'];

if (!in_array($file_type, $allowed_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Only images are allowed.']);
    exit();
}

// Validate file size (max 5MB)
$max_size = 5 * 1024 * 1024; // 5MB in bytes
if ($file['size'] > $max_size) {
    echo json_encode(['success' => false, 'message' => 'File size exceeds 5MB limit']);
    exit();
}

// Create upload directory if it doesn't exist
// Path: backend/flashcards/upload_image.php -> backend/ -> root -> uploads/flashcards/
$project_root = dirname(dirname(__DIR__));
$upload_dir = $project_root . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'flashcards' . DIRECTORY_SEPARATOR;

// Ensure directory exists
if (!file_exists($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to create upload directory: ' . $upload_dir
        ]);
        exit();
    }
}

// Check if directory is writable
if (!is_writable($upload_dir)) {
    echo json_encode([
        'success' => false,
        'message' => 'Upload directory is not writable: ' . $upload_dir
    ]);
    exit();
}

// Generate unique filename
$file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$unique_filename = 'flashcard_' . uniqid('', true) . '_' . time() . '.' . $file_extension;
$upload_path = $upload_dir . $unique_filename;

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $upload_path)) {
    // Verify file was actually saved
    if (!file_exists($upload_path) || filesize($upload_path) == 0) {
        echo json_encode([
            'success' => false,
            'message' => 'File upload failed - file not saved correctly'
        ]);
        exit();
    }
    
    // Return relative path from web root (for database storage)
    $relative_path = 'uploads/flashcards/' . $unique_filename;
    
    echo json_encode([
        'success' => true,
        'message' => 'Image uploaded successfully',
        'image_path' => $relative_path,
        'image_url' => '/quizyall/' . $relative_path,
        'file_size' => filesize($upload_path)
    ]);
} else {
    $error_msg = 'Failed to move uploaded file';
    if (isset($_FILES['image']['error'])) {
        $error_codes = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
        ];
        $error_msg = $error_codes[$_FILES['image']['error']] ?? 'Unknown upload error';
    }
    
    echo json_encode([
        'success' => false,
        'message' => $error_msg,
        'debug' => [
            'upload_dir' => $upload_dir,
            'upload_path' => $upload_path,
            'tmp_name' => $file['tmp_name'],
            'file_exists' => file_exists($file['tmp_name']),
            'is_writable' => is_writable($upload_dir)
        ]
    ]);
}
?>

