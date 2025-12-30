<?php
session_start();
require_once '../database/conn.php';
require_once 'oauth_config.php';

// Get authorization code
$code = $_GET['code'] ?? '';

if (empty($code)) {
    header('Location: /quizyall/login?error=facebook_auth_failed');
    exit();
}

// Exchange code for access token
$token_url = 'https://graph.facebook.com/v18.0/oauth/access_token';
$token_data = [
    'client_id' => FACEBOOK_APP_ID,
    'client_secret' => FACEBOOK_APP_SECRET,
    'redirect_uri' => FACEBOOK_REDIRECT_URI,
    'code' => $code
];

$ch = curl_init($token_url . '?' . http_build_query($token_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$token_response = curl_exec($ch);
curl_close($ch);

$token = json_decode($token_response, true);

if (!isset($token['access_token'])) {
    header('Location: /quizyall/login?error=facebook_token_failed');
    exit();
}

// Get user info from Facebook
$user_info_url = 'https://graph.facebook.com/v18.0/me?fields=id,name,email&access_token=' . $token['access_token'];
$ch = curl_init($user_info_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$user_response = curl_exec($ch);
curl_close($ch);

$user_data = json_decode($user_response, true);

if (!isset($user_data['id'])) {
    header('Location: /quizyall/login?error=facebook_user_failed');
    exit();
}

// Extract user info
$oauth_id = mysqli_real_escape_string($conn, $user_data['id']);
$email = mysqli_real_escape_string($conn, $user_data['email'] ?? '');
$name = mysqli_real_escape_string($conn, $user_data['name'] ?? '');
$username = mysqli_real_escape_string($conn, explode(' ', $name)[0] ?? explode('@', $email)[0] ?? 'user_' . substr($oauth_id, 0, 8));

// Check if user exists with this OAuth ID
$check = mysqli_query($conn, 
    "SELECT * FROM users WHERE oauth_provider='facebook' AND oauth_id='$oauth_id'"
);

if (mysqli_num_rows($check) > 0) {
    // User exists - login
    $user = mysqli_fetch_assoc($check);
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    
    $redirect = ($user['role'] == 'admin')
        ? '/quizyall/admin'
        : '/quizyall/dashboard';
    
    header('Location: ' . $redirect);
    exit();
}

// Check if email already exists (link accounts)
if (!empty($email)) {
    $email_check = mysqli_query($conn, 
        "SELECT * FROM users WHERE email='$email'"
    );
    
    if (mysqli_num_rows($email_check) > 0) {
        // Link OAuth to existing account
        $existing_user = mysqli_fetch_assoc($email_check);
        mysqli_query($conn, 
            "UPDATE users SET oauth_provider='facebook', oauth_id='$oauth_id' WHERE id={$existing_user['id']}"
        );
        
        $_SESSION['user_id'] = $existing_user['id'];
        $_SESSION['username'] = $existing_user['username'];
        $_SESSION['email'] = $existing_user['email'];
        $_SESSION['role'] = $existing_user['role'];
        
        $redirect = ($existing_user['role'] == 'admin')
            ? '/quizyall/admin'
            : '/quizyall/dashboard';
        
        header('Location: ' . $redirect);
        exit();
    }
}

// Create new user (student role by default)
$username = mysqli_real_escape_string($conn, $username);
if (empty($username)) {
    $username = 'user_' . substr($oauth_id, 0, 8);
}

// Make sure username is unique
$username_base = $username;
$counter = 1;
while (true) {
    $check_username = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
    if (mysqli_num_rows($check_username) == 0) {
        break;
    }
    $username = $username_base . $counter;
    $counter++;
}

// If no email from Facebook, generate one
if (empty($email)) {
    $email = $username . '@facebook.oauth';
}

$insert = mysqli_query($conn,
    "INSERT INTO users (username, email, password, oauth_provider, oauth_id, role)
     VALUES ('$username', '$email', NULL, 'facebook', '$oauth_id', 'student')"
);

if ($insert) {
    $user_id = mysqli_insert_id($conn);
    
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
    $_SESSION['role'] = 'student';
    
    header('Location: /quizyall/dashboard');
} else {
    header('Location: /quizyall/login?error=facebook_signup_failed');
}
exit();
?>

