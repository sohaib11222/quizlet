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
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$slug = isset($_POST['slug']) ? trim($_POST['slug']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$icon = isset($_POST['icon']) ? trim($_POST['icon']) : 'bi-grid';
$color = isset($_POST['color']) ? trim($_POST['color']) : '#3b82f6';
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
$display_order = isset($_POST['display_order']) ? intval($_POST['display_order']) : 0;

// Handle image upload if new image is provided
$image_path = isset($_POST['existing_image']) ? trim($_POST['existing_image']) : '';
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $upload_dir = '../../../assets/uploads/subjects/';
    
    // Create directory if it doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($file_extension, $allowed_extensions)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.']);
        exit();
    }
    
    // Generate unique filename
    $filename = 'subject_' . time() . '_' . uniqid() . '.' . $file_extension;
    
    // Get absolute path to project root
    $project_root = dirname(dirname(dirname(__FILE__)));
    $upload_dir_absolute = $project_root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'subjects' . DIRECTORY_SEPARATOR;
    $upload_path_absolute = $upload_dir_absolute . $filename;
    
    // Ensure directory exists
    if (!file_exists($upload_dir_absolute)) {
        if (!@mkdir($upload_dir_absolute, 0777, true)) {
            echo json_encode(['success' => false, 'message' => 'Failed to create upload directory']);
            exit();
        }
    }
    
    // Delete old image if exists
    if (!empty($image_path) && file_exists('../../../' . $image_path)) {
        @unlink('../../../' . $image_path);
    }
    
    // Move uploaded file
    if (@move_uploaded_file($_FILES['image']['tmp_name'], $upload_path_absolute)) {
        if (file_exists($upload_path_absolute) && filesize($upload_path_absolute) > 0) {
            $image_path = 'assets/uploads/subjects/' . $filename;
        } else {
            echo json_encode(['success' => false, 'message' => 'File uploaded but not found or is empty']);
            exit();
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload image']);
        exit();
    }
}

// Validate
if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid subject ID']);
    exit();
}

if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Subject name is required']);
    exit();
}

// Check if subject exists
$check_sql = "SELECT id FROM subjects WHERE id = $id";
$check_result = mysqli_query($conn, $check_sql);
if (!$check_result || mysqli_num_rows($check_result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Subject not found']);
    exit();
}

// Generate slug if not provided
if (empty($slug)) {
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
}

// Check if slug already exists for another subject
$check_slug_sql = "SELECT id FROM subjects WHERE slug = '" . mysqli_real_escape_string($conn, $slug) . "' AND id != $id";
$check_slug_result = mysqli_query($conn, $check_slug_sql);
if ($check_slug_result && mysqli_num_rows($check_slug_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'Subject with this slug already exists']);
    exit();
}

// Escape inputs
$name_escaped = mysqli_real_escape_string($conn, $name);
$slug_escaped = mysqli_real_escape_string($conn, $slug);
$description_escaped = mysqli_real_escape_string($conn, $description);
$icon_escaped = mysqli_real_escape_string($conn, $icon);
$color_escaped = mysqli_real_escape_string($conn, $color);
$image_escaped = mysqli_real_escape_string($conn, $image_path);

// Update subject
$sql = "UPDATE `subjects` 
        SET `name` = '$name_escaped', 
            `slug` = '$slug_escaped', 
            `description` = '$description_escaped', 
            `icon` = '$icon_escaped', 
            `color` = '$color_escaped', 
            `image` = '$image_escaped', 
            `is_active` = $is_active, 
            `display_order` = $display_order
        WHERE `id` = $id";

if (mysqli_query($conn, $sql)) {
    echo json_encode([
        'success' => true,
        'message' => 'Subject updated successfully'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update subject: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

