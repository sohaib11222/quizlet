<?php
/**
 * Quick check script to see which ads should be showing
 */
require_once '../../../backend/database/conn.php';
require_once '../../../backend/sessions/session.php';

if (!isLoggedIn()) {
    die('Not logged in');
}

echo "<h2>Advertisement Check</h2>";

// Get all placements
echo "<h3>Placements:</h3>";
$placements_sql = "SELECT * FROM ad_placements ORDER BY id";
$placements_result = mysqli_query($conn, $placements_sql);
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Code</th><th>Name</th></tr>";
while ($row = mysqli_fetch_assoc($placements_result)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['code'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Get all ads
echo "<h3>Advertisements:</h3>";
$ads_sql = "SELECT a.*, ap.code as placement_code 
            FROM advertisements a 
            LEFT JOIN ad_placements ap ON a.placement_id = ap.id 
            ORDER BY a.id DESC";
$ads_result = mysqli_query($conn, $ads_sql);
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Placement ID</th><th>Placement Code</th><th>Title</th><th>Active</th><th>Impressions</th><th>File Exists</th></tr>";
while ($row = mysqli_fetch_assoc($ads_result)) {
    $project_root = dirname(dirname(dirname(dirname(__FILE__))));
    $file_path = $project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $row['image_path']);
    $file_exists = file_exists($file_path);
    
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['placement_id'] . "</td>";
    echo "<td>" . ($row['placement_code'] ? $row['placement_code'] : 'N/A') . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . ($row['is_active'] ? 'Yes' : 'No') . "</td>";
    echo "<td>" . $row['impressions'] . "</td>";
    echo "<td style='color: " . ($file_exists ? 'green' : 'red') . "'>" . ($file_exists ? 'Yes' : 'No') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test getAdvertisement function
echo "<h3>Test getAdvertisement() for each placement:</h3>";
require_once 'get_advertisement.php';
$test_codes = ['dashboard_banner_1', 'dashboard_banner_2', 'dashboard_banner_3', 'subject_results_banner'];
foreach ($test_codes as $code) {
    $ad = getAdvertisement($code);
    echo "<p><strong>$code:</strong> ";
    if ($ad) {
        echo "✓ Found! Ad ID: " . $ad['id'] . ", Title: " . htmlspecialchars($ad['title']) . ", Image: " . htmlspecialchars($ad['image_path']);
    } else {
        echo "✗ Not found";
    }
    echo "</p>";
}

mysqli_close($conn);
?>

