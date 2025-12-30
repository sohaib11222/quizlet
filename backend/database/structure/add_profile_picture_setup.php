<?php
// Profile Picture Database Setup - Run this once to add profile_picture field
require_once '../conn.php';

// Read SQL file
$sql = file_get_contents('add_profile_picture_field.sql');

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
    echo "<br><strong>Profile picture field added successfully!</strong><br>";
    echo "Users can now upload profile pictures.<br>";
} else {
    echo "<br><strong>Some errors occurred during setup.</strong><br>";
}

mysqli_close($conn);
?>

