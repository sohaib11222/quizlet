<?php
/**
 * Create advertisements tables
 * Run this file once to create the ad_placements and advertisements tables
 */

require_once '../conn.php';

echo "<h2>Creating advertisements tables...</h2>";

// Read SQL file
$sql_file = __DIR__ . '/create_advertisements_table.sql';
$sql = file_get_contents($sql_file);

// Split by semicolon to execute each statement
$statements = array_filter(array_map('trim', explode(';', $sql)));

foreach ($statements as $statement) {
    if (empty($statement) || strpos($statement, '--') === 0) {
        continue;
    }
    
    // Skip DROP statements (commented out by default)
    if (stripos($statement, 'DROP TABLE') !== false) {
        echo "<p style='color: orange;'>⚠ Skipping DROP TABLE (commented out for safety)</p>";
        continue;
    }
    
    // Skip INSERT IGNORE statements if table doesn't exist yet
    if (stripos($statement, 'INSERT IGNORE') !== false) {
        $check_table = "SHOW TABLES LIKE 'ad_placements'";
        $table_check = mysqli_query($conn, $check_table);
        if (!$table_check || mysqli_num_rows($table_check) == 0) {
            echo "<p style='color: orange;'>⚠ Skipping INSERT (table not created yet)</p>";
            continue;
        }
    }
    
    // Handle ALTER TABLE - check if constraint already exists
    if (stripos($statement, 'ALTER TABLE') !== false && stripos($statement, 'ADD UNIQUE KEY') !== false) {
        // Check if unique_code key already exists
        $check_key = "SHOW INDEX FROM ad_placements WHERE Key_name = 'unique_code'";
        $key_result = mysqli_query($conn, $check_key);
        if ($key_result && mysqli_num_rows($key_result) > 0) {
            echo "<p style='color: orange;'>⚠ Unique constraint 'unique_code' already exists, skipping</p>";
            continue;
        }
    }
    
    if (mysqli_query($conn, $statement)) {
        echo "<p style='color: green;'>✓ Executed successfully</p>";
    } else {
        $error = mysqli_error($conn);
        // Ignore duplicate key errors for INSERT IGNORE
        if (stripos($statement, 'INSERT IGNORE') !== false && (stripos($error, 'Duplicate') !== false || stripos($error, '1062') !== false)) {
            echo "<p style='color: orange;'>⚠ Skipped (already exists)</p>";
        } 
        // Ignore duplicate key name errors for ALTER TABLE
        else if (stripos($statement, 'ALTER TABLE') !== false && (stripos($error, 'Duplicate key name') !== false || stripos($error, '1061') !== false)) {
            echo "<p style='color: orange;'>⚠ Key already exists, skipping</p>";
        } else {
            echo "<p style='color: red;'>✗ Error: " . $error . "</p>";
            echo "<p style='color: gray;'>Statement: " . htmlspecialchars(substr($statement, 0, 100)) . "...</p>";
        }
    }
}

echo "<h3>Setup complete!</h3>";
echo "<p><a href='../../../view/superadmin/pages/advertisements/advertisement-management.php'>Go to Advertisement Management</a></p>";

mysqli_close($conn);
?>

