<?php
/**
 * Debug script to check advertisement data
 * Access this file directly to see what ads are in the database
 */

require_once '../../../backend/database/conn.php';
require_once '../../../backend/sessions/session.php';

if (!isLoggedIn()) {
    die('Not logged in');
}

echo "<h2>Advertisement Debug Info</h2>";

// Get all placements
echo "<h3>Ad Placements:</h3>";
$placements_sql = "SELECT * FROM ad_placements ORDER BY id";
$placements_result = mysqli_query($conn, $placements_sql);
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Code</th><th>Name</th><th>Location</th></tr>";
while ($row = mysqli_fetch_assoc($placements_result)) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['code'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['location'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Get all ads
echo "<h3>Advertisements:</h3>";
$ads_sql = "SELECT a.*, ap.code as placement_code, ap.name as placement_name 
            FROM advertisements a 
            LEFT JOIN ad_placements ap ON a.placement_id = ap.id 
            ORDER BY a.id";
$ads_result = mysqli_query($conn, $ads_sql);
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Placement ID</th><th>Placement Code</th><th>Title</th><th>Image Path</th><th>Active</th><th>Image Exists</th></tr>";
while ($row = mysqli_fetch_assoc($ads_result)) {
    $image_exists = file_exists('../../../' . $row['image_path']);
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['placement_id'] . "</td>";
    echo "<td>" . ($row['placement_code'] ? $row['placement_code'] : 'N/A') . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['image_path']) . "</td>";
    echo "<td>" . ($row['is_active'] ? 'Yes' : 'No') . "</td>";
    echo "<td style='color: " . ($image_exists ? 'green' : 'red') . "'>" . ($image_exists ? 'Yes' : 'No') . "</td>";
    echo "</tr>";
}
echo "</table>";

// Test getAdvertisement function
echo "<h3>Test getAdvertisement() function:</h3>";
require_once 'get_advertisement.php';
$test_codes = ['dashboard_banner_1', 'dashboard_banner_2', 'dashboard_banner_3', 'subject_results_banner'];
foreach ($test_codes as $code) {
    $ad = getAdvertisement($code);
    echo "<p><strong>$code:</strong> ";
    if ($ad) {
        echo "Found! Image path: " . htmlspecialchars($ad['image_path']);
        $full_path = $_SERVER['DOCUMENT_ROOT'] . '/quizyall/' . ltrim($ad['image_path'], '/');
        $full_path = str_replace('assets/uploads/advertisements/', 'assets/uploads/advertisements/', $full_path);
        if (preg_match('/^assets\//', $ad['image_path'])) {
            $full_path = $_SERVER['DOCUMENT_ROOT'] . '/quizyall/' . $ad['image_path'];
        }
        echo " | File exists: " . (file_exists($full_path) ? 'Yes' : 'No');
        echo " | Full path: " . htmlspecialchars($full_path);
    } else {
        echo "Not found";
    }
    echo "</p>";
}

mysqli_close($conn);
?>

