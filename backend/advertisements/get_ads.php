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

try {
    // Check if advertisements table exists
    $check_table = "SHOW TABLES LIKE 'advertisements'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) == 0) {
        echo json_encode([
            'success' => true,
            'ads' => []
        ]);
        exit();
    }
    
    // Get optional filter
    $placement_id = isset($_GET['placement_id']) ? intval($_GET['placement_id']) : null;
    
    // Build query
    $sql = "SELECT a.*, ap.name as placement_name, ap.code as placement_code, ap.width, ap.height, ap.location,
            u.username as creator_name
            FROM advertisements a
            INNER JOIN ad_placements ap ON a.placement_id = ap.id
            LEFT JOIN users u ON a.created_by = u.id";
    
    if ($placement_id) {
        $placement_id_escaped = mysqli_real_escape_string($conn, $placement_id);
        $sql .= " WHERE a.placement_id = '$placement_id_escaped'";
    }
    
    $sql .= " ORDER BY a.created_at DESC";
    
    $result = mysqli_query($conn, $sql);
    
    $ads = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $ads[] = [
                'id' => intval($row['id']),
                'placement_id' => intval($row['placement_id']),
                'placement_name' => $row['placement_name'],
                'placement_code' => $row['placement_code'],
                'title' => $row['title'],
                'image_path' => $row['image_path'],
                'link_url' => $row['link_url'],
                'is_active' => (bool)$row['is_active'],
                'start_date' => $row['start_date'],
                'end_date' => $row['end_date'],
                'clicks' => intval($row['clicks']),
                'impressions' => intval($row['impressions']),
                'width' => intval($row['width']),
                'height' => intval($row['height']),
                'location' => $row['location'],
                'creator_name' => $row['creator_name'],
                'created_at' => $row['created_at']
            ];
        }
    }
    
    echo json_encode([
        'success' => true,
        'ads' => $ads
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

