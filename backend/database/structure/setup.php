<?php
// Database setup script - Run this once to create the users table
require_once '../conn.php';

// Read SQL file
$sql = file_get_contents('create_users_table.sql');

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
    echo "<br><strong>Database setup completed successfully!</strong><br>";
    echo "Default admin credentials:<br>";
    echo "Email: admin@quizyall.com<br>";
    echo "Password: admin123<br>";
} else {
    echo "<br><strong>Some errors occurred during setup.</strong><br>";
}

mysqli_close($conn);
?>

