<?php
session_start();
require_once '../database/conn.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role     = ($_POST['role'] ?? 'student') == 'admin' ? 'admin' : 'student';

/* Basic validation */
if (!$username || !$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password too short']);
    exit;
}

/* Escape strings to prevent SQL injection */
$username = mysqli_real_escape_string($conn, $username);
$email = mysqli_real_escape_string($conn, $email);
$role = mysqli_real_escape_string($conn, $role);

/* Check email or username */
$check = mysqli_query($conn,
    "SELECT id FROM users WHERE email='$email' OR username='$username'"
);

if (mysqli_num_rows($check) > 0) {
    echo json_encode(['success' => false, 'message' => 'Email or username exists']);
    exit;
}

/* Insert user */
$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = mysqli_query($conn,
    "INSERT INTO users (username,email,password,role)
     VALUES ('$username','$email','$hash','$role')"
);

if ($insert) {
    $_SESSION['user_id'] = mysqli_insert_id($conn);
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['role'] = $role;

    $redirect = ($role == 'admin')
        ? '/quizyall/admin'
        : '/quizyall/dashboard';

    echo json_encode([
        'success' => true,
        'message' => 'Account created',
        'redirect'=> $redirect
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Something went wrong']);
}
?>
