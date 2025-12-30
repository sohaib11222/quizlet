<?php
require_once 'oauth_config.php';

$provider = $_GET['provider'] ?? '';

if ($provider == 'google') {
    $auth_url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id' => GOOGLE_CLIENT_ID,
        'redirect_uri' => GOOGLE_REDIRECT_URI,
        'response_type' => 'code',
        'scope' => 'openid email profile',
        'access_type' => 'online'
    ]);
    header('Location: ' . $auth_url);
    exit();
}

if ($provider == 'facebook') {
    $auth_url = 'https://www.facebook.com/v18.0/dialog/oauth?' . http_build_query([
        'client_id' => FACEBOOK_APP_ID,
        'redirect_uri' => FACEBOOK_REDIRECT_URI,
        'scope' => 'email',
        'response_type' => 'code'
    ]);
    header('Location: ' . $auth_url);
    exit();
}

// Invalid provider
header('Location: /quizyall/login?error=invalid_provider');
exit();
?>

