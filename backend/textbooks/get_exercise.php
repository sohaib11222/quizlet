<?php
// Disable error display
error_reporting(0);
ini_set('display_errors', 0);

ob_start();
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Clear any output
ob_clean();
header('Content-Type: application/json');

if (!isLoggedIn()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Please log in']);
    exit();
}

// Allow admin, superadmin, and students to view exercises
if (!isAdmin() && !isSuperAdmin() && !isStudent()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Please log in']);
    exit();
}

$exercise_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$textbook_id = isset($_GET['textbook_id']) ? intval($_GET['textbook_id']) : null;
$chapter_id = isset($_GET['chapter_id']) ? intval($_GET['chapter_id']) : null;
$page = isset($_GET['page']) ? intval($_GET['page']) : null;
$exercise_name = isset($_GET['exercise']) ? mysqli_real_escape_string($conn, $_GET['exercise']) : null;

if (!$exercise_id && (!$textbook_id || !$chapter_id || !$page || !$exercise_name)) {
    echo json_encode(['success' => false, 'message' => 'Exercise parameters required']);
    exit();
}

// Build query to find exercise
if ($exercise_id) {
    $sql = "SELECT * FROM textbook_exercises WHERE id = $exercise_id";
} else {
    $sql = "SELECT * FROM textbook_exercises 
            WHERE textbook_id = $textbook_id 
            AND chapter_id = $chapter_id 
            AND page_number = $page 
            AND exercise_name = '$exercise_name' 
            LIMIT 1";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $exercise = mysqli_fetch_assoc($result);
    
    // Get solution steps
    $steps_sql = "SELECT * FROM textbook_solution_steps 
                  WHERE exercise_id = " . intval($exercise['id']) . "
                  ORDER BY display_order ASC, step_number ASC";
    $steps_result = mysqli_query($conn, $steps_sql);
    
    $steps = [];
    while ($step = mysqli_fetch_assoc($steps_result)) {
        $steps[] = $step;
    }
    
    $exercise['steps'] = $steps;
    
    // Get textbook info
    $textbook_sql = "SELECT t.*, s.name as subject_name, s.slug as subject_slug
                     FROM textbooks t
                     LEFT JOIN subjects s ON t.subject_id = s.id
                     WHERE t.id = " . intval($exercise['textbook_id']);
    $textbook_result = mysqli_query($conn, $textbook_sql);
    $textbook = mysqli_fetch_assoc($textbook_result);
    
    // Get chapter info
    $chapter_sql = "SELECT * FROM textbook_chapters WHERE id = " . intval($exercise['chapter_id']);
    $chapter_result = mysqli_query($conn, $chapter_sql);
    $chapter = mysqli_fetch_assoc($chapter_result);
    
    // Get next exercise
    $next_sql = "SELECT * FROM textbook_exercises 
                 WHERE textbook_id = " . intval($exercise['textbook_id']) . "
                 AND id > " . intval($exercise['id']) . "
                 ORDER BY id ASC LIMIT 1";
    $next_result = mysqli_query($conn, $next_sql);
    $next_exercise = $next_result && mysqli_num_rows($next_result) > 0 ? mysqli_fetch_assoc($next_result) : null;
    
    ob_clean();
    echo json_encode([
        'success' => true,
        'exercise' => $exercise,
        'textbook' => $textbook,
        'chapter' => $chapter,
        'next_exercise' => $next_exercise
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Exercise not found'
    ]);
}

mysqli_close($conn);
ob_end_flush();
?>

