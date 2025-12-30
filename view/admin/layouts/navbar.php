<?php
// Get user profile picture from database
$profile_picture_navbar = '/quizyall/assets/website/image/111.f9dd73353feb908.jpg'; // Default

if (isset($_SESSION['user_id'])) {
    require_once '../../../backend/database/conn.php';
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
            </div>
        </div>
        <div class="header-center">
            <div class="search-container">
                <i class="bi bi-search"></i>
                <input type="text" style="width: 700px;" class="search-input" placeholder="Find it faster with a search"
                    data-i18n-placeholder="searchPlaceholder">
            </div>
        </div>
        <div class="header-right">
            <div class="create-dropdown-wrapper">
                <button class="btn-create" type="button" id="createDropdownBtn" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="bi bi-plus-lg"></i>
                </button>
                <ul class="create-dropdown-menu dropdown-menu" aria-labelledby="createDropdownBtn">
                    <li>
                        <a class="create-dropdown-item dropdown-item" href="flashcards.php">
                            <i class="bi bi-card-text"></i>
                            <span>Flashcard set</span>
                        </a>
                    </li>
                    <li>
                        <a class="create-dropdown-item dropdown-item" href="#"
                            onclick="showNewFolderModal(event); return false;">
                            <i class="bi bi-folder"></i>
                            <span>Folder</span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="profile-icon-wrapper">
                <div class="profile-icon" id="profileIcon">
                    <img src="<?php echo htmlspecialchars($profile_picture_navbar); ?>" alt="Profile" class="profile-img">
                </div>
                <!-- Profile Dropdown Menu -->
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-user-info">
                        <img src="<?php echo htmlspecialchars($profile_picture_navbar); ?>" alt="Profile"
                            class="dropdown-avatar">
                        <div class="dropdown-user-details">
                            <div class="dropdown-username"><?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'User'); ?></div>
                            <div class="dropdown-email"><?php echo htmlspecialchars(isset($_SESSION['email']) ? $_SESSION['email'] : ''); ?></div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-menu-items">
                        <a href="achievements.php" class="dropdown-item active">
                            <i class="bi bi-trophy"></i>
                            <span data-i18n="achievements">Achievements</span>
                        </a>
                        <a href="settings.php" class="dropdown-item">
                            <i class="bi bi-gear"></i>
                            <span data-i18n="settings">Settings</span>
                        </a>
                        <a href="#" class="dropdown-item">
                            <i class="bi bi-sun"></i>
                            <span data-i18n="lightMode">Light mode</span>
                        </a>

                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-menu-items">
                        <a href="/quizyall/backend/auth/logout.php" class="dropdown-item no-icon" data-i18n="logOut">Log out</a>

                    </div>


                </div>
            </div>
        </div>
    </header>