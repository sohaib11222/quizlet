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

// Allow admin, superadmin, and students to view textbooks
if (!isAdmin() && !isSuperAdmin() && !isStudent()) {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Please log in']);
    exit();
}

$textbook_id = isset($_GET['id']) ? intval($_GET['id']) : null;
$isbn = isset($_GET['isbn']) ? mysqli_real_escape_string($conn, $_GET['isbn']) : null;

if (!$textbook_id && !$isbn) {
    echo json_encode(['success' => false, 'message' => 'Textbook ID or ISBN required']);
    exit();
}

// Get textbook details
$sql = "SELECT t.*, s.name as subject_name, s.slug as subject_slug
        FROM textbooks t 
        LEFT JOIN subjects s ON t.subject_id = s.id 
        WHERE ";

if ($textbook_id) {
    $sql .= "t.id = $textbook_id";
} else {
    $sql .= "t.isbn = '$isbn'";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $textbook = mysqli_fetch_assoc($result);
    
    // Get chapters
    $chapters_sql = "SELECT * FROM textbook_chapters 
                     WHERE textbook_id = " . intval($textbook['id']) . "
                     ORDER BY display_order ASC, chapter_number ASC";
    $chapters_result = mysqli_query($conn, $chapters_sql);
    
    $chapters = [];
    while ($chapter = mysqli_fetch_assoc($chapters_result)) {
        // Get exercises for each chapter
        $exercises_sql = "SELECT * FROM textbook_exercises 
                         WHERE chapter_id = " . intval($chapter['id']) . "
                         ORDER BY page_number ASC, exercise_number ASC";
        $exercises_result = mysqli_query($conn, $exercises_sql);
        
        $exercises = [];
        while ($exercise = mysqli_fetch_assoc($exercises_result)) {
            $exercises[] = $exercise;
        }
        
        $chapter['exercises'] = $exercises;
        $chapters[] = $chapter;
    }
    
    $textbook['chapters'] = $chapters;
    
    ob_clean();
    echo json_encode([
        'success' => true,
        'textbook' => $textbook
    ]);
} else {
    ob_clean();
    echo json_encode([
        'success' => false,
        'message' => 'Textbook not found'
    ]);
}

mysqli_close($conn);
ob_end_flush();
?>

