<?php
// Quick fix for missing image_path column
require_once '../conn.php';

// Check if column exists
$check = "SHOW COLUMNS FROM `flashcards` LIKE 'image_path'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) == 0) {
    // Column doesn't exist, add it
    $sql = "ALTER TABLE `flashcards` ADD COLUMN `image_path` varchar(500) DEFAULT NULL AFTER `definition`";
    
    if (mysqli_query($conn, $sql)) {
        echo "SUCCESS: image_path column added!\n";
    } else {
        echo "ERROR: " . mysqli_error($conn) . "\n";
        echo "SQL: " . $sql . "\n";
    }
} else {
    echo "Column 'image_path' already exists.\n";
}

// Show current structure
echo "\nCurrent flashcards table structure:\n";
$desc = "DESCRIBE `flashcards`";
$result = mysqli_query($conn, $desc);
while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " (" . $row['Type'] . ")\n";
}

mysqli_close($conn);
?>

