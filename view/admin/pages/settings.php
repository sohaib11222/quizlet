<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
require_once '../../../backend/database/conn.php';

$user_id = getUserId();
$message = '';
$message_type = '';

// Handle default avatar selection
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['select_avatar'])) {
    $avatar_path = trim($_POST['avatar_path'] ?? '');
    
    if (!empty($avatar_path)) {
        // Remove /quizyall/ prefix if present, store relative path in database
        $avatar_path = str_replace('/quizyall/', '', $avatar_path);
        $avatar_path = ltrim($avatar_path, '/');
        $avatar_path_escaped = mysqli_real_escape_string($conn, $avatar_path);
        $update = mysqli_query($conn, 
            "UPDATE users SET profile_picture='$avatar_path_escaped' WHERE id=$user_id"
        );
        
        if ($update) {
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        } else {
            $message = 'Failed to update profile picture';
            $message_type = 'error';
        }
    }
}

// Handle profile picture upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_avatar'])) {
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['profile_picture'];
        
        // Validate file type
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $file_type = $file['type'];
        
        if (in_array($file_type, $allowed_types)) {
            // Validate file size (max 5MB)
            if ($file['size'] <= 5 * 1024 * 1024) {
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
                        // Delete old profile picture if exists and it's an uploaded file
                        if ($old_picture && $old_picture['profile_picture'] && 
                            strpos($old_picture['profile_picture'], 'assets/uploads/profile_pictures/') !== false) {
                            $old_file_path = $_SERVER['DOCUMENT_ROOT'] . '/quizyall/' . $old_picture['profile_picture'];
                            if (file_exists($old_file_path)) {
                                unlink($old_file_path);
                            }
                        }
                        
                        $message = 'Profile picture updated successfully!';
                        $message_type = 'success';
                        // Reload page to show updated avatar
                        header('Location: ' . $_SERVER['PHP_SELF']);
                        exit();
                    } else {
                        // Delete uploaded file if database update failed
                        unlink($file_path);
                        $message = 'Failed to update database';
                        $message_type = 'error';
                    }
                } else {
                    $message = 'Failed to upload file';
                    $message_type = 'error';
                }
            } else {
                $message = 'File size too large. Maximum 5MB allowed';
                $message_type = 'error';
            }
        } else {
            $message = 'Invalid file type. Only JPEG, PNG, and GIF are allowed';
            $message_type = 'error';
        }
    } else {
        $error_code = $_FILES['profile_picture']['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error_code === UPLOAD_ERR_NO_FILE) {
            $message = 'Please select an image file';
        } else {
            $message = 'Upload error. Please try again.';
        }
        $message_type = 'error';
    }
}

// Get user data from database
$user_query = mysqli_query($conn, 
    "SELECT username, email, profile_picture FROM users WHERE id=$user_id"
);
$user_data = mysqli_fetch_assoc($user_query);

$username = $user_data['username'] ?? getUsername();
$email = $user_data['email'] ?? $_SESSION['email'] ?? '';

// Handle profile picture path - ensure it's always absolute for display
$stored_profile_picture = $user_data['profile_picture'] ?? '';
if (!empty($stored_profile_picture)) {
    // If it already starts with /quizyall/, use it as is
    if (strpos($stored_profile_picture, '/quizyall/') === 0) {
        $profile_picture = $stored_profile_picture;
    } else {
        // Otherwise, prepend /quizyall/ (database stores relative paths)
        $profile_picture = '/quizyall/' . ltrim($stored_profile_picture, '/');
    }
} else {
    $profile_picture = '/quizyall/assets/website/image/111.f9dd73353feb908.jpg';
}

