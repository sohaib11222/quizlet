<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$user_id = getUserId();
$set_id = isset($_POST['set_id']) ? intval($_POST['set_id']) : null;

if (!$set_id) {
    echo json_encode(['success' => false, 'message' => 'Set ID is required']);
    exit();
}

try {
    // Check if table exists, create if not
    $check_table = "SHOW TABLES LIKE 'favorites'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) === 0) {
        $create_table_sql = "CREATE TABLE IF NOT EXISTS `favorites` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `user_id` int(11) NOT NULL,
            `set_id` int(11) NOT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `unique_user_set_favorite` (`user_id`, `set_id`),
            KEY `user_id` (`user_id`),
            KEY `set_id` (`set_id`),
            CONSTRAINT `fk_favorites_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_favorites_set` FOREIGN KEY (`set_id`) REFERENCES `flashcard_sets` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!mysqli_query($conn, $create_table_sql)) {
            throw new Exception('Failed to create favorites table: ' . mysqli_error($conn));
        }
    }
    
    // Check if already favorited
    $check_sql = "SELECT id FROM favorites WHERE user_id = '$user_id' AND set_id = '$set_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        echo json_encode(['success' => false, 'message' => 'Already in favorites']);
        exit();
    }
    
    // Verify set exists
    $set_check = "SELECT id FROM flashcard_sets WHERE id = '$set_id'";
    $set_result = mysqli_query($conn, $set_check);
    
    if (!$set_result || mysqli_num_rows($set_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Flashcard set not found']);
        exit();
    }
    
    // Add to favorites
    $insert_sql = "INSERT INTO favorites (user_id, set_id) VALUES ('$user_id', '$set_id')";
    
    if (mysqli_query($conn, $insert_sql)) {
        echo json_encode(['success' => true, 'message' => 'Added to favorites']);
    } else {
        throw new Exception('Failed to add favorite: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    error_log("Error in add_favorite.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($conn);
?>

