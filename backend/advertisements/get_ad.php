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

// Get ad ID
$ad_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($ad_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid advertisement ID']);
    exit();
}

try {
    $ad_id_escaped = mysqli_real_escape_string($conn, $ad_id);
    
    $sql = "SELECT a.*, ap.name as placement_name, ap.code as placement_code, ap.width, ap.height, ap.location
            FROM advertisements a
            INNER JOIN ad_placements ap ON a.placement_id = ap.id
            WHERE a.id = '$ad_id_escaped'";
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result || mysqli_num_rows($result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Advertisement not found']);
        exit();
    }
    
    $ad = mysqli_fetch_assoc($result);
    
    echo json_encode([
        'success' => true,
        'ad' => [
            'id' => intval($ad['id']),
            'placement_id' => intval($ad['placement_id']),
            'placement_name' => $ad['placement_name'],
            'placement_code' => $ad['placement_code'],
            'title' => $ad['title'],
            'image_path' => $ad['image_path'],
            'link_url' => $ad['link_url'],
            'is_active' => (bool)$ad['is_active'],
            'start_date' => $ad['start_date'],
            'end_date' => $ad['end_date'],
            'width' => intval($ad['width']),
            'height' => intval($ad['height']),
            'location' => $ad['location']
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

