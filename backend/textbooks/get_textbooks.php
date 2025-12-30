<?php
// Disable error display
error_reporting(0);
ini_set('display_errors', 0);

// Start output buffering first
ob_start();

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header
header('Content-Type: application/json');

// Handle database connection manually to avoid die() output
$conn = null;
try {
    $host = 'localhost';
    $username = 'root';
    $password = '';
    $database = 'quizzlet_clone';
    
    $conn = @mysqli_connect($host, $username, $password, $database);
    
    if (!$conn) {
        throw new Exception('Database connection failed: ' . mysqli_connect_error());
    }
} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Include session functions
require_once '../sessions/session.php';

// Clear any output
ob_clean();

if (!isLoggedIn()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Please log in']);
    exit();
}

// Allow admin, superadmin, and students to view textbooks
if (!isAdmin() && !isSuperAdmin() && !isStudent()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Please log in']);
    exit();
}

// Check if tables exist, create if not
$check_table = "SHOW TABLES LIKE 'textbooks'";
$result = mysqli_query($conn, $check_table);
$table_exists = false;
if ($result) {
    $table_exists = mysqli_num_rows($result) > 0;
}

if (!$table_exists) {
    // Check if subjects table exists first
    $subjects_exists = false;
    $check_subjects = "SHOW TABLES LIKE 'subjects'";
    $subjects_result = mysqli_query($conn, $check_subjects);
    if ($subjects_result) {
        $subjects_exists = mysqli_num_rows($subjects_result) > 0;
    }
    
    $sql_file = __DIR__ . '/../database/structure/create_textbooks_table.sql';
    if (file_exists($sql_file)) {
        $sql = file_get_contents($sql_file);
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (empty($statement) || strpos($statement, '--') === 0) {
                continue;
            }
            
            // If subjects table doesn't exist, remove foreign key constraint temporarily
            if (!$subjects_exists && strpos($statement, 'FOREIGN KEY') !== false && strpos($statement, 'subjects') !== false) {
                // Skip foreign key constraint if subjects table doesn't exist
                continue;
            }
            
            $create_result = mysqli_query($conn, $statement);
            if (!$create_result) {
                $error_code = mysqli_errno($conn);
                // 1050 = table already exists, 1215 = cannot add foreign key constraint
                if ($error_code != 1050 && $error_code != 1215) {
                    error_log('Error creating table: ' . mysqli_error($conn) . ' (Code: ' . $error_code . ')');
                }
            }
        }
    }
}

// Get filter parameters
$subject_id = isset($_GET['subject_id']) && $_GET['subject_id'] !== '' ? intval($_GET['subject_id']) : null;
$isbn = isset($_GET['isbn']) && $_GET['isbn'] !== '' ? mysqli_real_escape_string($conn, $_GET['isbn']) : null;
// Only filter by is_active if explicitly provided
$is_active = isset($_GET['is_active']) && $_GET['is_active'] !== '' ? intval($_GET['is_active']) : null;

// Check if textbook_exercises table exists
$exercises_table_exists = false;
$check_exercises_table = "SHOW TABLES LIKE 'textbook_exercises'";
$exercises_result = mysqli_query($conn, $check_exercises_table);
if ($exercises_result) {
    $exercises_table_exists = mysqli_num_rows($exercises_result) > 0;
}

// Also check if textbooks table exists
$textbooks_table_exists = false;
$check_textbooks_table = "SHOW TABLES LIKE 'textbooks'";
$textbooks_result = mysqli_query($conn, $check_textbooks_table);
if ($textbooks_result) {
    $textbooks_table_exists = mysqli_num_rows($textbooks_result) > 0;
}

// Build query - only use subquery if both tables exist
if ($exercises_table_exists && $textbooks_table_exists) {
    // Verify the column exists in textbook_exercises
    $check_column = "SHOW COLUMNS FROM textbook_exercises LIKE 'textbook_id'";
    $column_result = mysqli_query($conn, $check_column);
    $has_textbook_id_column = $column_result && mysqli_num_rows($column_result) > 0;
    
    if ($has_textbook_id_column) {
        $sql = "SELECT t.*, s.name as subject_name, s.slug as subject_slug,
                (SELECT COUNT(*) FROM textbook_exercises te WHERE te.textbook_id = t.id) as solutions_count
                FROM textbooks t 
                LEFT JOIN subjects s ON t.subject_id = s.id 
                WHERE 1=1";
    } else {
        // Column doesn't exist, use 0
        $sql = "SELECT t.*, s.name as subject_name, s.slug as subject_slug,
                0 as solutions_count
                FROM textbooks t 
                LEFT JOIN subjects s ON t.subject_id = s.id 
                WHERE 1=1";
    }
} else {
    // Tables don't exist, use 0
    $sql = "SELECT t.*, s.name as subject_name, s.slug as subject_slug,
            0 as solutions_count
            FROM textbooks t 
            LEFT JOIN subjects s ON t.subject_id = s.id 
            WHERE 1=1";
}

