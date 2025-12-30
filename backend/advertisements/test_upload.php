<?php
/**
 * Test script to diagnose upload issues
 * Access this file directly in browser to test upload functionality
 */

session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

if (!isLoggedIn() || !isAdmin()) {
    die('Unauthorized - Admin access required');
}

echo "<h2>Advertisement Upload Test</h2>";

// Get absolute path to project root
$project_root = dirname(dirname(dirname(__FILE__)));
$upload_dir_absolute = $project_root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'advertisements' . DIRECTORY_SEPARATOR;

echo "<h3>Path Information:</h3>";
echo "<p><strong>Project Root:</strong> " . htmlspecialchars($project_root) . "</p>";
echo "<p><strong>Upload Directory:</strong> " . htmlspecialchars($upload_dir_absolute) . "</p>";
echo "<p><strong>Directory Exists:</strong> " . (file_exists($upload_dir_absolute) ? 'Yes' : 'No') . "</p>";
echo "<p><strong>Directory Writable:</strong> " . (is_writable($upload_dir_absolute) ? 'Yes' : 'No') . "</p>";

if (!file_exists($upload_dir_absolute)) {
    echo "<p style='color: orange;'>Creating directory...</p>";
    if (@mkdir($upload_dir_absolute, 0777, true)) {
        echo "<p style='color: green;'>Directory created successfully!</p>";
    } else {
        echo "<p style='color: red;'>Failed to create directory!</p>";
    }
}

// List existing files
echo "<h3>Existing Files in Upload Directory:</h3>";
if (file_exists($upload_dir_absolute)) {
    $files = scandir($upload_dir_absolute);
    $files = array_filter($files, function($file) {
        return $file !== '.' && $file !== '..';
    });
    
    if (count($files) > 0) {
        echo "<ul>";
        foreach ($files as $file) {
            $file_path = $upload_dir_absolute . $file;
            $file_size = filesize($file_path);
            echo "<li>" . htmlspecialchars($file) . " (" . number_format($file_size) . " bytes)</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: orange;'>No files found in upload directory.</p>";
    }
} else {
    echo "<p style='color: red;'>Upload directory does not exist!</p>";
}

// Test file write
echo "<h3>Write Test:</h3>";
$test_file = $upload_dir_absolute . 'test_' . time() . '.txt';
if (@file_put_contents($test_file, 'Test content')) {
    echo "<p style='color: green;'>✓ Write test successful! File created: " . htmlspecialchars($test_file) . "</p>";
    @unlink($test_file);
} else {
    echo "<p style='color: red;'>✗ Write test failed! Cannot write to directory.</p>";
}

// Check PHP upload settings
echo "<h3>PHP Upload Settings:</h3>";
echo "<p><strong>upload_max_filesize:</strong> " . ini_get('upload_max_filesize') . "</p>";
echo "<p><strong>post_max_size:</strong> " . ini_get('post_max_size') . "</p>";
echo "<p><strong>file_uploads:</strong> " . (ini_get('file_uploads') ? 'Enabled' : 'Disabled') . "</p>";
echo "<p><strong>upload_tmp_dir:</strong> " . (ini_get('upload_tmp_dir') ?: 'Default system temp') . "</p>";

echo "<hr>";
echo "<p><strong>Conclusion:</strong> If the directory is writable and the write test passes, the upload should work. If not, check file permissions.</p>";
?>

