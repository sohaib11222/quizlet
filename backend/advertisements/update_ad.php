<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

// Set response header
header('Content-Type: application/json');

// Check if user is admin
if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get ad ID
$ad_id = isset($_POST['id']) ? intval($_POST['id']) : 0;

if ($ad_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid advertisement ID']);
    exit();
}

// Get form data
$placement_id = isset($_POST['placement_id']) ? intval($_POST['placement_id']) : 0;
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$link_url = isset($_POST['link_url']) ? trim($_POST['link_url']) : '';
$is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : null;
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : null;

// Validate input
if ($placement_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Please select a placement']);
    exit();
}

if (empty($title)) {
    echo json_encode(['success' => false, 'message' => 'Title is required']);
    exit();
}

try {
    // Get existing ad to preserve image if not uploading new one
    $ad_id_escaped = mysqli_real_escape_string($conn, $ad_id);
    $get_ad = "SELECT image_path FROM advertisements WHERE id = '$ad_id_escaped'";
    $ad_result = mysqli_query($conn, $get_ad);
    
    if (!$ad_result || mysqli_num_rows($ad_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Advertisement not found']);
        exit();
    }
    
    $existing_ad = mysqli_fetch_assoc($ad_result);
    $image_path = $existing_ad['image_path'];
    
    // Handle image upload if new image is provided
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../../../assets/uploads/advertisements/';
        
        // Create directory if it doesn't exist
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!in_array($file_extension, $allowed_extensions)) {
            echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.']);
            exit();
        }
        
        // Delete old image if exists
        if ($image_path && file_exists('../../../' . $image_path)) {
            @unlink('../../../' . $image_path);
        }
        
        // Generate unique filename
        $filename = 'ad_' . time() . '_' . uniqid() . '.' . $file_extension;
        
        // Get absolute path to project root (backend/advertisements -> backend -> root)
        $project_root = dirname(dirname(dirname(__FILE__)));
        $upload_dir_absolute = $project_root . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'advertisements' . DIRECTORY_SEPARATOR;
        $upload_path_absolute = $upload_dir_absolute . $filename;
        
        // Ensure directory exists
        if (!file_exists($upload_dir_absolute)) {
            if (!@mkdir($upload_dir_absolute, 0777, true)) {
                echo json_encode(['success' => false, 'message' => 'Failed to create upload directory: ' . $upload_dir_absolute]);
                exit();
            }
        }
        
        // Check if directory is writable
        if (!is_writable($upload_dir_absolute)) {
            echo json_encode(['success' => false, 'message' => 'Upload directory is not writable: ' . $upload_dir_absolute]);
            exit();
        }
        
        // Try to move uploaded file
        if (@move_uploaded_file($_FILES['image']['tmp_name'], $upload_path_absolute)) {
            // Verify file actually exists
            if (file_exists($upload_path_absolute)) {
                $image_path = 'assets/uploads/advertisements/' . $filename;
            } else {
                echo json_encode(['success' => false, 'message' => 'File uploaded but not found at: ' . $upload_path_absolute]);
                exit();
            }
        } else {
            $error_msg = 'Failed to upload image. ';
            $error_msg .= 'Upload path: ' . $upload_path_absolute . ' ';
            $error_msg .= 'PHP Error: ' . ($_FILES['image']['error'] ?? 'Unknown error');
            if (function_exists('error_get_last')) {
                $last_error = error_get_last();
                if ($last_error) {
                    $error_msg .= ' | Last error: ' . $last_error['message'];
                }
            }
            echo json_encode(['success' => false, 'message' => $error_msg]);
            exit();
        }
    }
    
    // Verify placement exists
    $placement_id_escaped = mysqli_real_escape_string($conn, $placement_id);
    $check_placement = "SELECT id FROM ad_placements WHERE id = '$placement_id_escaped'";
    $placement_result = mysqli_query($conn, $check_placement);
    
    if (!$placement_result || mysqli_num_rows($placement_result) == 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid placement selected']);
        exit();
    }
    
    // Escape inputs
    $title_escaped = mysqli_real_escape_string($conn, $title);
    $link_url_escaped = mysqli_real_escape_string($conn, $link_url);
    $image_path_escaped = mysqli_real_escape_string($conn, $image_path);
    $start_date_escaped = $start_date ? "'" . mysqli_real_escape_string($conn, $start_date) . "'" : 'NULL';
    $end_date_escaped = $end_date ? "'" . mysqli_real_escape_string($conn, $end_date) . "'" : 'NULL';
    
    // Update advertisement
    $sql = "UPDATE advertisements 
            SET placement_id = '$placement_id_escaped',
                title = '$title_escaped',
                image_path = '$image_path_escaped',
                link_url = '$link_url_escaped',
                is_active = $is_active,
                start_date = $start_date_escaped,
                end_date = $end_date_escaped
            WHERE id = '$ad_id_escaped'";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode([
            'success' => true,
            'message' => 'Advertisement updated successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to update advertisement: ' . mysqli_error($conn)
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

