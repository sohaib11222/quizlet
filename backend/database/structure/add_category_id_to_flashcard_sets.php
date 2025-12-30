<?php
/**
 * Add category_id column to flashcard_sets table
 * Run this file once to add the category_id column for category assignment functionality
 */

require_once '../conn.php';

echo "<h2>Adding category_id column to flashcard_sets table...</h2>";

// Check if category_id column already exists
$check_column = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'category_id'";
$result = mysqli_query($conn, $check_column);

if (mysqli_num_rows($result) > 0) {
    echo "<p style='color: orange;'>category_id column already exists. No changes needed.</p>";
} else {
    // Add category_id column
    $sql = "ALTER TABLE `flashcard_sets` 
            ADD COLUMN `category_id` int(11) DEFAULT NULL AFTER `editable_by`";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✓ category_id column added successfully!</p>";
        
        // Add index on category_id
        $index_sql = "ALTER TABLE `flashcard_sets` ADD INDEX `idx_category_id` (`category_id`)";
        if (mysqli_query($conn, $index_sql)) {
            echo "<p style='color: green;'>✓ Index on category_id column added successfully!</p>";
        } else {
            echo "<p style='color: orange;'>Index may already exist: " . mysqli_error($conn) . "</p>";
        }
        
        // Check if categories table exists and add foreign key
        $check_categories = "SHOW TABLES LIKE 'categories'";
        $categories_result = mysqli_query($conn, $check_categories);
        if ($categories_result && mysqli_num_rows($categories_result) > 0) {
            // Try to add foreign key (may fail if constraint already exists)
            $fk_sql = "ALTER TABLE `flashcard_sets` 
                       ADD CONSTRAINT `fk_flashcard_sets_category` 
                       FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL";
            if (mysqli_query($conn, $fk_sql)) {
                echo "<p style='color: green;'>✓ Foreign key constraint added successfully!</p>";
            } else {
                echo "<p style='color: orange;'>Foreign key may already exist: " . mysqli_error($conn) . "</p>";
            }
        }
        
    } else {
        echo "<p style='color: red;'>Error adding category_id column: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);
echo "<p><a href='../../view/admin/pages/flashcards.php'>Go to Create Flashcards</a></p>";
?>

