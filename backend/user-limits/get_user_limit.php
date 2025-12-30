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

// Get user role
$user_role = getUserRole();

// Check if user_limits table exists
$check_table = "SHOW TABLES LIKE 'user_limits'";
$table_result = mysqli_query($conn, $check_table);

if (!$table_result || mysqli_num_rows($table_result) == 0) {
    // Return default limits if table doesn't exist
    $default_limits = [
        'student' => ['max_sets' => 30, 'max_folders' => 10],
        'admin' => ['max_sets' => 100, 'max_folders' => 50]
    ];
    
    echo json_encode([
        'success' => true,
        'limit' => $default_limits[$user_role] ?? $default_limits['student']
    ]);
    exit();
}

// Get limit for user's role
$role_escaped = mysqli_real_escape_string($conn, $user_role);
$sql = "SELECT max_sets, max_folders FROM user_limits WHERE role = '$role_escaped'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $limit = mysqli_fetch_assoc($result);
    echo json_encode([
        'success' => true,
        'limit' => [
            'max_sets' => intval($limit['max_sets']),
            'max_folders' => intval($limit['max_folders'])
        ]
    ]);
} else {
    // Return default if not found
    $default_limits = [
        'student' => ['max_sets' => 30, 'max_folders' => 10],
        'admin' => ['max_sets' => 100, 'max_folders' => 50]
    ];
    
    echo json_encode([
        'success' => true,
        'limit' => $default_limits[$user_role] ?? $default_limits['student']
    ]);
}

mysqli_close($conn);
?>

