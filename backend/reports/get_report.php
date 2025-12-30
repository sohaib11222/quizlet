<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$report_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$report_id) {
    echo json_encode(['success' => false, 'message' => 'Report ID is required']);
    exit();
}

try {
    $report_id_escaped = mysqli_real_escape_string($conn, $report_id);
    
    $sql = "SELECT 
                cr.*,
                u.username as reporter_username,
                u.email as reporter_email,
                resolver.username as resolver_username,
                CASE 
                    WHEN cr.content_type = 'flashcard_set' THEN fs.title
                    WHEN cr.content_type = 'flashcard' THEN CONCAT('Flashcard #', cr.content_id)
                    WHEN cr.content_type = 'user' THEN u2.username
                    ELSE CONCAT(cr.content_type, ' #', cr.content_id)
                END as content_title,
                CASE 
                    WHEN cr.content_type = 'flashcard_set' THEN fs.description
                    ELSE NULL
                END as content_description
            FROM content_reports cr
            INNER JOIN users u ON cr.reporter_id = u.id
            LEFT JOIN users resolver ON cr.resolved_by = resolver.id
            LEFT JOIN flashcard_sets fs ON cr.content_type = 'flashcard_set' AND cr.content_id = fs.id
            LEFT JOIN users u2 ON cr.content_type = 'user' AND cr.content_id = u2.id
            WHERE cr.id = '$report_id_escaped'";
    
    $result = mysqli_query($conn, $sql);
    
    if (!$result || mysqli_num_rows($result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Report not found']);
        exit();
    }
    
    $report = mysqli_fetch_assoc($result);
    
    echo json_encode([
        'success' => true,
        'report' => [
            'id' => $report['id'],
            'content_type' => $report['content_type'],
            'content_id' => $report['content_id'],
            'content_title' => $report['content_title'] ?? 'Unknown',
            'content_description' => $report['content_description'] ?? null,
            'reporter_username' => $report['reporter_username'],
            'reporter_email' => $report['reporter_email'],
            'reason' => $report['reason'],
            'description' => $report['description'],
            'status' => $report['status'],
            'created_at' => $report['created_at'],
            'resolved_at' => $report['resolved_at'],
            'resolver_username' => $report['resolver_username'],
            'resolution_notes' => $report['resolution_notes']
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Error in get_report.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

