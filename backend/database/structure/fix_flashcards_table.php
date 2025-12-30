<?php
// Fix script to add missing columns to flashcards table
require_once '../conn.php';

header('Content-Type: text/html; charset=utf-8');
echo "<h2>Fixing Flashcards Table</h2>";

// Check if table exists
$check_table = "SHOW TABLES LIKE 'flashcards'";
$result = mysqli_query($conn, $check_table);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<p style='color: red;'>❌ Table 'flashcards' does not exist. Please run setup_flashcards.php first.</p>";
    mysqli_close($conn);
    exit();
}

echo "<p style='color: green;'>✓ Table 'flashcards' exists</p>";

// Check current columns
$desc_sql = "DESCRIBE `flashcards`";
$desc_result = mysqli_query($conn, $desc_sql);
$existing_columns = [];
while ($row = mysqli_fetch_assoc($desc_result)) {
    $existing_columns[] = $row['Field'];
}

echo "<p>Current columns: " . implode(', ', $existing_columns) . "</p>";

// Add image_path column if it doesn't exist
if (!in_array('image_path', $existing_columns)) {
    // Check if definition column exists to place image_path after it
    if (in_array('definition', $existing_columns)) {
        $alter_sql = "ALTER TABLE `flashcards` ADD COLUMN `image_path` varchar(500) DEFAULT NULL AFTER `definition`";
    } else {
        // If definition doesn't exist, add at the end
        $alter_sql = "ALTER TABLE `flashcards` ADD COLUMN `image_path` varchar(500) DEFAULT NULL";
    }
    
    if (mysqli_query($conn, $alter_sql)) {
        echo "<p style='color: green;'>✓ Added 'image_path' column successfully</p>";
    } else {
        echo "<p style='color: red;'>❌ Error adding column: " . mysqli_error($conn) . "</p>";
        echo "<p>SQL: " . htmlspecialchars($alter_sql) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Column 'image_path' already exists</p>";
}

// Verify final structure
$desc_result = mysqli_query($conn, $desc_sql);
echo "<h3>Final Table Structure:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
while ($row = mysqli_fetch_assoc($desc_result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<p style='color: green;'><strong>✅ Table fix completed!</strong></p>";
echo "<p><a href='../../view/admin/pages/flashcards.php'>Go back to Flashcards page</a></p>";

mysqli_close($conn);
?>