include "../layouts/head.php"; ?>
<?php include "../layouts/navbar.php"; ?>
<?php include "../layouts/sidebar.php"; ?>
        <!-- Settings Main Content -->
        <main class="dashboard-main settings-main">
            <div class="settings-container">
                <h1 class="settings-title" data-i18n="settingsTitle">Settings</h1>

               

                <!-- Personal Information Section -->
                <section class="settings-section">
                    <h2 class="section-heading" data-i18n="personalInfo">Personal information</h2>
                    <div class="personal-info-card">
                        <!-- Profile Picture -->
                        <div class="info-group profile-picture-group">
                            <label class="info-label" data-i18n="profilePicture">Profile picture</label>
                            
                            <?php if ($message): ?>
                                <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?>" 
                                     style="margin-bottom: 1.5rem; padding: 1rem; border-radius: 0.5rem; background-color: <?php echo $message_type === 'success' ? '#10b981' : '#ef4444'; ?>; color: white;">
                                    <?php echo htmlspecialchars($message); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="profile-picture-wrapper" style="display: flex; gap: 2rem; align-items: flex-start; flex-wrap: wrap;">
                                <!-- Large Current Avatar on Left -->
                                <div class="current-avatar" style="flex-shrink: 0;">
                                    <img src="<?php echo htmlspecialchars($profile_picture); ?>"
                                        alt="Current Avatar" 
                                        class="current-avatar-img" 
                                        style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid #3b82f6; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                                </div>
                                
                                <!-- Avatar Grid on Right -->
                                <div style="flex: 1; min-width: 300px;">
                                    <div class="avatar-grid" style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 0.75rem; max-width: 100%;">
                                        <?php 
                                        $default_avatars = [
                                            '/quizyall/assets/website/image/111.f9dd73353feb908.jpg',
                                            '/quizyall/assets/admin/images/126.70ed6cbb19b8447.jpg',
                                            '/quizyall/assets/admin/images/108.3b3090077134db3.jpg',
                                            '/quizyall/assets/admin/images/113.e4b7e1c4ed27afa.jpg',
                                            '/quizyall/assets/admin/images/114.0adc064c9a6d1eb.jpg',
                                            '/quizyall/assets/admin/images/116.9aaedd4f4495837.jpg',
                                            '/quizyall/assets/admin/images/126.70ed6cbb19b8447.jpg',
                                            '/quizyall/assets/admin/images/68266c9a4540ed680807226bd916f7f0 (2).jpg',
                                            '/quizyall/assets/admin/images/123.e5f0bd4b49e7c12.jpg',
                                        ];
                                        
                                        // Get current avatar path for comparison (normalize it)
                                        $current_avatar_path = $user_data['profile_picture'] ?? '';
                                        // Normalize current path - remove /quizyall/ prefix for comparison
                                        $current_avatar_normalized = str_replace('/quizyall/', '', $current_avatar_path);
                                        $current_avatar_normalized = ltrim($current_avatar_normalized, '/');
                                        
                                        // Display default avatars
                                        foreach ($default_avatars as $avatar_path):
                                            // Normalize avatar path for comparison (remove /quizyall/ prefix)
                                            $avatar_normalized = str_replace('/quizyall/', '', $avatar_path);
                                            $avatar_normalized = ltrim($avatar_normalized, '/');
                                            $is_selected = ($current_avatar_normalized === $avatar_normalized);
                                            // $avatar_path already contains the full absolute path starting with /quizyall/
                                            $avatar_url = $avatar_path;
                                        ?>
                                        <form method="POST" action="" style="margin: 0;">
                                            <input type="hidden" name="select_avatar" value="1">
                                            <input type="hidden" name="avatar_path" value="<?php echo htmlspecialchars($avatar_path); ?>">
                                            <button type="submit" 
                                                    style="width: 60px; height: 60px; padding: 0; border: <?php echo $is_selected ? '3px solid white' : '2px solid transparent'; ?>; border-radius: 50%; background: none; cursor: pointer; overflow: hidden; transition: all 0.2s; position: relative;">
                                                <img src="<?php echo htmlspecialchars($avatar_url); ?>" 
                                                     alt="Avatar" 
                                                     style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                            </button>
                                        </form>
                                        <?php endforeach; ?>
                                        
                                        <!-- Upload Button (+) -->
                                        <label for="avatarUpload" 
                                               style="display: inline-flex; align-items: center; justify-content: center; width: 60px; height: 60px; border-radius: 50%; background: #374151; color: white; cursor: pointer; font-size: 1.5rem; border: 2px solid transparent; transition: all 0.2s;">
                                            <i class="bi bi-plus-lg"></i>
                                        </label>
                                    </div>
                                    
                                    <!-- Upload Form -->
                                    <form method="POST" action="" enctype="multipart/form-data" style="margin-top: 1.5rem;">
                                        <input type="file" 
                                               name="profile_picture" 
                                               id="avatarUpload" 
                                               accept="image/*" 
                                               required
                                               style="display: none;">
                                        <button type="submit" 
                                                name="update_avatar" 
                                                style="padding: 0.75rem 2rem; background: #3b82f6; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer;">
                                            Update Avatar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="info-divider"></div>

                        <!-- Username -->
                        <div class="info-group">
                            <div class="info-row">
                                <div class="info-content">
                                    <label class="info-label" data-i18n="username">Username</label>
                                    <div class="info-value" id="usernameDisplay"><?php echo htmlspecialchars($username); ?></div>
                                </div>
                                <button class="btn-edit" data-i18n="edit" id="editUsernameBtn">Edit</button>
                            </div>
                        </div>

                        <div class="info-divider"></div>

                        <!-- Email -->
                        <div class="info-group">
                            <div class="info-row">
                                <div class="info-content">
                                    <label class="info-label" data-i18n="email">Email</label>
                                    <div class="info-value" id="emailDisplay"><?php echo htmlspecialchars($email); ?></div>
                                </div>
                                <button class="btn-edit" data-i18n="edit" id="editEmailBtn">Edit</button>
                            </div>

                        </div>

                        <div class="info-divider"></div>

                        <!-- Account Type -->
                        <div class="info-group">
                            <div class="info-row">
                                <div class="info-content">
                                    <label class="info-label" data-i18n="accountType">Account type</label>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle account-type-btn"
                                        type="button" id="accountTypeDropdown" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        Student
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="accountTypeDropdown">
                                        <li><a class="dropdown-item" href="#">Student</a></li>
                                        <li><a class="dropdown-item" href="#">Teacher</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Appearance Section -->
                <section class="settings-section">
                    <h2 class="section-heading" data-i18n="appearance">Appearance</h2>
                    <div class="personal-info-card">
                        <!-- Theme -->
                        <div class="info-group">
                            <div class="info-row">
                                <div class="info-content">
                                    <label class="info-label" data-i18n="theme">Theme</label>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle appearance-btn"
                                        type="button" id="themeDropdown" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        Dark
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="themeDropdown">
                                        <li><a class="dropdown-item theme-option" href="#" data-theme="light">Light</a>
                                        </li>
                                        <li><a class="dropdown-item theme-option" href="#" data-theme="dark">Dark</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="info-divider"></div>

                        <!-- Language -->
                        <div class="info-group">
                            <div class="info-row">
                                <div class="info-content">
                                    <label class="info-label" data-i18n="language">Language</label>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle appearance-btn"
                                        type="button" id="languageDropdown" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        English (UK)
                                        <i class="bi bi-chevron-down"></i>
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                                        <li><a class="dropdown-item language-option" href="#" data-lang="de">Deutsch</a>
                                        </li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="en-uk">English
                                                (UK)</a></li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="en-us">English
                                                (USA)</a></li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="es">Español</a>
                                        </li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="fr">Français
                                                (FR)</a></li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="fr-ca">Français
                                                (QC/CA)</a></li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="id">Bahasa
                                                Indonesia</a></li>
                                        <li><a class="dropdown-item language-option" href="#"
                                                data-lang="it">Italiano</a></li>
                                        <li><a class="dropdown-item language-option" href="#"
                                                data-lang="nl">Nederlands</a></li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="pl">polski</a>
                                        </li>
                                        <li><a class="dropdown-item language-option" href="#"
                                                data-lang="pt-br">Português (BR)</a></li>
                                        <li><a class="dropdown-item language-option" href="#" data-lang="ru">Русский</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Notifications Section -->
                <section class="settings-section">
                    <h2 class="section-heading" data-i18n="notifications">Notifications</h2>
                    <div class="personal-info-card">
                        <!-- Personalised study updates -->
                        <div class="notification-group">
                            <div class="notification-group-header" data-toggle="collapse"
                                data-target="#personalisedUpdates">
                                <h3 class="notification-group-title" data-i18n="personalisedStudyUpdates">Personalised
                                    study updates</h3>
                                <i class="bi bi-chevron-up notification-chevron"></i>
                            </div>
                            <div class="notification-group-content collapse show" id="personalisedUpdates">
                                <div class="notification-item">
                                    <div class="notification-item-content">
                                        <span class="notification-item-label" data-i18n="streaksAndBadges">Streaks and
                                            badges</span>
                                    </div>
                                    <div class="notification-toggle">
                                        <div class="notification-icon active">
                                            <i class="bi bi-envelope-fill"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="notification-item">
                                    <div class="notification-item-content">
                                        <span class="notification-item-label" data-i18n="studyReminders">Study
                                            reminders</span>
                                    </div>
                                    <div class="notification-toggle">
                                        <div class="notification-icon active">
                                            <i class="bi bi-envelope-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="info-divider"></div>

                        <!-- Quizyall updates -->
                        <div class="notification-group">
                            <div class="notification-group-header" data-toggle="collapse" data-target="#quizletUpdates">
                                <h3 class="notification-group-title" data-i18n="quizletUpdates">Quizyall updates</h3>
                                <i class="bi bi-chevron-up notification-chevron"></i>
                            </div>
                            <div class="notification-group-content collapse show" id="quizletUpdates">
                                <div class="notification-item">
                                    <div class="notification-item-content">
                                        <span class="notification-item-label" data-i18n="newFeaturesTips">New features,
                                            tips and study challenges</span>
                                    </div>
                                    <div class="notification-toggle">
                                        <div class="notification-icon active">
                                            <i class="bi bi-envelope-fill"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="notification-item">
                                    <div class="notification-item-content">
                                        <span class="notification-item-label" data-i18n="salesGiveaways">Sales,
                                            giveaways and promotions</span>
                                    </div>
                                    <div class="notification-toggle">
                                        <div class="notification-icon active">
                                            <i class="bi bi-envelope-fill"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Account and Privacy Section -->
                <section class="settings-section">
                    <h2 class="section-heading" data-i18n="accountAndPrivacy">Account and privacy</h2>
                    <div class="personal-info-card">
                        <!-- Create Password -->
                        <div class="info-group">
                            <div class="info-row">
                                <div class="info-content">
                                    <label class="info-label" data-i18n="createPassword">Create a Quizyall
                                        password</label>
                                </div>
                                <button class="btn-create-password" id="openPasswordModal"
                                    data-i18n="create">Create</button>
                            </div>
                        </div>

                        <div class="info-divider"></div>

                        <!-- Connect Facebook -->
                        <div class="info-group">
                            <div class="info-row">
                                <div class="info-content">
                                    <label class="info-label" data-i18n="connectFacebook">Connect your Facebook
                                        account</label>
                                </div>
                                <button class="btn-link-facebook">
                                    <i class="bi bi-facebook"></i>
                                    <span data-i18n="linkFacebook">Link Facebook</span>
                                </button>
                            </div>
                        </div>

                        <div class="info-divider"></div>

                        <!-- Privacy Section -->
                        <div class="info-group">
                            <h3 class="privacy-heading" data-i18n="privacy">Privacy</h3>
                            <div class="privacy-toggles">
                                <div class="privacy-toggle-item">
                                    <div class="privacy-toggle-content">
                                        <label class="privacy-toggle-label" data-i18n="showActualName">Show your actual
                                            name on Quizyall</label>
                                    </div>
                                    <div class="toggle-switch active">
                                        <div class="toggle-slider"></div>
                                    </div>
                                </div>
                                <div class="privacy-toggle-item">
                                    <div class="privacy-toggle-content">
                                        <label class="privacy-toggle-label" data-i18n="showInGoogle">Show your profile
                                            in Google search results</label>
                                    </div>
                                    <div class="toggle-switch">
                                        <div class="toggle-slider"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="info-divider"></div>

                        <!-- Delete Account Section -->
                        <div class="info-group">
                            <h3 class="delete-account-heading" data-i18n="deleteAccount">Delete your account</h3>
                            <div class="delete-account-content">
                                <p class="delete-account-description" data-i18n="deleteAccountDescription">This will
                                    delete all your data and cannot be undone.</p>
                                <button class="btn-delete-account" id="deleteAccountBtn" data-i18n="deleteAccountBtn">Delete account</button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <!-- Create Password Modal -->
    <div class="modal-overlay" id="createPasswordModal">
        <div class="modal-container">
            <button class="modal-close-btn" id="closePasswordModal">
                <i class="bi bi-x-lg"></i>
            </button>
            <h2 class="modal-title" data-i18n="createPasswordTitle">Create a password</h2>
            <p class="modal-subtitle" data-i18n="createPasswordSubtitle">Create a password for your Quizyall account</p>
            <form class="modal-form">
                <div class="modal-input-group">
                    <input type="password" class="modal-input" placeholder="New Password"
                        data-i18n-placeholder="newPassword" id="newPassword">
                </div>
                <div class="modal-input-group">
                    <input type="password" class="modal-input" placeholder="Confirm your new password"
                        data-i18n-placeholder="confirmPassword" id="confirmPassword">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-modal-cancel" id="cancelPasswordModal"
                        data-i18n="cancel">Cancel</button>
                    <button type="submit" class="btn-modal-save" data-i18n="save">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Username Modal -->
    <div class="modal-overlay" id="editUsernameModal" style="display: none;">
        <div class="modal-container">
            <button class="modal-close-btn" id="closeUsernameModal">
                <i class="bi bi-x-lg"></i>
            </button>
            <h2 class="modal-title">Edit Username</h2>
            <p class="modal-subtitle">Update your username</p>
            <form class="modal-form" id="usernameForm">
                <div id="usernameMessage" class="alert d-none mb-3"></div>
                <div class="modal-input-group">
                    <input type="text" class="modal-input" placeholder="Username" id="usernameInput" 
                        value="<?php echo htmlspecialchars($username); ?>" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-modal-cancel" id="cancelUsernameModal">Cancel</button>
                    <button type="submit" class="btn-modal-save" id="updateUsernameBtn">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Email Modal -->
    <div class="modal-overlay" id="editEmailModal" style="display: none;">
        <div class="modal-container">
            <button class="modal-close-btn" id="closeEmailModal">
                <i class="bi bi-x-lg"></i>
            </button>
            <h2 class="modal-title">Edit Email</h2>
            <p class="modal-subtitle">Update your email address</p>
            <form class="modal-form" id="emailForm">
                <div id="emailMessage" class="alert d-none mb-3"></div>
                <div class="modal-input-group">
                    <input type="email" class="modal-input" placeholder="Email" id="emailInput" 
                        value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-modal-cancel" id="cancelEmailModal">Cancel</button>
                    <button type="submit" class="btn-modal-save" id="updateEmailBtn">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- New Folder Modal -->
    <div class="new-folder-modal" id="newFolderModal" style="display: none;">
        <div class="new-folder-modal-overlay" onclick="hideNewFolderModal()"></div>
    <div class="new-folder-modal-content" onclick="event.stopPropagation();">
        <div class="new-folder-icon">
            <i class="bi bi-folder"></i>
        </div>
        <input type="text" class="new-folder-input" id="newFolderInput" placeholder="Name your folder" autocomplete="off">
            <div class="new-folder-buttons">
                <button class="new-folder-btn new-folder-btn-cancel" onclick="hideNewFolderModal()">Cancel</button>
                <button class="new-folder-btn new-folder-btn-create" id="newFolderCreateBtn" onclick="createNewFolder()" disabled>Create</button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    
    <!-- Settings JS -->
    <script src="/quizyall/assets/js/settings.js"></script>
    
    <!-- Inline script to ensure modals work -->
    <script>
    // Ensure modals work - run after DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Settings page loaded');
        
        // Edit Username Button
        const editUsernameBtn = document.getElementById('editUsernameBtn');
        const editUsernameModal = document.getElementById('editUsernameModal');
        
        if (editUsernameBtn && editUsernameModal) {
            console.log('Username edit button found');
            editUsernameBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Opening username modal');
                editUsernameModal.style.display = 'flex';
                editUsernameModal.classList.add('show');
                
                // Set input value
                const usernameInput = document.getElementById('usernameInput');
                const usernameDisplay = document.getElementById('usernameDisplay');
                if (usernameInput && usernameDisplay) {
                    usernameInput.value = usernameDisplay.textContent.trim();
                }
            });
        } else {
            console.error('Username edit elements not found:', {
                btn: !!editUsernameBtn,
                modal: !!editUsernameModal
            });
        }
        
        // Edit Email Button
        const editEmailBtn = document.getElementById('editEmailBtn');
        const editEmailModal = document.getElementById('editEmailModal');
        
        if (editEmailBtn && editEmailModal) {
            console.log('Email edit button found');
            editEmailBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Opening email modal');
                editEmailModal.style.display = 'flex';
                editEmailModal.classList.add('show');
                
                // Set input value
                const emailInput = document.getElementById('emailInput');
                const emailDisplay = document.getElementById('emailDisplay');
                if (emailInput && emailDisplay) {
                    emailInput.value = emailDisplay.textContent.trim();
                }
            });
        } else {
            console.error('Email edit elements not found:', {
                btn: !!editEmailBtn,
                modal: !!editEmailModal
            });
        }
        
        // Close buttons
        const closeUsernameModal = document.getElementById('closeUsernameModal');
        const closeEmailModal = document.getElementById('closeEmailModal');
        const cancelUsernameModal = document.getElementById('cancelUsernameModal');
        const cancelEmailModal = document.getElementById('cancelEmailModal');
        
        function closeUsernameModalFunc() {
            if (editUsernameModal) {
                editUsernameModal.style.display = 'none';
                editUsernameModal.classList.remove('show');
            }
        }
        
        function closeEmailModalFunc() {
            if (editEmailModal) {
                editEmailModal.style.display = 'none';
                editEmailModal.classList.remove('show');
            }
        }
        
        if (closeUsernameModal) {
            closeUsernameModal.addEventListener('click', closeUsernameModalFunc);
        }
        if (cancelUsernameModal) {
            cancelUsernameModal.addEventListener('click', closeUsernameModalFunc);
        }
        if (closeEmailModal) {
            closeEmailModal.addEventListener('click', closeEmailModalFunc);
        }
        if (cancelEmailModal) {
            cancelEmailModal.addEventListener('click', closeEmailModalFunc);
        }
        
        // Close on overlay click
        if (editUsernameModal) {
            editUsernameModal.addEventListener('click', function(e) {
                if (e.target === editUsernameModal) {
                    closeUsernameModalFunc();
                }
            });
        }
        if (editEmailModal) {
            editEmailModal.addEventListener('click', function(e) {
                if (e.target === editEmailModal) {
                    closeEmailModalFunc();
                }
            });
        }
        
        // Username form submission
        const usernameForm = document.getElementById('usernameForm');
        if (usernameForm) {
            usernameForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const usernameInput = document.getElementById('usernameInput');
                const usernameDisplay = document.getElementById('usernameDisplay');
                const usernameMessage = document.getElementById('usernameMessage');
                const submitBtn = usernameForm.querySelector('button[type="submit"]');
                
                if (!usernameInput || !usernameDisplay) return;
                
                const newUsername = usernameInput.value.trim();
                
                if (!newUsername) {
                    if (usernameMessage) {
                        usernameMessage.className = 'alert alert-danger mb-3';
                        usernameMessage.textContent = 'Username is required';
                        usernameMessage.classList.remove('d-none');
                    }
                    return;
                }
                
                // Disable button
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                }
                if (usernameMessage) {
                    usernameMessage.classList.add('d-none');
                }
                
                const formData = new FormData();
                formData.append('action', 'update_username');
                formData.append('username', newUsername);
                
                fetch('/quizyall/backend/users/update_profile.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        usernameDisplay.textContent = data.username;
                        if (usernameMessage) {
                            usernameMessage.className = 'alert alert-success mb-3';
                            usernameMessage.textContent = data.message;
                            usernameMessage.classList.remove('d-none');
                        }
                        setTimeout(() => {
                            closeUsernameModalFunc();
                        }, 1000);
                    } else {
                        if (usernameMessage) {
                            usernameMessage.className = 'alert alert-danger mb-3';
                            usernameMessage.textContent = data.message;
                            usernameMessage.classList.remove('d-none');
                        }
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Update';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (usernameMessage) {
                        usernameMessage.className = 'alert alert-danger mb-3';
                        usernameMessage.textContent = 'An error occurred. Please try again.';
                        usernameMessage.classList.remove('d-none');
                    }
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Update';
                    }
                });
            });
        }
        
        // Email form submission
        const emailForm = document.getElementById('emailForm');
        if (emailForm) {
            emailForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const emailInput = document.getElementById('emailInput');
                const emailDisplay = document.getElementById('emailDisplay');
                const emailMessage = document.getElementById('emailMessage');
                const submitBtn = emailForm.querySelector('button[type="submit"]');
                
                if (!emailInput || !emailDisplay) return;
                
                const newEmail = emailInput.value.trim();
                
                if (!newEmail) {
                    if (emailMessage) {
                        emailMessage.className = 'alert alert-danger mb-3';
                        emailMessage.textContent = 'Email is required';
                        emailMessage.classList.remove('d-none');
                    }
                    return;
                }
                
                // Disable button
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Updating...';
                }
                if (emailMessage) {
                    emailMessage.classList.add('d-none');
                }
                
                const formData = new FormData();
                formData.append('action', 'update_email');
                formData.append('email', newEmail);
                
                fetch('/quizyall/backend/users/update_profile.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        emailDisplay.textContent = data.email;
                        if (emailMessage) {
                            emailMessage.className = 'alert alert-success mb-3';
                            emailMessage.textContent = data.message;
                            emailMessage.classList.remove('d-none');
                        }
                        setTimeout(() => {
                            closeEmailModalFunc();
                        }, 1000);
                    } else {
                        if (emailMessage) {
                            emailMessage.className = 'alert alert-danger mb-3';
                            emailMessage.textContent = data.message;
                            emailMessage.classList.remove('d-none');
                        }
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Update';
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    if (emailMessage) {
                        emailMessage.className = 'alert alert-danger mb-3';
                        emailMessage.textContent = 'An error occurred. Please try again.';
                        emailMessage.classList.remove('d-none');
                    }
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Update';
                    }
                });
            });
        }
        
        // Delete Account Button
        const deleteAccountBtn = document.getElementById('deleteAccountBtn');
        if (deleteAccountBtn) {
            deleteAccountBtn.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Double confirmation
                const confirm1 = confirm('Are you sure you want to delete your account? This action cannot be undone.');
                if (!confirm1) {
                    return;
                }
                
                const confirm2 = confirm('This will permanently delete all your data. Type DELETE to confirm.');
                if (confirm2) {
                    // Disable button
                    deleteAccountBtn.disabled = true;
                    deleteAccountBtn.textContent = 'Deleting...';
                    
                    // Send delete request
                    const formData = new FormData();
                    formData.append('action', 'delete_account');
                    
                    fetch('../../../backend/users/update_profile.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Your account has been deleted successfully.');
                            // Redirect to login page
                            window.location.href = '/quizyall/login';
                        } else {
                            alert(data.message || 'Failed to delete account. Please try again.');
                            deleteAccountBtn.disabled = false;
                            deleteAccountBtn.textContent = 'Delete account';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while deleting your account. Please try again.');
                        deleteAccountBtn.disabled = false;
                        deleteAccountBtn.textContent = 'Delete account';
                    });
                }
            });
        }
    });
    </script>
    
    <!-- Teacher Tools JS -->
<?php include "../layouts/script.php"; ?>