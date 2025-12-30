<?php
// Test script to check database connection and table creation
ob_start();
session_start();
require_once __DIR__ . '/../database/conn.php';

header('Content-Type: application/json');

echo "Testing database connection...\n";
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit();
}
echo "Database connection: OK\n\n";

// Check if textbooks table exists
$check_table = "SHOW TABLES LIKE 'textbooks'";
$result = mysqli_query($conn, $check_table);
if (!$result || mysqli_num_rows($result) == 0) {
    echo "Textbooks table does not exist. Creating...\n";
    
    $sql_file = __DIR__ . '/../database/structure/create_textbooks_table.sql';
    if (file_exists($sql_file)) {
        $sql = file_get_contents($sql_file);
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (empty($statement) || strpos($statement, '--') === 0) {
                continue;
            }
            $create_result = mysqli_query($conn, $statement);
            if (!$create_result) {
                echo "Error: " . mysqli_error($conn) . "\n";
                echo "Statement: " . substr($statement, 0, 100) . "...\n\n";
            } else {
                echo "Table created successfully\n";
            }
        }
    } else {
        echo "SQL file not found: $sql_file\n";
    }
} else {
    echo "Textbooks table exists\n";
}

// Test query
$test_sql = "SELECT COUNT(*) as count FROM textbooks";
$test_result = mysqli_query($conn, $test_sql);
if ($test_result) {
    $row = mysqli_fetch_assoc($test_result);
    echo "Textbooks count: " . $row['count'] . "\n";
} else {
    echo "Error querying textbooks: " . mysqli_error($conn) . "\n";
}

mysqli_close($conn);
ob_end_flush();
?>

