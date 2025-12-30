<?php include "../layouts/head.php"; ?>

<body class="login-page-body">
    <div class="login-container">
        <!-- Left Section -->
        <div class="login-left-section">
            <div class="login-left-content">
                <h2 class="login-promo-text">The best way to study.<br>Sign up for free.</h2>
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
                    <button class="login-tab active" type="button">Sign up</button>
                    <a href="/quizyall/login" class="login-tab">Log In</a>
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
                        <i class="bi bi-google"></i> Continue with Google
                    </a>
                    <a href="/quizyall/backend/auth/oauth_redirect.php?provider=facebook" class="btn social-btn w-100 mb-2 text-decoration-none">
                        <i class="bi bi-facebook"></i> Continue with Facebook
                    </a>
                    <button class="btn social-btn w-100 mb-2" disabled>
                        <i class="bi bi-apple"></i> Continue with Apple
                    </button>
                </div>

                <div class="divider-with-text mb-4">
                    <hr>
                    <span>or email</span>
                    <hr>
                </div>

                <form class="login-form" id="signupForm" method="POST" action="/quizyall/backend/auth/signup.php">
                    <div id="signupMessage" class="alert d-none mb-3"></div>
                    <div class="mb-3">
                        <label for="signup-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="signup-email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
                    </div>
                    <div class="mb-3">
                        <label for="signup-password" class="form-label">Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" class="form-control" id="signup-password" name="password" placeholder="Enter your password" required>
                            <button type="button" class="password-toggle-btn" id="toggleSignupPassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="termsCheck" required>
                            <label class="form-check-label terms-checkbox-label" for="termsCheck">
                                I accept Quizyall's <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary login-submit-btn w-100 mb-3">Sign up</button>
                    <p class="text-center create-account-text">
                        Already have an account? <a href="login.php">Log in</a>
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
    const togglePasswordBtn = document.getElementById('toggleSignupPassword');
    const passwordInput = document.getElementById('signup-password');
    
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
    
    // Handle signup form submission
    const signupForm = document.getElementById('signupForm');
    const signupMessage = document.getElementById('signupMessage');
    
    if (signupForm) {
        signupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(signupForm);
            const submitBtn = signupForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Disable button and show loading
            submitBtn.disabled = true;
            submitBtn.textContent = 'Creating account...';
            signupMessage.classList.add('d-none');
            
            fetch('/quizyall/backend/auth/signup.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    signupMessage.className = 'alert alert-success mb-3';
                    signupMessage.textContent = data.message;
                    signupMessage.classList.remove('d-none');
                    
                    // Redirect after short delay
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 500);
                } else {
                    signupMessage.className = 'alert alert-danger mb-3';
                    signupMessage.textContent = data.message;
                    signupMessage.classList.remove('d-none');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            })
            .catch(error => {
                signupMessage.className = 'alert alert-danger mb-3';
                signupMessage.textContent = 'An error occurred. Please try again.';
                signupMessage.classList.remove('d-none');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    }
});
</script>