if ($subject_id) {
    $sql .= " AND t.subject_id = $subject_id";
}

if ($isbn) {
    $sql .= " AND t.isbn = '$isbn'";
}

if ($is_active !== null) {
    $sql .= " AND t.is_active = $is_active";
}

$sql .= " ORDER BY t.title ASC";

try {
    $result = mysqli_query($conn, $sql);

    if ($result) {
        $textbooks = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $textbooks[] = [
                'id' => $row['id'],
                'subject_id' => $row['subject_id'],
                'subject_name' => $row['subject_name'] ?? null,
                'subject_slug' => $row['subject_slug'] ?? null,
                'title' => $row['title'],
                'edition' => $row['edition'],
                'isbn' => $row['isbn'],
                'authors' => $row['authors'],
                'cover_image' => $row['cover_image'],
                'description' => $row['description'],
                'solutions_count' => isset($row['solutions_count']) ? intval($row['solutions_count']) : 0,
                'is_active' => $row['is_active'],
                'created_at' => $row['created_at'],
                'updated_at' => $row['updated_at']
            ];
        }
        
        ob_clean();
        echo json_encode([
            'success' => true,
            'textbooks' => $textbooks,
            'count' => count($textbooks)
        ]);
    } else {
        $error_message = mysqli_error($conn);
        $error_code = mysqli_errno($conn);
        
        // If error is about missing column/table, try simpler query
        if (strpos($error_message, 'Unknown column') !== false || strpos($error_message, "doesn't exist") !== false) {
            // Fallback to simple query without subquery
            $fallback_sql = "SELECT t.*, s.name as subject_name, s.slug as subject_slug,
                            0 as solutions_count
                            FROM textbooks t 
                            LEFT JOIN subjects s ON t.subject_id = s.id 
                            WHERE 1=1";
            
            if ($subject_id) {
                $fallback_sql .= " AND t.subject_id = $subject_id";
            }
            if ($isbn) {
                $fallback_sql .= " AND t.isbn = '$isbn'";
            }
            if ($is_active !== null) {
                $fallback_sql .= " AND t.is_active = $is_active";
            }
            $fallback_sql .= " ORDER BY t.title ASC";
            
            $fallback_result = mysqli_query($conn, $fallback_sql);
            if ($fallback_result) {
                $textbooks = [];
                while ($row = mysqli_fetch_assoc($fallback_result)) {
                    $textbooks[] = [
                        'id' => $row['id'],
                        'subject_id' => $row['subject_id'],
                        'subject_name' => $row['subject_name'],
                        'subject_slug' => $row['subject_slug'],
                        'title' => $row['title'],
                        'edition' => $row['edition'],
                        'isbn' => $row['isbn'],
                        'authors' => $row['authors'],
                        'cover_image' => $row['cover_image'],
                        'description' => $row['description'],
                        'solutions_count' => 0,
                        'is_active' => $row['is_active'],
                        'created_at' => $row['created_at'],
                        'updated_at' => $row['updated_at']
                    ];
                }
                
                ob_clean();
                echo json_encode([
                    'success' => true,
                    'textbooks' => $textbooks
                ]);
            } else {
                ob_clean();
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to fetch textbooks: ' . mysqli_error($conn),
                    'error_code' => mysqli_errno($conn)
                ]);
            }
        } else {
            ob_clean();
            echo json_encode([
                'success' => false,
                'message' => 'Failed to fetch textbooks: ' . $error_message,
                'error_code' => $error_code
            ]);
        }
    }
} catch (Exception $e) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
} catch (Error $e) {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Fatal error: ' . $e->getMessage()
    ]);
}

if ($conn) {
    mysqli_close($conn);
}
ob_end_flush();
?>

