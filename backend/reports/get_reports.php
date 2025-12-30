<?php
// Start output buffering to catch any unwanted output
ob_start();

session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Clear any output that might have been generated
ob_clean();

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$valid_filters = ['all', 'pending', 'resolved', 'dismissed'];
if (!in_array($filter, $valid_filters)) {
    $filter = 'all';
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Check database connection
if (!$conn) {
    echo json_encode([
        'success' => false,
        'message' => 'Database connection failed'
    ]);
    exit();
}

try {
    // Check if table exists, create if not
    $check_table = "SHOW TABLES LIKE 'content_reports'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result) {
        throw new Exception('Failed to check table existence: ' . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($table_result) === 0) {
        // Create table
        $create_table_sql = "CREATE TABLE IF NOT EXISTS `content_reports` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `content_type` enum('flashcard_set','flashcard','user','comment') NOT NULL DEFAULT 'flashcard_set',
            `content_id` int(11) NOT NULL,
            `reporter_id` int(11) NOT NULL,
            `reason` varchar(255) NOT NULL,
            `description` text DEFAULT NULL,
            `status` enum('pending','resolved','dismissed') NOT NULL DEFAULT 'pending',
            `resolved_by` int(11) DEFAULT NULL,
            `resolved_at` timestamp NULL DEFAULT NULL,
            `resolution_notes` text DEFAULT NULL,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `content_type_id` (`content_type`, `content_id`),
            KEY `reporter_id` (`reporter_id`),
            KEY `status` (`status`),
            KEY `resolved_by` (`resolved_by`),
            KEY `created_at` (`created_at`),
            CONSTRAINT `fk_reports_reporter` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
            CONSTRAINT `fk_reports_resolver` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!mysqli_query($conn, $create_table_sql)) {
            throw new Exception('Failed to create content_reports table: ' . mysqli_error($conn));
        }
    }
    
    // Build query - use LEFT JOIN for reporter to handle missing users
    $sql = "SELECT 
                cr.id,
                cr.content_type,
                cr.content_id,
                cr.reason,
                cr.description,
                cr.status,
                cr.created_at,
                cr.resolved_at,
                cr.resolution_notes,
                COALESCE(u.username, 'Unknown User') as reporter_username,
                COALESCE(u.email, '') as reporter_email,
                resolver.username as resolver_username
            FROM content_reports cr
            LEFT JOIN users u ON cr.reporter_id = u.id
            LEFT JOIN users resolver ON cr.resolved_by = resolver.id
            WHERE 1=1";
    
    // Add status filter
    if ($filter !== 'all') {
        $filter_escaped = mysqli_real_escape_string($conn, $filter);
        $sql .= " AND cr.status = '$filter_escaped'";
    }
    
    // Add search filter
    if (!empty($search)) {
        $search_escaped = mysqli_real_escape_string($conn, $search);
        $sql .= " AND (
                    cr.reason LIKE '%$search_escaped%' 
                    OR cr.description LIKE '%$search_escaped%'
                    OR u.username LIKE '%$search_escaped%'
                )";
    }
    
    $sql .= " ORDER BY cr.created_at DESC";
    
    // Log query for debugging
    error_log("Reports query: " . $sql);
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result) {
        $error_msg = 'Database query failed: ' . mysqli_error($conn);
        error_log("SQL Error in get_reports.php: " . $error_msg);
        error_log("SQL Query: " . $sql);
        throw new Exception($error_msg);
    }
    
    $num_rows = mysqli_num_rows($result);
    error_log("Query returned $num_rows rows");
    
    $reports = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Get content title based on content type
        $content_title = 'Unknown';
        
        if ($row['content_type'] === 'flashcard_set') {
            $content_id_escaped = mysqli_real_escape_string($conn, $row['content_id']);
            $title_query = "SELECT title FROM flashcard_sets WHERE id = '$content_id_escaped'";
            $title_result = mysqli_query($conn, $title_query);
            if ($title_result && $title_row = mysqli_fetch_assoc($title_result)) {
                $content_title = $title_row['title'] ?? 'Flashcard Set #' . $row['content_id'];
            } else {
                $content_title = 'Flashcard Set #' . $row['content_id'];
            }
        } elseif ($row['content_type'] === 'flashcard') {
            $content_title = 'Flashcard #' . $row['content_id'];
        } elseif ($row['content_type'] === 'user') {
            $content_id_escaped = mysqli_real_escape_string($conn, $row['content_id']);
            $user_query = "SELECT username FROM users WHERE id = '$content_id_escaped'";
            $user_result = mysqli_query($conn, $user_query);
            if ($user_result && $user_row = mysqli_fetch_assoc($user_result)) {
                $content_title = $user_row['username'] ?? 'User #' . $row['content_id'];
            } else {
                $content_title = 'User #' . $row['content_id'];
            }
        } else {
            $content_title = ucfirst($row['content_type']) . ' #' . $row['content_id'];
        }
        
        $reports[] = [
            'id' => $row['id'],
            'content_type' => $row['content_type'],
            'content_id' => $row['content_id'],
            'content_title' => $content_title,
            'reporter_username' => $row['reporter_username'] ?? 'Unknown',
            'reporter_email' => $row['reporter_email'] ?? '',
            'reason' => $row['reason'] ?? '',
            'description' => $row['description'] ?? '',
            'status' => $row['status'] ?? 'pending',
            'created_at' => $row['created_at'] ?? date('Y-m-d H:i:s'),
            'reported_date' => date('Y-m-d', strtotime($row['created_at'] ?? 'now')),
            'resolved_at' => $row['resolved_at'],
            'resolver_username' => $row['resolver_username'],
            'resolution_notes' => $row['resolution_notes']
        ];
    }
    
    // Get counts
    $counts = [
        'all' => 0,
        'pending' => 0,
        'resolved' => 0,
        'dismissed' => 0
    ];
    
    $count_sql = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                    SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) as resolved,
                    SUM(CASE WHEN status = 'dismissed' THEN 1 ELSE 0 END) as dismissed
                  FROM content_reports";
    $count_result = mysqli_query($conn, $count_sql);
    if ($count_result) {
        $count_row = mysqli_fetch_assoc($count_result);
        if ($count_row) {
            $counts['all'] = intval($count_row['total'] ?? 0);
            $counts['pending'] = intval($count_row['pending'] ?? 0);
            $counts['resolved'] = intval($count_row['resolved'] ?? 0);
            $counts['dismissed'] = intval($count_row['dismissed'] ?? 0);
        }
    } else {
        error_log("Count query failed: " . mysqli_error($conn));
    }
    
    // Clear any output before sending JSON
    ob_clean();
    
    echo json_encode([
        'success' => true,
        'reports' => $reports,
        'counts' => $counts
    ]);
    
    // End output buffering
    ob_end_flush();
    exit();
    
} catch (Exception $e) {
    ob_clean();
    error_log("Error in get_reports.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'error_details' => [
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
    ob_end_flush();
    exit();
} catch (Error $e) {
    ob_clean();
    error_log("Fatal error in get_reports.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'Fatal error: ' . $e->getMessage()
    ]);
    ob_end_flush();
    exit();
}

if (isset($conn)) {
    mysqli_close($conn);
}
?>

