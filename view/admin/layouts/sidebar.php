<div class="dashboard-container">
    <!-- Left Sidebar -->
    <aside class="dashboard-sidebar">
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item active" id="homeNavItem" onclick="showHomePage(event); return false;">
                <i class="bi bi-house-door"></i>
                <span data-i18n="home">Home</span>
            </a>
            <a href="library.php" class="nav-item">
                <i class="bi bi-folder"></i>
                <span data-i18n="yourLibrary">Your library</span>
            </a>
            <a href="notifications.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'notifications.php') ? 'active' : ''; ?>" style="position: relative;">
                <i class="bi bi-bell"></i>
                <span data-i18n="notifications">Notifications</span>
                <span id="notificationBadge" style="display: none; position: absolute; top: 0.25rem; right: 0.25rem; background: #ef4444; color: white; border-radius: 50%; min-width: 1.25rem; height: 1.25rem; font-size: 0.7rem; align-items: center; justify-content: center; font-weight: 600; padding: 0 0.375rem; line-height: 1.25rem;"></span>
            </a>
            <a href="#" class="nav-item" id="favoritesNavItem" onclick="showFavoritesPage(event); return false;">
                <i class="bi bi-star"></i>
                <span>Favorites</span>
            </a>
            <hr class="sidebar-divider">
            <div class="nav-section-title" data-i18n="yourFolders">Your folders</div>
            <div id="foldersList">
                <!-- Folders will be loaded here -->
            </div>
            <a href="#" class="nav-item" onclick="showNewFolderModal(event)">
                <i class="bi bi-plus-circle"></i>
                <span data-i18n="newFolder">New folder</span>
            </a>
            <hr class="sidebar-divider" id="startHereDivider">
            <div class="nav-section-title" data-i18n="startHere" id="startHereTitle">Start here</div>
            <a href="flashcards.php" class="nav-item" id="flashcardsNavItem">
                <i class="bi bi-card-text"></i>
                <span data-i18n="flashcards">Flashcards</span>
            </a>
            <a href="expert-solutions.php" class="nav-item" id="expertSolutionsNavItem">
                <i class="bi bi-book"></i>
                <span data-i18n="expertSolutions">Expert Solutions</span>
            </a>
            <hr class="sidebar-divider" id="teacherToolsDivider" style="display: none;">
            <div class="nav-section-title" id="teacherToolsTitle" style="display: none;">Teacher tools</div>
            <a href="assign-activity.php" class="nav-item" id="assignActivityNavItem" style="display: none;">
                <i class="bi bi-clock"></i>
                <span>Assign activity</span>
            </a>
        </nav>
        
        <!-- Sidebar Advertisement -->
        <?php
        if (!function_exists('displayAdvertisement')) {
            require_once '../includes/get_advertisement.php';
        }
        // Display sidebar ad with custom wrapper for sidebar styling
        $sidebar_ad = getAdvertisement('sidebar_ad');
        if ($sidebar_ad && isset($sidebar_ad['image_path']) && !empty($sidebar_ad['image_path'])) {
            $image_path = $sidebar_ad['image_path'];
            // Fix path - ensure it starts with /quizyall/
            if (!preg_match('/^\/quizyall\//', $image_path) && !preg_match('/^https?:\/\//', $image_path)) {
                $image_path = '/quizyall/' . ltrim($image_path, '/');
            }
            
            // Check if file exists using multiple path methods
            $relative_path = $sidebar_ad['image_path'];
            if (preg_match('/^\/quizyall\//', $relative_path)) {
                $relative_path = str_replace('/quizyall/', '', $relative_path);
            }
            
            // Try multiple path resolutions
            // Calculate project root: view/admin/layouts -> view/admin -> view -> root (need 4 dirname calls)
            $project_root = dirname(dirname(dirname(dirname(__FILE__)))); // view/admin/layouts -> view/admin -> view -> root
            $file_path_absolute = $project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative_path);
            $file_path_from_script = '../../../' . $relative_path;
            
            // Also try direct path from current directory
            $file_path_direct = __DIR__ . '/../../' . $relative_path;
            
            $file_exists = file_exists($file_path_absolute) || file_exists($file_path_from_script) || file_exists($file_path_direct);
            
            echo '<div class="advertisement-sidebar">';
            echo '<div class="advertisement-banner">';
            echo '<div class="ad-content">';
            echo '<span class="ad-label">Advertisement</span>';
            
            if (!empty($sidebar_ad['link_url'])) {
                echo '<a href="' . htmlspecialchars($sidebar_ad['link_url']) . '" target="_blank" rel="noopener noreferrer" onclick="trackAdClick(' . intval($sidebar_ad['id']) . '); return true;">';
            }
            
            // Always try to display the image - browser will handle 404
            echo '<img src="' . htmlspecialchars($image_path) . '" alt="' . htmlspecialchars($sidebar_ad['title']) . '" style="width: 100%; height: auto; border-radius: 6px; cursor: ' . (!empty($sidebar_ad['link_url']) ? 'pointer' : 'default') . '; display: block; object-fit: cover;" onerror="this.onerror=null; this.style.display=\'none\'; var placeholder = document.createElement(\'div\'); placeholder.className = \'ad-placeholder\'; placeholder.innerHTML = \'<i class=\\\'bi bi-image\\\'></i><p>' . htmlspecialchars($sidebar_ad['title']) . '</p><span class=\\\'ad-size\\\'>Image not found</span>\'; this.parentElement.appendChild(placeholder);" loading="lazy">';
            
            if (!empty($sidebar_ad['link_url'])) {
                echo '</a>';
            }
            
            echo '</div>';
            echo '</div>';
            echo '</div>';
        } else {
            // Show placeholder if no ad found
            echo '<div class="advertisement-sidebar">';
            echo '<div class="advertisement-banner">';
            echo '<div class="ad-content">';
            echo '<span class="ad-label">Advertisement</span>';
            echo '<div class="ad-placeholder">';
            echo '<i class="bi bi-image"></i>';
            echo '<p>300 x 250</p>';
            echo '<span class="ad-size">Square Ad</span>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        ?>
    </aside>

<script>
// Track ad clicks (if not already defined)
if (typeof trackAdClick === 'undefined') {
    function trackAdClick(adId) {
        fetch('/quizyall/backend/advertisements/track_click.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ ad_id: adId })
        }).catch(err => console.error('Error tracking click:', err));
    }
}
</script>