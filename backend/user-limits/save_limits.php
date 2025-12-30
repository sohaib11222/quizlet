<?php
// Turn off all error reporting and output buffering
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start output buffering to catch any unwanted output
ob_start();

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header BEFORE any includes
header('Content-Type: application/json');

// Include required files - but handle errors gracefully
try {
    // Include database connection - but suppress die() output
    $db_connected = false;
    $conn = null;
    
    // Try to connect manually to avoid die() in conn.php
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'quizzlet_clone';
    
    $conn = @mysqli_connect($host, $username, $password, $database);
    
    if (!$conn) {
        throw new Exception('Database connection failed: ' . mysqli_connect_error());
    }
    
    // Include session functions
    require_once '../sessions/session.php';
    
} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit();
}

// Clear any output that might have been generated
ob_clean();

// Check if user is logged in and is admin
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get POST data
$raw_input = file_get_contents('php://input');
$data = json_decode($raw_input, true);

if (!$data || json_last_error() !== JSON_ERROR_NONE) {
    $data = $_POST;
}

// Validate and get limits
$student_sets = isset($data['student_sets']) ? intval($data['student_sets']) : 30;
$student_folders = isset($data['student_folders']) ? intval($data['student_folders']) : 10;
$admin_sets = isset($data['admin_sets']) ? intval($data['admin_sets']) : 100;
$admin_folders = isset($data['admin_folders']) ? intval($data['admin_folders']) : 50;

// Validate ranges
$student_sets = max(1, min(1000, $student_sets));
$student_folders = max(1, min(500, $student_folders));
$admin_sets = max(1, min(2000, $admin_sets));
$admin_folders = max(1, min(500, $admin_folders));

try {
    // Check if user_limits table exists
    $check_table = "SHOW TABLES LIKE 'user_limits'";
    $table_result = mysqli_query($conn, $check_table);
    
    if (!$table_result || mysqli_num_rows($table_result) == 0) {
        // Create table if it doesn't exist
        $create_table = "CREATE TABLE IF NOT EXISTS `user_limits` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `role` enum('student','admin') NOT NULL DEFAULT 'student',
            `max_sets` int(11) NOT NULL DEFAULT 30,
            `max_folders` int(11) NOT NULL DEFAULT 10,
            `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `role` (`role`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        if (!mysqli_query($conn, $create_table)) {
            throw new Exception('Failed to create table: ' . mysqli_error($conn));
        }
    } else {
        // Check if max_quizzes column exists and remove it if it does
        $check_quizzes_col = "SHOW COLUMNS FROM `user_limits` LIKE 'max_quizzes'";
        $quizzes_col_result = mysqli_query($conn, $check_quizzes_col);
        if ($quizzes_col_result && mysqli_num_rows($quizzes_col_result) > 0) {
            // Column exists, remove it
            $drop_col = "ALTER TABLE `user_limits` DROP COLUMN `max_quizzes`";
            @mysqli_query($conn, $drop_col); // Suppress errors if column doesn't exist
        }
    }
    
    // Update or insert limits
    $roles = [
        'student' => [
            'max_sets' => $student_sets,
            'max_folders' => $student_folders
        ],
        'admin' => [
            'max_sets' => $admin_sets,
            'max_folders' => $admin_folders
        ]
    ];
    
    foreach ($roles as $role => $limits) {
        $max_sets = intval($limits['max_sets']);
        $max_folders = intval($limits['max_folders']);
        $role_escaped = mysqli_real_escape_string($conn, $role);
        
        $sql = "INSERT INTO user_limits (role, max_sets, max_folders)
                VALUES ('$role_escaped', $max_sets, $max_folders)
                ON DUPLICATE KEY UPDATE 
                    max_sets = $max_sets,
                    max_folders = $max_folders,
                    updated_at = CURRENT_TIMESTAMP";
        
        if (!mysqli_query($conn, $sql)) {
            throw new Exception('Failed to save limits for ' . $role . ': ' . mysqli_error($conn));
        }
    }
    
    // Success response - make sure buffer is clean first
    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => 'User limits saved successfully'
    ]);
    
} catch (Exception $e) {
    ob_clean(); // Clear any output
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

// Flush the output buffer (sends our JSON)
ob_end_flush();

// Close connection if it exists
if (isset($conn) && $conn) {
    mysqli_close($conn);
}
?>
