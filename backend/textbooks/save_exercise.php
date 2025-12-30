<?php
// Enable error logging but don't display
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start output buffering first
ob_start();

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set JSON header
header('Content-Type: application/json');

// Include session functions
try {
    require_once '../sessions/session.php';
} catch (Exception $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Failed to load session functions: ' . $e->getMessage()]);
    exit();
} catch (Error $e) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Failed to load session functions: ' . $e->getMessage()]);
    exit();
}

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
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}

// Clear any output
ob_clean();

if (!isLoggedIn()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Allow both admin and superadmin to save exercises
if (!isAdmin() && !isSuperAdmin()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit();
}

try {
    $id = isset($_POST['id']) ? intval($_POST['id']) : null;
    $textbook_id = isset($_POST['textbook_id']) ? intval($_POST['textbook_id']) : null;
    $chapter_id = isset($_POST['chapter_id']) ? intval($_POST['chapter_id']) : null;
    $page_number = isset($_POST['page_number']) ? intval($_POST['page_number']) : null;
    $exercise_name = isset($_POST['exercise_name']) ? mysqli_real_escape_string($conn, trim($_POST['exercise_name'])) : null;
    $exercise_number = isset($_POST['exercise_number']) ? intval($_POST['exercise_number']) : null;
    $question = isset($_POST['question']) ? mysqli_real_escape_string($conn, trim($_POST['question'])) : null;
    $rating = isset($_POST['rating']) ? floatval($_POST['rating']) : 0.0;
    $ratings_count = isset($_POST['ratings_count']) ? intval($_POST['ratings_count']) : 0;
    $answered_date = isset($_POST['answered_date']) ? mysqli_real_escape_string($conn, trim($_POST['answered_date'])) : null;
    $is_verified = isset($_POST['is_verified']) ? intval($_POST['is_verified']) : 0;

    // Parse steps from JSON string if needed
    $steps = [];
    if (isset($_POST['steps'])) {
        if (is_string($_POST['steps'])) {
            $decoded = json_decode($_POST['steps'], true);
            $steps = is_array($decoded) ? $decoded : [];
        } elseif (is_array($_POST['steps'])) {
            $steps = $_POST['steps'];
        }
    }

    if (!$textbook_id || !$chapter_id || !$page_number || !$exercise_name) {
        ob_clean();
        echo json_encode([
            'success' => false, 
            'message' => 'Textbook ID, chapter ID, page number, and exercise name are required',
            'received' => [
                'textbook_id' => $textbook_id,
                'chapter_id' => $chapter_id,
                'page_number' => $page_number,
                'exercise_name' => $exercise_name
            ]
        ]);
        exit();
    }

    // Check if tables exist
    $check_exercises = "SHOW TABLES LIKE 'textbook_exercises'";
    $result = mysqli_query($conn, $check_exercises);
    if (!$result || mysqli_num_rows($result) == 0) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Database tables not found. Please run the database setup script.']);
        exit();
    }

    $check_steps = "SHOW TABLES LIKE 'textbook_solution_steps'";
    $result = mysqli_query($conn, $check_steps);
    if (!$result || mysqli_num_rows($result) == 0) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Database tables not found. Please run the database setup script.']);
        exit();
    }

    // Start transaction
    if (!mysqli_begin_transaction($conn)) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Failed to start transaction: ' . mysqli_error($conn)]);
        exit();
    }

    if ($id) {
        // Update existing exercise
        $sql = "UPDATE textbook_exercises SET 
                textbook_id = $textbook_id,
                chapter_id = $chapter_id,
                page_number = $page_number,
                exercise_name = '$exercise_name',
                exercise_number = " . ($exercise_number ? $exercise_number : "NULL") . ",
                question = " . ($question ? "'$question'" : "NULL") . ",
                rating = $rating,
                ratings_count = $ratings_count,
                answered_date = " . ($answered_date ? "'$answered_date'" : "NULL") . ",
                is_verified = $is_verified
                WHERE id = $id";
        $exercise_id = $id;
    } else {
        // Create new exercise
        $sql = "INSERT INTO textbook_exercises (textbook_id, chapter_id, page_number, exercise_name, exercise_number, question, rating, ratings_count, answered_date, is_verified)
                VALUES ($textbook_id, $chapter_id, $page_number, '$exercise_name', 
                " . ($exercise_number ? $exercise_number : "NULL") . ", 
                " . ($question ? "'$question'" : "NULL") . ", 
                $rating, $ratings_count, 
                " . ($answered_date ? "'$answered_date'" : "NULL") . ", 
                $is_verified)";
    }

    if (!mysqli_query($conn, $sql)) {
        $error = mysqli_error($conn);
        $error_code = mysqli_errno($conn);
        mysqli_rollback($conn);
        ob_clean();
        echo json_encode([
            'success' => false,
            'message' => 'Failed to save exercise: ' . $error,
            'error_code' => $error_code
        ]);
        exit();
    }

    if (!$id) {
        $exercise_id = mysqli_insert_id($conn);
    }

    // Delete existing steps if updating
    if ($id) {
        $delete_steps_sql = "DELETE FROM textbook_solution_steps WHERE exercise_id = $exercise_id";
        if (!mysqli_query($conn, $delete_steps_sql)) {
            $error = mysqli_error($conn);
            mysqli_rollback($conn);
            ob_clean();
            echo json_encode([
                'success' => false,
                'message' => 'Failed to delete existing steps: ' . $error
            ]);
            exit();
        }
    }

    // Insert solution steps
    if (is_array($steps) && count($steps) > 0) {
        foreach ($steps as $index => $step) {
            $step_number = isset($step['step_number']) ? intval($step['step_number']) : ($index + 1);
            $content = isset($step['content']) ? mysqli_real_escape_string($conn, trim($step['content'])) : '';
            $display_order = isset($step['display_order']) ? intval($step['display_order']) : $index;
            
            if ($content) {
                $step_sql = "INSERT INTO textbook_solution_steps (exercise_id, step_number, content, display_order)
                            VALUES ($exercise_id, $step_number, '$content', $display_order)";
                if (!mysqli_query($conn, $step_sql)) {
                    $error = mysqli_error($conn);
                    mysqli_rollback($conn);
                    ob_clean();
                    echo json_encode([
                        'success' => false,
                        'message' => 'Failed to save solution step: ' . $error
                    ]);
                    exit();
                }
            }
        }
    }

    if (!mysqli_commit($conn)) {
        $error = mysqli_error($conn);
        mysqli_rollback($conn);
        ob_clean();
        echo json_encode([
            'success' => false,
            'message' => 'Failed to commit transaction: ' . $error
        ]);
        exit();
    }

    ob_clean();
    echo json_encode([
        'success' => true,
        'message' => $id ? 'Exercise updated successfully' : 'Exercise created successfully',
        'exercise_id' => $exercise_id
    ]);

} catch (Exception $e) {
    if (isset($conn) && $conn) {
        mysqli_rollback($conn);
    }
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Unexpected error: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
} catch (Error $e) {
    if (isset($conn) && $conn) {
        mysqli_rollback($conn);
    }
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Fatal error: ' . $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

if (isset($conn) && $conn) {
    mysqli_close($conn);
}
ob_end_flush();
?>
