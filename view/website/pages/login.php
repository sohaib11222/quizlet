<?php include "../layouts/head.php"; ?>

<body class="login-page-body">
    <div class="login-container">
        <!-- Left Section -->
        <div class="login-left-section">
            <div class="login-left-content">
                <h2 class="login-promo-text">Smash sets<br>in your sweats.</h2>
                <div class="login-logo-bottom">
                    <a href="/quizyall/" style="text-decoration: none; color: inherit;">
                        <span class="quizlet-logo-white">Quizyall</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Section -->
        <div class="login-right-section">
            <button class="login-close-btn" type="button" id="closeBtn" onclick="window.location.href='/quizyall/'; return false;">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="login-form-container">
                <div class="login-tabs mb-4">
                    <a href="/quizyall/signup" class="login-tab">Sign up</a>
                    <button class="login-tab active" type="button">Log In</button>
                </div>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger mb-3">
                        <?php
                        $errors = [
                            'google_auth_failed' => 'Google authentication failed. Please try again.',
                            'google_token_failed' => 'Failed to get access token from Google.',
                            'google_user_failed' => 'Failed to get user information from Google.',
                            'google_signup_failed' => 'Failed to create account with Google.',
                            'facebook_auth_failed' => 'Facebook authentication failed. Please try again.',
                            'facebook_token_failed' => 'Failed to get access token from Facebook.',
                            'facebook_user_failed' => 'Failed to get user information from Facebook.',
                            'facebook_signup_failed' => 'Failed to create account with Facebook.',
                            'invalid_provider' => 'Invalid authentication provider.'
                        ];
                        echo $errors[$_GET['error']] ?? 'An error occurred. Please try again.';
                        ?>
                    </div>
                <?php endif; ?>

                <div class="social-login-buttons mb-4">
                    <a href="/quizyall/backend/auth/oauth_redirect.php?provider=google" class="btn social-btn w-100 mb-2 text-decoration-none">
                        <i class="bi bi-google"></i> Log in with Google
                    </a>
                    <a href="/quizyall/backend/auth/oauth_redirect.php?provider=facebook" class="btn social-btn w-100 mb-2 text-decoration-none">
                        <i class="bi bi-facebook"></i> Log in with Facebook
                    </a>
                    <button class="btn social-btn w-100 mb-2" disabled>
                        <i class="bi bi-apple"></i> Log in with Apple
                    </button>
                </div>

                <div class="divider-with-text mb-4">
                    <hr>
                    <span>or email</span>
                    <hr>
                </div>

                <form class="login-form" id="loginForm" method="POST" action="/quizyall/backend/auth/login.php">
                    <div id="loginMessage" class="alert d-none mb-3"></div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email"
                            placeholder="Enter your email address or username" required>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="password" class="form-label mb-0">Password</label>
                            <a href="#" class="forgot-password-link">Forgot password</a>
                        </div>
                        <div class="password-input-wrapper">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                            <button type="button" class="password-toggle-btn" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <p class="terms-text mb-4">
                        By clicking Log in, you accept Quizyall's <a href="#">Terms of Service</a> and <a
                            href="#">Privacy Policy</a>
                    </p>
                    <button type="submit" class="btn btn-primary login-submit-btn w-100 mb-3">Log in</button>
                    <p class="text-center create-account-text">
                        New to Quizyall? <a href="signup.php">Create an account</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

<?php include "../layouts/script.php";?>
    <script>
// Ensure close button works
document.addEventListener('DOMContentLoaded', function() {
    const closeBtn = document.getElementById('closeBtn');
    if (closeBtn) {
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = '/quizyall/';
        });
    }
    
    // Handle password visibility toggle
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            const icon = togglePasswordBtn.querySelector('i');
            if (icon) {
                if (type === 'password') {
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                } else {
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                }
            }
        });
    }
    
    // Handle login form submission
    const loginForm = document.getElementById('loginForm');
    const loginMessage = document.getElementById('loginMessage');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(loginForm);
            const submitBtn = loginForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.textContent = 'Logging in...';
            loginMessage.classList.add('d-none');
            
            fetch('/quizyall/backend/auth/login.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loginMessage.className = 'alert alert-success mb-3';
                    loginMessage.textContent = data.message;
                    loginMessage.classList.remove('d-none');
                    
                    // Redirect after short delay
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 500);
                } else {
                    loginMessage.className = 'alert alert-danger mb-3';
                    loginMessage.textContent = data.message;
                    loginMessage.classList.remove('d-none');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            })
            .catch(error => {
                loginMessage.className = 'alert alert-danger mb-3';
                loginMessage.textContent = 'An error occurred. Please try again.';
                loginMessage.classList.remove('d-none');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    }
});
    </script>