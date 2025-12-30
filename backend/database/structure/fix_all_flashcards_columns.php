<?php
// Comprehensive fix script to add all missing columns to flashcards table
require_once '../conn.php';

header('Content-Type: text/html; charset=utf-8');
echo "<h2>Fixing Flashcards Table - Adding Missing Columns</h2>";

// Check if table exists
$check_table = "SHOW TABLES LIKE 'flashcards'";
$result = mysqli_query($conn, $check_table);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "<p style='color: red;'>❌ Table 'flashcards' does not exist. Please run setup_flashcards.php first.</p>";
    mysqli_close($conn);
    exit();
}

echo "<p style='color: green;'>✓ Table 'flashcards' exists</p>";

// Get current columns
$desc_sql = "DESCRIBE `flashcards`";
$desc_result = mysqli_query($conn, $desc_sql);
$existing_columns = [];
while ($row = mysqli_fetch_assoc($desc_result)) {
    $existing_columns[] = $row['Field'];
}

echo "<p><strong>Current columns:</strong> " . implode(', ', $existing_columns) . "</p>";

$fixes_applied = [];

// Add image_path column if missing
if (!in_array('image_path', $existing_columns)) {
    $alter_sql = "ALTER TABLE `flashcards` ADD COLUMN `image_path` varchar(500) DEFAULT NULL";
    // Try to add after definition if it exists
    if (in_array('definition', $existing_columns)) {
        $alter_sql .= " AFTER `definition`";
    }
    
    if (mysqli_query($conn, $alter_sql)) {
        echo "<p style='color: green;'>✓ Added 'image_path' column successfully</p>";
        $fixes_applied[] = 'image_path';
        $existing_columns[] = 'image_path';
    } else {
        echo "<p style='color: red;'>❌ Error adding 'image_path': " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Column 'image_path' already exists</p>";
}

// Add card_order column if missing
if (!in_array('card_order', $existing_columns)) {
    $alter_sql = "ALTER TABLE `flashcards` ADD COLUMN `card_order` int(11) NOT NULL DEFAULT 0";
    // Try to add after image_path or definition
    if (in_array('image_path', $existing_columns)) {
        $alter_sql .= " AFTER `image_path`";
    } elseif (in_array('definition', $existing_columns)) {
        $alter_sql .= " AFTER `definition`";
    }
    
    if (mysqli_query($conn, $alter_sql)) {
        echo "<p style='color: green;'>✓ Added 'card_order' column successfully</p>";
        $fixes_applied[] = 'card_order';
        $existing_columns[] = 'card_order';
    } else {
        echo "<p style='color: red;'>❌ Error adding 'card_order': " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>ℹ Column 'card_order' already exists</p>";
}

// Verify final structure
$desc_result = mysqli_query($conn, $desc_sql);
echo "<h3>Final Table Structure:</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr style='background: #333; color: white;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
$row_num = 0;
while ($row = mysqli_fetch_assoc($desc_result)) {
    $bg = ($row_num % 2 == 0) ? '#2a2a2a' : '#1f1f1f';
    echo "<tr style='background: $bg; color: white;'>";
    echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
    echo "</tr>";
    $row_num++;
}
echo "</table>";

if (count($fixes_applied) > 0) {
    echo "<p style='color: green; font-size: 18px;'><strong>✅ Successfully added " . count($fixes_applied) . " column(s): " . implode(', ', $fixes_applied) . "</strong></p>";
} else {
    echo "<p style='color: blue;'><strong>ℹ All required columns already exist. No changes needed.</strong></p>";
}

echo "<p><a href='../../view/admin/pages/flashcards.php' style='color: #4a9eff;'>← Go back to Flashcards page</a></p>";

mysqli_close($conn);
?>

