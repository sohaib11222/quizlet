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

// Get user ID
$user_id = getUserId();

// Check if classes table exists
$check_table = "SHOW TABLES LIKE 'classes'";
$result = mysqli_query($conn, $check_table);
if (!$result || mysqli_num_rows($result) == 0) {
    echo json_encode([
        'success' => true,
        'classes' => []
    ]);
    exit();
}

// Get classes for the user
$sql = "SELECT id, name, school, created_at, updated_at 
        FROM classes 
        WHERE user_id = $user_id 
        ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

if ($result) {
    $classes = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $classes[] = [
            'id' => intval($row['id']),
            'name' => $row['name'],
            'school' => $row['school'],
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at']
        ];
    }
    
    echo json_encode([
        'success' => true,
        'classes' => $classes
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to fetch classes: ' . mysqli_error($conn)
    ]);
}

mysqli_close($conn);
?>

