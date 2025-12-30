<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Get placement code from query string
$placement_code = isset($_GET['placement_code']) ? trim($_GET['placement_code']) : '';

if (empty($placement_code)) {
    echo json_encode(['success' => false, 'message' => 'Placement code is required']);
    exit();
}

try {
    // Check if tables exist
    $check_placements = "SHOW TABLES LIKE 'ad_placements'";
    $check_ads = "SHOW TABLES LIKE 'advertisements'";
    
    $placements_exist = (mysqli_query($conn, $check_placements) && mysqli_num_rows(mysqli_query($conn, $check_placements)) > 0);
    $ads_exist = (mysqli_query($conn, $check_ads) && mysqli_num_rows(mysqli_query($conn, $check_ads)) > 0);
    
    if (!$placements_exist || !$ads_exist) {
        echo json_encode(['success' => false, 'message' => 'Advertisements not configured']);
        exit();
    }
    
    // Get placement ID
    $placement_code_escaped = mysqli_real_escape_string($conn, $placement_code);
    $placement_sql = "SELECT id FROM ad_placements WHERE code = '$placement_code_escaped'";
    $placement_result = mysqli_query($conn, $placement_sql);
    
    if (!$placement_result || mysqli_num_rows($placement_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Placement not found']);
        exit();
    }
    
    $placement = mysqli_fetch_assoc($placement_result);
    $placement_id = $placement['id'];
    
    // Get active ad for this placement
    $today = date('Y-m-d');
    $ad_sql = "SELECT * FROM advertisements 
               WHERE placement_id = '$placement_id' 
               AND is_active = 1
               AND (start_date IS NULL OR start_date <= '$today')
               AND (end_date IS NULL OR end_date >= '$today')
               ORDER BY created_at DESC
               LIMIT 1";
    
    $ad_result = mysqli_query($conn, $ad_sql);
    
    if ($ad_result && mysqli_num_rows($ad_result) > 0) {
        $ad = mysqli_fetch_assoc($ad_result);
        
        // Increment impressions
        $ad_id = $ad['id'];
        $update_impressions = "UPDATE advertisements SET impressions = impressions + 1 WHERE id = '$ad_id'";
        mysqli_query($conn, $update_impressions);
        
        echo json_encode([
            'success' => true,
            'ad' => [
                'id' => intval($ad['id']),
                'title' => $ad['title'],
                'image_path' => $ad['image_path'],
                'link_url' => $ad['link_url']
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No active ad found']);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

