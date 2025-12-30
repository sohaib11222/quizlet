<?php
/**
 * Add status column to flashcard_sets table
 * Run this file once to add the status column for approval/rejection functionality
 */

require_once '../conn.php';

echo "<h2>Adding status column to flashcard_sets table...</h2>";

// Check if status column already exists
$check_status = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'status'";
$result = mysqli_query($conn, $check_status);

if (mysqli_num_rows($result) > 0) {
    echo "<p style='color: orange;'>Status column already exists. No changes needed.</p>";
} else {
    // Add status column
    $sql = "ALTER TABLE `flashcard_sets` 
            ADD COLUMN `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending' AFTER `editable_by`";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✓ Status column added successfully!</p>";
        
        // Add index on status
        $index_sql = "ALTER TABLE `flashcard_sets` ADD INDEX `idx_status` (`status`)";
        if (mysqli_query($conn, $index_sql)) {
            echo "<p style='color: green;'>✓ Index on status column added successfully!</p>";
        } else {
            echo "<p style='color: orange;'>Index may already exist: " . mysqli_error($conn) . "</p>";
        }
        
        // Update existing records to 'approved' (for backward compatibility)
        $update_sql = "UPDATE `flashcard_sets` SET `status` = 'approved' WHERE `status` = 'pending' OR `status` IS NULL";
        if (mysqli_query($conn, $update_sql)) {
            $affected = mysqli_affected_rows($conn);
            echo "<p style='color: blue;'>Updated $affected existing flashcard sets to 'approved' status.</p>";
        }
        
    } else {
        echo "<p style='color: red;'>Error adding status column: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);
echo "<p><a href='../../view/superadmin/pages/study-set/study-set-management.php'>Go to Study Set Management</a></p>";
?>

