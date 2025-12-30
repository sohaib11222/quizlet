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
    // Remove from favorites
    $delete_sql = "DELETE FROM favorites WHERE user_id = '$user_id' AND set_id = '$set_id'";
    
    if (mysqli_query($conn, $delete_sql)) {
        $affected_rows = mysqli_affected_rows($conn);
        if ($affected_rows > 0) {
            echo json_encode(['success' => true, 'message' => 'Removed from favorites']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Favorite not found']);
        }
    } else {
        throw new Exception('Failed to remove favorite: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    error_log("Error in remove_favorite.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($conn);
?>

