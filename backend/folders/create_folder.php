<?php
session_start();
require_once '../database/conn.php';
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

// Get user ID and role
$user_id = getUserId();
$user_role = getUserRole();

// Check if folders table exists
$check_tables = "SHOW TABLES LIKE 'folders'";
$result = mysqli_query($conn, $check_tables);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        'success' => false, 
        'message' => 'Folders table not found. Please run: backend/database/structure/setup_folders.php'
    ]);
    exit();
}

// Check user limits before creating folder (only for students, admins have unlimited)
if ($user_role === 'student') {
    $check_limits_table = "SHOW TABLES LIKE 'user_limits'";
    $limits_table_result = mysqli_query($conn, $check_limits_table);
    $has_limits_table = ($limits_table_result && mysqli_num_rows($limits_table_result) > 0);
    
    if ($has_limits_table) {
        // Get user's limit
        $role_escaped = mysqli_real_escape_string($conn, $user_role);
        $limit_sql = "SELECT max_folders FROM user_limits WHERE role = '$role_escaped'";
        $limit_result = mysqli_query($conn, $limit_sql);
        
        if ($limit_result && mysqli_num_rows($limit_result) > 0) {
            $limit_row = mysqli_fetch_assoc($limit_result);
            $max_folders = intval($limit_row['max_folders']);
            
            // Count current folders for this user
            $count_sql = "SELECT COUNT(*) as folder_count FROM folders WHERE user_id = '$user_id'";
            $count_result = mysqli_query($conn, $count_sql);
            
            if ($count_result) {
                $count_row = mysqli_fetch_assoc($count_result);
                $current_folders = intval($count_row['folder_count']);
                
                if ($current_folders >= $max_folders) {
                    echo json_encode([
                        'success' => false,
                        'message' => "You have reached the maximum limit of $max_folders folders. Please contact an administrator to increase your limit."
                    ]);
                    exit();
                }
            }
        }
    }
}

// Get folder name
$name = isset($_POST['name']) ? trim($_POST['name']) : '';

// Validate input
if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Folder name is required']);
    exit();
}

// Escape input
$name_escaped = mysqli_real_escape_string($conn, $name);

// Insert folder
$sql = "INSERT INTO `folders` (`user_id`, `name`) VALUES ('$user_id', '$name_escaped')";

if (mysqli_query($conn, $sql)) {
    $folder_id = mysqli_insert_id($conn);
    
    echo json_encode([
        'success' => true,
        'message' => 'Folder created successfully',
        'folder_id' => $folder_id,
        'folder' => [
            'id' => $folder_id,
            'name' => $name,
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create folder: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

