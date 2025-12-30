<?php
require_once '../conn.php';

// Read and execute SQL file
$sql_file = __DIR__ . '/create_folders_table.sql';
$sql = file_get_contents($sql_file);

if ($sql === false) {
    die("Error: Could not read SQL file: $sql_file\n");
}

// Execute SQL statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach ($statements as $statement) {
    if (!empty($statement)) {
        if (mysqli_query($conn, $statement)) {
            echo "✓ Executed successfully\n";
        } else {
            echo "✗ Error: " . mysqli_error($conn) . "\n";
            echo "SQL: " . $statement . "\n\n";
        }
    }
}

echo "\nFolders table setup complete!\n";
mysqli_close($conn);
?>

