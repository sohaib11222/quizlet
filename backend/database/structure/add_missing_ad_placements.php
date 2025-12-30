<?php
/**
 * Add missing ad placements for flashcard-view.php and learn.php
 * Run this file once to add the missing placements to the database
 */

require_once __DIR__ . '/../conn.php';

echo "<h2>Adding missing ad placements...</h2>";

// Check if ad_placements table exists
$check_table = "SHOW TABLES LIKE 'ad_placements'";
$table_result = mysqli_query($conn, $check_table);

if (!$table_result || mysqli_num_rows($table_result) == 0) {
    echo "<p style='color: red;'>Error: ad_placements table does not exist. Please run create_advertisements_table.php first.</p>";
    mysqli_close($conn);
    exit();
}

// Add missing placements
$placements = [
    [
        'name' => 'Flashcard View Banner 1',
        'code' => 'flashcard_view_banner',
        'description' => 'Horizontal banner ad on flashcard view page (top)',
        'width' => 728,
        'height' => 90,
        'location' => 'flashcard-view.php'
    ],
    [
        'name' => 'Flashcard View Banner 2',
        'code' => 'flashcard_view_banner_2',
        'description' => 'Horizontal banner ad on flashcard view page (bottom)',
        'width' => 728,
        'height' => 90,
        'location' => 'flashcard-view.php'
    ],
    [
        'name' => 'Flashcards Page Banner 1',
        'code' => 'flashcards_banner_1',
        'description' => 'Horizontal banner ad on flashcards create page (top)',
        'width' => 728,
        'height' => 90,
        'location' => 'flashcards.php'
    ],
    [
        'name' => 'Flashcards Page Banner 2',
        'code' => 'flashcards_banner_2',
        'description' => 'Horizontal banner ad on flashcards create page (bottom)',
        'width' => 728,
        'height' => 90,
        'location' => 'flashcards.php'
    ],
    [
        'name' => 'Learn Page Banner',
        'code' => 'learn_page_banner',
        'description' => 'Horizontal banner ad on learn page (bottom)',
        'width' => 728,
        'height' => 90,
        'location' => 'learn.php'
    ]
];

$added = 0;
$skipped = 0;

foreach ($placements as $placement) {
    // Check if placement already exists
    $check_code = "SELECT id FROM ad_placements WHERE code = '" . mysqli_real_escape_string($conn, $placement['code']) . "'";
    $check_result = mysqli_query($conn, $check_code);
    
    if ($check_result && mysqli_num_rows($check_result) > 0) {
        echo "<p style='color: orange;'>⚠ Placement '{$placement['name']}' (code: {$placement['code']}) already exists. Skipping.</p>";
        $skipped++;
        continue;
    }
    
    // Insert placement
    $name = mysqli_real_escape_string($conn, $placement['name']);
    $code = mysqli_real_escape_string($conn, $placement['code']);
    $description = mysqli_real_escape_string($conn, $placement['description']);
    $width = intval($placement['width']);
    $height = intval($placement['height']);
    $location = mysqli_real_escape_string($conn, $placement['location']);
    
    $sql = "INSERT INTO ad_placements (name, code, description, width, height, location) 
            VALUES ('$name', '$code', '$description', $width, $height, '$location')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<p style='color: green;'>✓ Added placement: {$placement['name']} (code: {$placement['code']})</p>";
        $added++;
    } else {
        echo "<p style='color: red;'>✗ Error adding placement '{$placement['name']}': " . mysqli_error($conn) . "</p>";
    }
}

echo "<hr>";
echo "<p><strong>Summary:</strong></p>";
echo "<p>Added: $added placement(s)</p>";
echo "<p>Skipped: $skipped placement(s) (already exist)</p>";

if ($added > 0) {
    echo "<p style='color: green;'><strong>✓ Missing placements have been added successfully!</strong></p>";
} else {
    echo "<p style='color: blue;'><strong>ℹ All placements already exist in the database.</strong></p>";
}

mysqli_close($conn);
echo "<p><a href='../../view/superadmin/pages/advertisements/advertisement-management.php'>Go to Advertisement Management</a></p>";
?>

