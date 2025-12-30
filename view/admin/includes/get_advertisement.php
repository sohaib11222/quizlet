<?php
/**
 * Get and display advertisement for a specific placement
 * Usage: include this file and call displayAdvertisement('placement_code')
 */

function getAdvertisement($placement_code) {
    if (empty($placement_code)) {
        return null;
    }
    
    // Check if user is logged in (ads only show for logged in users)
    if (!function_exists('isLoggedIn') || !isLoggedIn()) {
        return null;
    }
    
    // Get database connection - use global scope
    global $conn;
    
    // If connection doesn't exist, create it
    if (!isset($conn) || !$conn) {
        require_once '../../../backend/database/conn.php';
    }
    
    // Ensure $conn is available and valid
    if (!isset($conn) || !$conn) {
        return null;
    }
    
    try {
        // Check if tables exist
        $check_placements = "SHOW TABLES LIKE 'ad_placements'";
        $check_ads = "SHOW TABLES LIKE 'advertisements'";
        
        $placements_result = mysqli_query($conn, $check_placements);
        $ads_result = mysqli_query($conn, $check_ads);
        
        $placements_exist = ($placements_result && mysqli_num_rows($placements_result) > 0);
        $ads_exist = ($ads_result && mysqli_num_rows($ads_result) > 0);
        
        if (!$placements_exist || !$ads_exist) {
            return null;
        }
        
        // Get placement ID
        $placement_code_escaped = mysqli_real_escape_string($conn, $placement_code);
        $placement_sql = "SELECT id, width, height FROM ad_placements WHERE code = '$placement_code_escaped'";
        $placement_result = mysqli_query($conn, $placement_sql);
        
        if (!$placement_result || mysqli_num_rows($placement_result) == 0) {
            return null;
        }
        
        $placement = mysqli_fetch_assoc($placement_result);
        $placement_id = $placement['id'];
        
        // Get active ad for this placement
        $today = date('Y-m-d');
        $ad_sql = "SELECT * FROM advertisements 
                   WHERE placement_id = '$placement_id' 
                   AND is_active = 1
                   AND (start_date IS NULL OR start_date <= '$today')
                   AND (end_date IS NULL OR end_date >= '$today')
                   ORDER BY created_at DESC
                   LIMIT 1";
        
        $ad_result = mysqli_query($conn, $ad_sql);
        
        if ($ad_result && mysqli_num_rows($ad_result) > 0) {
            $ad = mysqli_fetch_assoc($ad_result);
            
            // Increment impressions (non-blocking)
            $ad_id = $ad['id'];
            $update_impressions = "UPDATE advertisements SET impressions = impressions + 1 WHERE id = '$ad_id'";
            @mysqli_query($conn, $update_impressions);
            
            // Ensure image_path is not empty
            if (empty($ad['image_path'])) {
                return null;
            }
            
            return [
                'id' => intval($ad['id']),
                'title' => $ad['title'],
                'image_path' => trim($ad['image_path']), // Trim any whitespace
                'link_url' => !empty($ad['link_url']) ? $ad['link_url'] : null,
                'width' => intval($placement['width']),
                'height' => intval($placement['height'])
            ];
        }
        
        return null;
    } catch (Exception $e) {
        return null;
    }
}

function displayAdvertisement($placement_code) {
    $ad = getAdvertisement($placement_code);
    
    if ($ad && isset($ad['image_path']) && !empty($ad['image_path'])) {
        $image_path = $ad['image_path'];
        
        // Fix path - ensure it starts with /quizyall/
        // Path from DB: assets/uploads/advertisements/filename.jpg
        // Should become: /quizyall/assets/uploads/advertisements/filename.jpg
        if (!preg_match('/^\/quizyall\//', $image_path) && !preg_match('/^https?:\/\//', $image_path)) {
            $image_path = '/quizyall/' . ltrim($image_path, '/');
        }
        
        echo '<section class="advertisement-section">';
        echo '<div class="advertisement-container">';
        echo '<div class="advertisement-banner advertisement-horizontal">';
        echo '<div class="ad-content">';
        echo '<span class="ad-label">Advertisement</span>';
        
        if (!empty($ad['link_url'])) {
            echo '<a href="' . htmlspecialchars($ad['link_url']) . '" target="_blank" rel="noopener noreferrer" onclick="trackAdClick(' . intval($ad['id']) . '); return true;">';
        }
        
        // Verify file exists on server
        // Get the relative path from DB (e.g., "assets/uploads/advertisements/filename.jpg")
        $relative_path = $ad['image_path'];
        if (preg_match('/^\/quizyall\//', $relative_path)) {
            $relative_path = str_replace('/quizyall/', '', $relative_path);
        }
        
        // Check file exists using multiple path methods
        $project_root = dirname(dirname(dirname(dirname(__FILE__)))); // view/admin/includes -> view/admin -> view -> root
        $file_path_absolute = $project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative_path);
        $file_path_from_script = '../../../' . $relative_path;
        
        $file_exists = file_exists($file_path_absolute) || file_exists($file_path_from_script);
        
        // Always try to display the image - browser will handle 404 gracefully
        // The file exists check might fail due to path issues, but the browser can load it via HTTP
        echo '<img src="' . htmlspecialchars($image_path) . '" alt="' . htmlspecialchars($ad['title']) . '" style="width: 100%; height: auto; border-radius: 6px; cursor: ' . (!empty($ad['link_url']) ? 'pointer' : 'default') . '; display: block; object-fit: cover;" onerror="this.onerror=null; this.style.display=\'none\'; var errorDiv = document.createElement(\'div\'); errorDiv.style.cssText = \'padding: 2rem; text-align: center; color: #8b8b9f; background: #1e293b; border-radius: 6px; min-height: 90px; display: flex; flex-direction: column; align-items: center; justify-content: center;\'; errorDiv.innerHTML = \'<i class=\\\'bi bi-image\\\' style=\\\'font-size: 2rem; margin-bottom: 0.5rem;\\\'></i><p style=\\\'margin: 0; font-size: 0.875rem;\\\'>' . htmlspecialchars($ad['title']) . '</p><small style=\\\'color: #64748b; font-size: 0.75rem;\\\'>Image not found</small>\'; this.parentElement.appendChild(errorDiv);" loading="lazy">';
        
        if (!empty($ad['link_url'])) {
            echo '</a>';
        }
        
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</section>';
    } else {
        // Show placeholder if no ad found for this placement
        echo '<!-- No ad found for placement: ' . htmlspecialchars($placement_code) . ' -->';
        echo '<section class="advertisement-section">';
        echo '<div class="advertisement-container">';
        echo '<div class="advertisement-banner advertisement-horizontal">';
        echo '<div class="ad-content">';
        echo '<span class="ad-label">Advertisement</span>';
        echo '<div class="ad-placeholder">';
        echo '<i class="bi bi-image"></i>';
        echo '<p>728 x 90</p>';
        echo '<span class="ad-size">Banner Ad</span>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</section>';
    }
}
?>

<script>
// Track ad clicks
function trackAdClick(adId) {
    fetch('/quizyall/backend/advertisements/track_click.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ ad_id: adId })
    }).catch(err => console.error('Error tracking click:', err));
}
</script>

