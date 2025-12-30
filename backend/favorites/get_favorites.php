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

try {
    // Check if table exists, create if not
    $check_table = "SHOW TABLES LIKE 'favorites'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) === 0) {
        // Create table if it doesn't exist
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
    
    // Get user's favorites with flashcard set details
    $sql = "SELECT 
                f.id as favorite_id,
                f.set_id,
                fs.title,
                fs.description,
                u.username as creator_username,
                (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count,
                f.created_at
            FROM favorites f
            INNER JOIN flashcard_sets fs ON f.set_id = fs.id
            LEFT JOIN users u ON fs.user_id = u.id
            WHERE f.user_id = '$user_id'
            ORDER BY f.created_at DESC";
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        throw new Exception('Failed to fetch favorites: ' . mysqli_error($conn));
    }
    
    $favorites = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $favorites[] = [
            'id' => $row['set_id'],
            'favorite_id' => $row['favorite_id'],
            'title' => $row['title'],
            'description' => $row['description'] ?? '',
            'creator' => $row['creator_username'] ?? 'Unknown',
            'card_count' => intval($row['card_count'] ?? 0),
            'created_at' => $row['created_at']
        ];
    }
    
    echo json_encode(['success' => true, 'favorites' => $favorites]);
    
} catch (Exception $e) {
    error_log("Error in get_favorites.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage(), 'favorites' => []]);
}

mysqli_close($conn);
?>

