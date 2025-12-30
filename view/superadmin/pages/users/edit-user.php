<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
require_once '../../../../backend/database/conn.php';

$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user = null;
$message = '';
$message_type = '';

// Fetch user data
if ($user_id > 0) {
    $user_query = mysqli_query($conn, "SELECT id, username, email, role FROM users WHERE id=$user_id");
    if ($user_query && mysqli_num_rows($user_query) > 0) {
        $user = mysqli_fetch_assoc($user_query);
    } else {
        $message = 'User not found';
        $message_type = 'error';
    }
} else {
    $message = 'Invalid user ID';
    $message_type = 'error';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? 'student') == 'admin' ? 'admin' : 'student';
    
    if (empty($username) || empty($email)) {
        $message = 'Username and email are required';
        $message_type = 'error';
    } else {
        // Escape inputs
        $username = mysqli_real_escape_string($conn, $username);
        $email = mysqli_real_escape_string($conn, $email);
        $role = mysqli_real_escape_string($conn, $role);
        
        // Check if email already exists (excluding current user)
        $check_email = mysqli_query($conn, 
            "SELECT id FROM users WHERE email='$email' AND id != $user_id"
        );
        
        // Check if username already exists (excluding current user)
        $check_username = mysqli_query($conn, 
            "SELECT id FROM users WHERE username='$username' AND id != $user_id"
        );
        
        if (mysqli_num_rows($check_email) > 0) {
            $message = 'Email already exists';
            $message_type = 'error';
        } elseif (mysqli_num_rows($check_username) > 0) {
            $message = 'Username already exists';
            $message_type = 'error';
        } else {
            // Update user
            if (!empty($password)) {
                // Update with password
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $password_hash_escaped = mysqli_real_escape_string($conn, $password_hash);
                $update = mysqli_query($conn, 
                    "UPDATE users SET username='$username', email='$email', password='$password_hash_escaped', role='$role' WHERE id=$user_id"
                );
            } else {
                // Update without password
                $update = mysqli_query($conn, 
                    "UPDATE users SET username='$username', email='$email', role='$role' WHERE id=$user_id"
                );
            }
            
            if ($update) {
                // Redirect to user management page with success message
                header('Location: /quizyall/user-management?updated=1');
                exit();
            } else {
                $message = 'Failed to update user: ' . mysqli_error($conn);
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
                        <h1 class="admin-page-title">Edit User</h1>
                    </div>
                </div>

                <!-- Edit User Form -->
                <div class="admin-form-container">
                    <?php if ($message): ?>
                        <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?>" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: 0.5rem;">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($user): ?>
                    <form class="admin-form" method="POST" action="" id="editUserForm">
                        <input type="hidden" name="update_user" value="1">
                        <div class="admin-form-group">
                            <label for="username" class="admin-form-label">Username</label>
                            <input type="text" class="admin-form-input" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($user['username']); ?>" 
                                   placeholder="Enter username" required>
                        </div>

                        <div class="admin-form-group">
                            <label for="email" class="admin-form-label">Email</label>
                            <input type="email" class="admin-form-input" id="email" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" 
                                   placeholder="Enter email address" required>
                        </div>

                        <div class="admin-form-group">
                            <label for="password" class="admin-form-label">Password</label>
                            <input type="password" class="admin-form-input" id="password" name="password" 
                                   placeholder="Leave blank to keep current password">
                            <small class="admin-form-help">Leave blank if you don't want to change the password</small>
                        </div>

                        <div class="admin-form-group">
                            <label for="roleSelect" class="admin-form-label">Role</label>
                            <select class="admin-form-input" id="roleSelect" name="role" required>
                                <option value="student" <?php echo $user['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                                <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                            </select>
                        </div>

                        <div class="admin-form-actions">
                            <a href="/quizyall/user-management" class="admin-btn-cancel">Cancel</a>
                            <button type="submit" class="admin-btn-primary">
                                <i class="bi bi-check-lg"></i>
                                Save Changes
                            </button>
                        </div>
                    </form>
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($message ?: 'User not found'); ?>
                            <br><br>
                            <a href="user-management.php" class="admin-btn-cancel">Back to User Management</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

<?php include "../../layouts/script.php"; ?>

