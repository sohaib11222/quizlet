<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
require_once '../../../../backend/database/conn.php';

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_user'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? 'student') == 'admin' ? 'admin' : 'student';
    
    if (empty($username) || empty($email) || empty($password)) {
        $message = 'All fields are required';
        $message_type = 'error';
    } elseif (strlen($password) < 6) {
        $message = 'Password must be at least 6 characters long';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email format';
        $message_type = 'error';
    } else {
        // Escape inputs
        $username = mysqli_real_escape_string($conn, $username);
        $email = mysqli_real_escape_string($conn, $email);
        $role = mysqli_real_escape_string($conn, $role);
        
        // Check if email or username already exists
        $check = mysqli_query($conn, 
            "SELECT id FROM users WHERE email='$email' OR username='$username'"
        );
        
        if (mysqli_num_rows($check) > 0) {
            $message = 'Email or username already exists';
            $message_type = 'error';
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $password_hash_escaped = mysqli_real_escape_string($conn, $password_hash);
            
            // Insert user
            $insert = mysqli_query($conn, 
                "INSERT INTO users (username, email, password, role) 
                 VALUES ('$username', '$email', '$password_hash_escaped', '$role')"
            );
            
            if ($insert) {
                // Redirect to user management page with success message
                header('Location: /quizyall/user-management?created=1');
                exit();
            } else {
                $message = 'Failed to create user: ' . mysqli_error($conn);
                $message_type = 'error';
            }
        }
    }
}

include "../../layouts/head.php"; ?>
<?php include "../../layouts/navbar.php"; ?>
<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <div>
                        <a href="/quizyall/user-management" class="back-link" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                            <i class="bi bi-arrow-left"></i>
                            Back to User Management
                        </a>
                        <h1 class="admin-page-title">Create New User</h1>
                    </div>
                </div>

                <!-- Create User Form -->
                <div class="admin-form-container">
                    <?php if ($message && $message_type === 'error'): ?>
                        <div class="alert alert-danger" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: 0.5rem; background-color: #ef4444; color: white;">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form class="admin-form" method="POST" action="" id="createUserForm">
                        <input type="hidden" name="create_user" value="1">
                        <div class="admin-form-group">
                            <label for="username" class="admin-form-label">Username</label>
                            <input type="text" class="admin-form-input" id="username" name="username" 
                                   value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>" 
                                   placeholder="Enter username" required>
                        </div>

                        <div class="admin-form-group">
                            <label for="email" class="admin-form-label">Email</label>
                            <input type="email" class="admin-form-input" id="email" name="email" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   placeholder="Enter email address" required>
                        </div>

                        <div class="admin-form-group">
                            <label for="password" class="admin-form-label">Password</label>
                            <input type="password" class="admin-form-input" id="password" name="password" 
                                   placeholder="Enter password (minimum 6 characters)" required minlength="6">
                            <small class="admin-form-help">Password must be at least 6 characters long</small>
                        </div>

                        <div class="admin-form-group">
                            <label for="roleSelect" class="admin-form-label">Role</label>
                            <select class="admin-form-input" id="roleSelect" name="role" required>
                                <option value="">Select role</option>
                                <option value="student" <?php echo (isset($_POST['role']) && $_POST['role'] === 'student') ? 'selected' : ''; ?>>Student</option>
                                <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>

                        <div class="admin-form-actions">
                            <a href="/quizyall/user-management" class="admin-btn-cancel">Cancel</a>
                            <button type="submit" class="admin-btn-primary">
                                <i class="bi bi-check-lg"></i>
                                Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

<?php include "../../layouts/script.php"; ?>

