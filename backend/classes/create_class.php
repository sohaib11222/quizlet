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

// Check if classes table exists, create if not
$check_table = "SHOW TABLES LIKE 'classes'";
$result = mysqli_query($conn, $check_table);
if (!$result || mysqli_num_rows($result) == 0) {
    // Create table
    $create_table = "CREATE TABLE IF NOT EXISTS `classes` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(255) NOT NULL,
        `school` varchar(255) DEFAULT NULL,
        `user_id` int(11) NOT NULL,
        `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`),
        KEY `user_id` (`user_id`),
        KEY `created_at` (`created_at`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    if (!mysqli_query($conn, $create_table)) {
        echo json_encode([
            'success' => false, 
            'message' => 'Failed to create classes table: ' . mysqli_error($conn)
        ]);
        exit();
    }
}

// Get form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$school = isset($_POST['school']) ? trim($_POST['school']) : '';

// Validate input
if (empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Class name is required']);
    exit();
}

// Get user ID
$user_id = getUserId();

// Escape input
$name_escaped = mysqli_real_escape_string($conn, $name);
$school_escaped = mysqli_real_escape_string($conn, $school);

// Insert class
$sql = "INSERT INTO `classes` (`name`, `school`, `user_id`) 
        VALUES ('$name_escaped', '$school_escaped', $user_id)";

if (mysqli_query($conn, $sql)) {
    $class_id = mysqli_insert_id($conn);
    
    echo json_encode([
        'success' => true,
        'message' => 'Class created successfully',
        'class_id' => $class_id,
        'class' => [
            'id' => $class_id,
            'name' => $name,
            'school' => $school,
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to create class: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

