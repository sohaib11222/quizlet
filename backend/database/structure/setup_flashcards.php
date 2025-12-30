<?php
// Database setup script - Run this once to create the flashcard tables
require_once '../conn.php';

// Read SQL file
$sql_file = __DIR__ . '/create_flashcards_tables.sql';
if (!file_exists($sql_file)) {
    die("SQL file not found: $sql_file");
}

$sql = file_get_contents($sql_file);

// Split SQL statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

$success = true;
foreach ($statements as $statement) {
    if (!empty($statement)) {
        if (mysqli_query($conn, $statement)) {
            echo "✓ Executed: " . substr($statement, 0, 50) . "...<br>";
        } else {
            echo "✗ Error: " . mysqli_error($conn) . "<br>";
            $success = false;
        }
    }
}

if ($success) {
    echo "<br><strong>Flashcard tables setup completed successfully!</strong><br>";
} else {
    echo "<br><strong>Some errors occurred during setup.</strong><br>";
}

mysqli_close($conn);
?>

