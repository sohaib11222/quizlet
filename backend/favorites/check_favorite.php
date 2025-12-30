<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'is_favorite' => false]);
    exit();
}

$user_id = getUserId();
$set_id = isset($_GET['set_id']) ? intval($_GET['set_id']) : null;

if (!$set_id) {
    echo json_encode(['success' => false, 'is_favorite' => false]);
    exit();
}

try {
    // Check if table exists
    $check_table = "SHOW TABLES LIKE 'favorites'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) === 0) {
        echo json_encode(['success' => true, 'is_favorite' => false]);
        exit();
    }
    
    // Check if favorited
    $check_sql = "SELECT id FROM favorites WHERE user_id = '$user_id' AND set_id = '$set_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    $is_favorite = ($check_result && mysqli_num_rows($check_result) > 0);
    
    echo json_encode(['success' => true, 'is_favorite' => $is_favorite]);
    
} catch (Exception $e) {
    error_log("Error in check_favorite.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'is_favorite' => false]);
}

mysqli_close($conn);
?>

