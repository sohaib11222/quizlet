<?php
/**
 * Create user_limits table
 * Run this file once to create the user_limits table
 */

require_once '../conn.php';

echo "<h2>Creating user_limits table...</h2>";

// Read SQL file
$sql_file = __DIR__ . '/create_user_limits_table.sql';
$sql = file_get_contents($sql_file);

// Split by semicolon to execute each statement
$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach ($statements as $statement) {
    if (empty($statement) || strpos($statement, '--') === 0) {
        continue;
    }
    
    if (mysqli_query($conn, $statement)) {
        echo "<p style='color: green;'>✓ Executed successfully</p>";
    } else {
        echo "<p style='color: red;'>✗ Error: " . mysqli_error($conn) . "</p>";
        echo "<p style='color: gray;'>Statement: " . htmlspecialchars(substr($statement, 0, 100)) . "...</p>";
    }
}

echo "<h3>Setup complete!</h3>";
echo "<p><a href='../../view/superadmin/pages/user-limits-settings.php'>Go to User Limits Settings</a></p>";

mysqli_close($conn);
?>

