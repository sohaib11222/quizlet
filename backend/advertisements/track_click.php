<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Get ad ID from POST
$input = json_decode(file_get_contents('php://input'), true);
$ad_id = isset($input['ad_id']) ? intval($input['ad_id']) : 0;

if ($ad_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid ad ID']);
    exit();
}

try {
    $ad_id_escaped = mysqli_real_escape_string($conn, $ad_id);
    
    // Increment clicks
    $sql = "UPDATE advertisements SET clicks = clicks + 1 WHERE id = '$ad_id_escaped'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

mysqli_close($conn);
?>

