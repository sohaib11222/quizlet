<?php
session_start();
require_once '../database/conn.php';

// Set response header
header('Content-Type: application/json');

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get form data
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Validate input
if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required']);
    exit();
}

// Check if email or username
$field = filter_var($email, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

// Simple query
$select = "SELECT * FROM `users` WHERE `$field` = '$email'";
$result = mysqli_query($conn, $select);

if (mysqli_num_rows($result) == 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid email/username or password']);
    exit();
}

$user = mysqli_fetch_assoc($result);

// Verify password
if (!password_verify($password, $user['password'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid email/username or password']);
    exit();
}

// Set session variables
$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['email'] = $user['email'];
$_SESSION['role'] = $user['role'];

// Determine redirect URL based on role
$redirectUrl = '';
if ($user['role'] == 'admin') {
    // Admin goes to superadmin admin.php
    $redirectUrl = '/quizyall/admin';
} else {
    // Student goes to admin dashboard.php
    $redirectUrl = '/quizyall/dashboard';
}

echo json_encode([
    'success' => true, 
    'message' => 'Login successful',
    'redirect' => $redirectUrl,
    'role' => $user['role']
]);
?>

