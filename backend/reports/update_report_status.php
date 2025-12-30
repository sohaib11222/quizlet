<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$report_id = isset($_POST['report_id']) ? intval($_POST['report_id']) : null;
$status = isset($_POST['status']) ? trim($_POST['status']) : '';
$resolution_notes = isset($_POST['resolution_notes']) ? trim($_POST['resolution_notes']) : '';

if (!$report_id) {
    echo json_encode(['success' => false, 'message' => 'Report ID is required']);
    exit();
}

$valid_statuses = ['pending', 'resolved', 'dismissed'];
if (!in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit();
}

try {
    $user_id = getUserId();
    $report_id_escaped = mysqli_real_escape_string($conn, $report_id);
    $status_escaped = mysqli_real_escape_string($conn, $status);
    $resolution_notes_escaped = mysqli_real_escape_string($conn, $resolution_notes);
    
    // Check if report exists
    $check_sql = "SELECT id FROM content_reports WHERE id = '$report_id_escaped'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (!$check_result || mysqli_num_rows($check_result) === 0) {
        echo json_encode(['success' => false, 'message' => 'Report not found']);
        exit();
    }
    
    // Update report status
    if ($status === 'resolved' || $status === 'dismissed') {
        $update_sql = "UPDATE content_reports 
                       SET status = '$status_escaped',
                           resolved_by = '$user_id',
                           resolved_at = NOW(),
                           resolution_notes = " . ($resolution_notes_escaped ? "'$resolution_notes_escaped'" : "NULL") . "
                       WHERE id = '$report_id_escaped'";
    } else {
        $update_sql = "UPDATE content_reports 
                       SET status = '$status_escaped',
                           resolved_by = NULL,
                           resolved_at = NULL,
                           resolution_notes = NULL
                       WHERE id = '$report_id_escaped'";
    }
    
    if (mysqli_query($conn, $update_sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Report status updated successfully'
        ]);
    } else {
        throw new Exception('Failed to update report: ' . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    error_log("Error in update_report_status.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

