<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get ad ID
$ad_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($ad_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid advertisement ID']);
    exit();
}

try {
    // Get ad to delete image file
    $ad_id_escaped = mysqli_real_escape_string($conn, $ad_id);
    $get_ad = "SELECT image_path FROM advertisements WHERE id = '$ad_id_escaped'";
    $ad_result = mysqli_query($conn, $get_ad);
    
    if (!$ad_result || mysqli_num_rows($ad_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Advertisement not found']);
        exit();
    }
    
    $ad = mysqli_fetch_assoc($ad_result);
    
    // Delete image file
    if ($ad['image_path'] && file_exists('../../../' . $ad['image_path'])) {
        @unlink('../../../' . $ad['image_path']);
    }
    
    // Delete advertisement
    $sql = "DELETE FROM advertisements WHERE id = '$ad_id_escaped'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Advertisement deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to delete advertisement: ' . mysqli_error($conn)
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

