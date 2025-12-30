<?php
// Start output buffering to prevent any output before JSON
ob_start();

require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    ob_end_flush();
    exit();
}

try {
    // Check if ad_placements table exists
    $check_table = "SHOW TABLES LIKE 'ad_placements'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) == 0) {
        ob_clean();
        echo json_encode([
            'success' => true,
            'placements' => [],
            'message' => 'Ad placements table not found. Please run setup script.'
        ]);
        ob_end_flush();
        exit();
    }
    
    // Get all placements
    $sql = "SELECT * FROM ad_placements ORDER BY location, name";
    $result = mysqli_query($conn, $sql);
    
    $placements = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $placements[] = [
                'id' => intval($row['id']),
                'name' => $row['name'],
                'code' => $row['code'],
                'description' => $row['description'],
                'width' => intval($row['width']),
                'height' => intval($row['height']),
                'location' => $row['location']
            ];
        }
    } else {
        throw new Exception('Failed to query placements: ' . mysqli_error($conn));
    }
    
    ob_clean();
    echo json_encode([
        'success' => true,
        'placements' => $placements
    ]);
    ob_end_flush();
    
} catch (Exception $e) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
    ob_end_flush();
}

mysqli_close($conn);
?>

