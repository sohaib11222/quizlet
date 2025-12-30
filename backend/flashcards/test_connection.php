<?php
// Test script to check database connection and table existence
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

$results = [
    'database_connected' => false,
    'user_logged_in' => false,
    'user_id' => null,
    'tables_exist' => [],
    'errors' => []
];

// Check database connection
if ($conn) {
    $results['database_connected'] = true;
} else {
    $results['errors'][] = 'Database connection failed: ' . mysqli_connect_error();
    echo json_encode($results);
    exit();
}

// Check if user is logged in
if (isLoggedIn()) {
    $results['user_logged_in'] = true;
    $results['user_id'] = getUserId();
} else {
    $results['errors'][] = 'User not logged in';
}

// Check if tables exist
$tables = ['flashcard_sets', 'flashcards'];
foreach ($tables as $table) {
    $check_sql = "SHOW TABLES LIKE '$table'";
    $result = mysqli_query($conn, $check_sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $results['tables_exist'][$table] = true;
        
        // Get table structure
        $desc_sql = "DESCRIBE `$table`";
        $desc_result = mysqli_query($conn, $desc_sql);
        $columns = [];
        while ($row = mysqli_fetch_assoc($desc_result)) {
            $columns[] = $row['Field'];
        }
        $results['tables_exist'][$table . '_columns'] = $columns;
    } else {
        $results['tables_exist'][$table] = false;
        $results['errors'][] = "Table '$table' does not exist";
    }
}

echo json_encode($results, JSON_PRETTY_PRINT);
mysqli_close($conn);
?>

