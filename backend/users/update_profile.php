<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

$user_id = getUserId();
$action = $_POST['action'] ?? '';

// Update Username
if ($action === 'update_username') {
    $new_username = trim($_POST['username'] ?? '');
    
    if (empty($new_username)) {
        echo json_encode(['success' => false, 'message' => 'Username is required']);
        exit();
    }
    
    // Validate username length
    if (strlen($new_username) < 3 || strlen($new_username) > 50) {
        echo json_encode(['success' => false, 'message' => 'Username must be between 3 and 50 characters']);
        exit();
    }
    
    // Escape username
    $new_username = mysqli_real_escape_string($conn, $new_username);
    
    // Check if username already exists (excluding current user)
    $check = mysqli_query($conn, 
        "SELECT id FROM users WHERE username='$new_username' AND id != $user_id"
    );
    
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists']);
        exit();
    }
    
    // Update username
    $update = mysqli_query($conn, 
        "UPDATE users SET username='$new_username' WHERE id=$user_id"
    );
    
    if ($update) {
        // Update session
        $_SESSION['username'] = $new_username;
        echo json_encode(['success' => true, 'message' => 'Username updated successfully', 'username' => $new_username]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update username']);
    }
    exit();
}

// Update Email
if ($action === 'update_email') {
    $new_email = trim($_POST['email'] ?? '');
    
    if (empty($new_email)) {
        echo json_encode(['success' => false, 'message' => 'Email is required']);
        exit();
    }
    
    // Validate email format
    if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format']);
        exit();
    }
    
    // Escape email
    $new_email = mysqli_real_escape_string($conn, $new_email);
    
    // Check if email already exists (excluding current user)
    $check = mysqli_query($conn, 
        "SELECT id FROM users WHERE email='$new_email' AND id != $user_id"
    );
    
    if (mysqli_num_rows($check) > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already exists']);
        exit();
    }
    
    // Update email
    $update = mysqli_query($conn, 
        "UPDATE users SET email='$new_email' WHERE id=$user_id"
    );
    
    if ($update) {
        // Update session
        $_SESSION['email'] = $new_email;
        echo json_encode(['success' => true, 'message' => 'Email updated successfully', 'email' => $new_email]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update email']);
    }
    exit();
}

// Update Profile Picture
if ($action === 'update_profile_picture') {
    if (!isset($_FILES['profile_picture']) || $_FILES['profile_picture']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error']);
        exit();
    }
    
    $file = $_FILES['profile_picture'];
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $file_type = $file['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPEG, PNG, and GIF are allowed']);
        exit();
    }
    
    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File size too large. Maximum 5MB allowed']);
        exit();
    }
    
    // Create upload directory if it doesn't exist
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/quizyall/assets/uploads/profile_pictures/';
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate unique filename
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'user_' . $user_id . '_' . time() . '.' . $file_extension;
    $file_path = $upload_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        // Get old profile picture path
        $old_picture_query = mysqli_query($conn, "SELECT profile_picture FROM users WHERE id=$user_id");
        $old_picture = mysqli_fetch_assoc($old_picture_query);
        
        // Update database
        $relative_path = 'assets/uploads/profile_pictures/' . $filename;
        $relative_path_escaped = mysqli_real_escape_string($conn, $relative_path);
        $update = mysqli_query($conn, 
            "UPDATE users SET profile_picture='$relative_path_escaped' WHERE id=$user_id"
        );
        
        if ($update) {
            // Delete old profile picture if exists
            if ($old_picture && $old_picture['profile_picture']) {
                $old_file_path = $_SERVER['DOCUMENT_ROOT'] . '/quizyall/' . $old_picture['profile_picture'];
                if (file_exists($old_file_path)) {
                    unlink($old_file_path);
                }
            }
            
            echo json_encode([
                'success' => true, 
                'message' => 'Profile picture updated successfully',
                'profile_picture' => $relative_path
            ]);
        } else {
            // Delete uploaded file if database update failed
            unlink($file_path);
            echo json_encode(['success' => false, 'message' => 'Failed to update database']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload file']);
    }
    exit();
}

// Get user profile data
if ($action === 'get_profile') {
    $user_query = mysqli_query($conn, 
        "SELECT username, email, profile_picture FROM users WHERE id=$user_id"
    );
    
    if ($user_query && mysqli_num_rows($user_query) > 0) {
        $user = mysqli_fetch_assoc($user_query);
        echo json_encode([
            'success' => true,
            'username' => $user['username'],
            'email' => $user['email'],
            'profile_picture' => $user['profile_picture'] ? '/' . $user['profile_picture'] : '/quizyall/assets/website/image/111.f9dd73353feb908.jpg'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found']);
    }
    exit();
}

// Delete Account
if ($action === 'delete_account') {
    // Get user's profile picture path before deletion
    $user_query = mysqli_query($conn, "SELECT profile_picture FROM users WHERE id=$user_id");
    $user_data = mysqli_fetch_assoc($user_query);
    
    // Delete user's profile picture file if it's an uploaded one
    if ($user_data && $user_data['profile_picture']) {
        $profile_pic_path = $_SERVER['DOCUMENT_ROOT'] . '/quizyall/' . $user_data['profile_picture'];
        if (file_exists($profile_pic_path) && strpos($user_data['profile_picture'], 'assets/uploads/profile_pictures/') !== false) {
            unlink($profile_pic_path);
        }
    }
    
    // Delete user from database
    $delete = mysqli_query($conn, "DELETE FROM users WHERE id=$user_id");
    
    if ($delete) {
        // Destroy session
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Account deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete account: ' . mysqli_error($conn)]);
    }
    exit();
}

// Delete User (Admin only - for user management)
if ($action === 'delete_user') {
    // Check if current user is admin
    if (!isAdmin()) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized. Only admins can delete users.']);
        exit();
    }
    
    $target_user_id = intval($_POST['user_id'] ?? 0);
    
    if ($target_user_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
        exit();
    }
    
    // Prevent admin from deleting themselves
    if ($target_user_id == $user_id) {
        echo json_encode(['success' => false, 'message' => 'You cannot delete your own account from here. Use the settings page.']);
        exit();
    }
    
    // Get user's profile picture path before deletion
    $user_query = mysqli_query($conn, "SELECT profile_picture FROM users WHERE id=$target_user_id");
    $user_data = mysqli_fetch_assoc($user_query);
    
    if (!$user_data) {
        echo json_encode(['success' => false, 'message' => 'User not found']);
        exit();
    }
    
    // Delete user's profile picture file if it's an uploaded one
    if ($user_data['profile_picture']) {
        $profile_pic_path = $_SERVER['DOCUMENT_ROOT'] . '/quizyall/' . $user_data['profile_picture'];
        if (file_exists($profile_pic_path) && strpos($user_data['profile_picture'], 'assets/uploads/profile_pictures/') !== false) {
            unlink($profile_pic_path);
        }
    }
    
    // Delete user from database
    $delete = mysqli_query($conn, "DELETE FROM users WHERE id=$target_user_id");
    
    if ($delete) {
        echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to delete user: ' . mysqli_error($conn)]);
    }
    exit();
}

echo json_encode(['success' => false, 'message' => 'Invalid action']);
?>

