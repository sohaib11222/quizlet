<?php
// OAuth Configuration
// Replace these with your actual OAuth credentials

// Google OAuth Credentials
// Get from: https://console.cloud.google.com/apis/credentials
define('GOOGLE_CLIENT_ID', '850025235893-smkcq0hn4r9a9ha277t2k8r6ngsqg8pc.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET', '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');
define('GOOGLE_REDIRECT_URI', 'http://localhost/quizyall/backend/auth/google_callback.php');

// Facebook OAuth Credentials  
// Get from: https://developers.facebook.com/apps/
define('FACEBOOK_APP_ID', 'YOUR_FACEBOOK_APP_ID');
define('FACEBOOK_APP_SECRET', 'YOUR_FACEBOOK_APP_SECRET');
define('FACEBOOK_REDIRECT_URI', 'http://localhost/quizyall/backend/auth/facebook_callback.php');

// Base URL for redirects
define('BASE_URL', 'http://localhost/quizyall');

?>

