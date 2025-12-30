<?php
// Setup script for notifications tables
require_once '../conn.php';

// Read SQL file
$sql_file = __DIR__ . '/create_notifications_table.sql';
$sql = file_get_contents($sql_file);

// Execute SQL
if (mysqli_multi_query($conn, $sql)) {
    do {
        // Store first result set
        if ($result = mysqli_store_result($conn)) {
            mysqli_free_result($result);
        }
    } while (mysqli_next_result($conn));
    
    echo "Notifications tables created successfully!<br>";
    echo "<a href='../../view/superadmin/pages/notification/notification-management.php'>Go to Notification Management</a>";
} else {
    echo "Error creating tables: " . mysqli_error($conn);
}

mysqli_close($conn);
?>

