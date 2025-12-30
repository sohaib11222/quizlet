<?php
// Get user profile picture from database
$profile_picture_navbar = '/quizyall/assets/website/image/111.f9dd73353feb908.jpg'; // Default

if (isset($_SESSION['user_id'])) {
    // Use __DIR__ to get the current file's directory for reliable path resolution
    require_once __DIR__ . '/../../../backend/database/conn.php';
    $user_id = $_SESSION['user_id'];
    $profile_query = mysqli_query($conn, "SELECT profile_picture FROM users WHERE id=$user_id");
    if ($profile_query && mysqli_num_rows($profile_query) > 0) {
        $profile_data = mysqli_fetch_assoc($profile_query);
        if (!empty($profile_data['profile_picture'])) {
            $profile_picture_navbar = '/quizyall/' . $profile_data['profile_picture'];
        }
    }
}
?>
<body class="dashboard-body">
    <!-- Top Header Bar -->
    <header class="dashboard-header">
        <div class="header-left">
            <button class="menu-toggle-btn">
                <i class="bi bi-list"></i>
            </button>
            <div class="logo">
                <span class="logo-q">Q</span>
                <span class="logo-admin"
                    style="font-size: 1.25rem; font-weight: 600; color: #ffffff; margin-left: 0.5rem;">Admin</span>
            </div>
        </div>
        <div class="header-center">
            <div class="search-container">
                <i class="bi bi-search"></i>
                <input type="text" class="search-input" placeholder="Search admin panel...">
            </div>
        </div>
        <div class="header-right">
            <button class="btn-create">
                <i class="bi bi-plus-lg"></i>
            </button>
            <a href="/quizyall/backend/auth/logout.php" class="btn-logout" style="margin-right: 1rem; padding: 0.5rem 1rem; background: #ef4444; color: white; border: none; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 600; transition: background 0.2s;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
            <div class="profile-icon-wrapper">
                <div class="profile-icon" id="profileIcon">
                    <img src="<?php echo htmlspecialchars($profile_picture_navbar); ?>" 
                         alt="Profile" 
                         class="profile-img"
                         style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                </div>
                <!-- Profile Dropdown Menu -->
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-user-info">
                        <img src="<?php echo htmlspecialchars($profile_picture_navbar); ?>" 
                             alt="Profile"
                             class="dropdown-avatar"
                             style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;">
                        <div class="dropdown-user-details">
                            <div class="dropdown-username"><?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin'); ?></div>
                            <div class="dropdown-email"><?php echo htmlspecialchars(isset($_SESSION['email']) ? $_SESSION['email'] : ''); ?></div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-menu-items">
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-gear"></i>
                            <span>Settings</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-bell"></i>
                            <span>Notifications</span>
                        </a>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-menu-items">
                        <a href="../../admin/pages/dashboard.php" class="dropdown-item no-icon">Exit Admin</a>
                        <a href="/quizyall/backend/auth/logout.php" class="dropdown-item no-icon" style="color: #ef4444;">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Log out</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>