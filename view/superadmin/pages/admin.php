<?php 
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
requireAdmin(); // Only admins can access superadmin admin page

// Fetch real statistics from database
$total_sets = 0;
$pending_approvals = 0;
$total_users = 0;
$total_categories = 0;
$recent_activities = [];

// Check if status column exists
$check_status = "SHOW COLUMNS FROM flashcard_sets LIKE 'status'";
$status_result = mysqli_query($conn, $check_status);
$has_status = ($status_result && mysqli_num_rows($status_result) > 0);

// Get total study sets
$total_sets_query = "SELECT COUNT(*) as total FROM flashcard_sets";
$total_sets_result = mysqli_query($conn, $total_sets_query);
if ($total_sets_result) {
    $row = mysqli_fetch_assoc($total_sets_result);
    $total_sets = intval($row['total']);
}

// Get pending approvals
if ($has_status) {
    $pending_query = "SELECT COUNT(*) as total FROM flashcard_sets WHERE status = 'pending'";
    $pending_result = mysqli_query($conn, $pending_query);
    if ($pending_result) {
        $row = mysqli_fetch_assoc($pending_result);
        $pending_approvals = intval($row['total']);
    }
}

// Get total users
$users_query = "SELECT COUNT(*) as total FROM users";
$users_result = mysqli_query($conn, $users_query);
if ($users_result) {
    $row = mysqli_fetch_assoc($users_result);
    $total_users = intval($row['total']);
}

// Get total categories
$categories_query = "SELECT COUNT(*) as total FROM categories";
$categories_result = mysqli_query($conn, $categories_query);
if ($categories_result) {
    $row = mysqli_fetch_assoc($categories_result);
    $total_categories = intval($row['total']);
}

// Calculate percentage changes (comparing this month vs last month)
$current_month_start = date('Y-m-01');
$last_month_start = date('Y-m-01', strtotime('-1 month'));
$last_month_end = date('Y-m-t', strtotime('-1 month'));

// Study sets change
$current_month_sets = 0;
$last_month_sets = 0;
$sets_change_query = "SELECT 
    SUM(CASE WHEN created_at >= '$current_month_start' THEN 1 ELSE 0 END) as current_month,
    SUM(CASE WHEN created_at >= '$last_month_start' AND created_at < '$current_month_start' THEN 1 ELSE 0 END) as last_month
    FROM flashcard_sets";
$sets_change_result = mysqli_query($conn, $sets_change_query);
if ($sets_change_result) {
    $row = mysqli_fetch_assoc($sets_change_result);
    $current_month_sets = intval($row['current_month']);
    $last_month_sets = intval($row['last_month']);
}
$sets_change_percent = $last_month_sets > 0 ? round((($current_month_sets - $last_month_sets) / $last_month_sets) * 100) : 0;

// Pending approvals change
$pending_change_percent = 0;
if ($has_status) {
    $pending_change_query = "SELECT 
        SUM(CASE WHEN created_at >= '$current_month_start' AND status = 'pending' THEN 1 ELSE 0 END) as current_month,
        SUM(CASE WHEN created_at >= '$last_month_start' AND created_at < '$current_month_start' AND status = 'pending' THEN 1 ELSE 0 END) as last_month
        FROM flashcard_sets";
    $pending_change_result = mysqli_query($conn, $pending_change_query);
    if ($pending_change_result) {
        $row = mysqli_fetch_assoc($pending_change_result);
        $current_pending = intval($row['current_month']);
        $last_pending = intval($row['last_month']);
        $pending_change_percent = $last_pending > 0 ? round((($current_pending - $last_pending) / $last_pending) * 100) : 0;
    }
}

// Fetch recent activities
// 1. Recent user registrations
$recent_users_query = "SELECT username, created_at FROM users ORDER BY created_at DESC LIMIT 5";
$recent_users_result = mysqli_query($conn, $recent_users_query);
if ($recent_users_result) {
    while ($row = mysqli_fetch_assoc($recent_users_result)) {
        $recent_activities[] = [
            'type' => 'user_registered',
            'icon' => 'bi-person-plus',
            'icon_bg' => '#3b82f6',
            'text' => 'New user <strong>' . htmlspecialchars($row['username']) . '</strong> registered',
            'time' => $row['created_at']
        ];
    }
}

// 2. Recent study set approvals
if ($has_status) {
    $recent_approvals_query = "SELECT fs.title, fs.updated_at 
                               FROM flashcard_sets fs 
                               WHERE fs.status = 'approved' 
                               ORDER BY fs.updated_at DESC 
                               LIMIT 5";
    $recent_approvals_result = mysqli_query($conn, $recent_approvals_query);
    if ($recent_approvals_result) {
        while ($row = mysqli_fetch_assoc($recent_approvals_result)) {
            $recent_activities[] = [
                'type' => 'set_approved',
                'icon' => 'bi-check-circle',
                'icon_bg' => '#10b981',
                'text' => 'Study set <strong>"' . htmlspecialchars($row['title']) . '"</strong> approved',
                'time' => $row['updated_at']
            ];
        }
    }
}

// 3. Recent categories created
$recent_categories_query = "SELECT name, created_at FROM categories ORDER BY created_at DESC LIMIT 5";
$recent_categories_result = mysqli_query($conn, $recent_categories_query);
if ($recent_categories_result) {
    while ($row = mysqli_fetch_assoc($recent_categories_result)) {
        $recent_activities[] = [
            'type' => 'category_created',
            'icon' => 'bi-folder-plus',
            'icon_bg' => '#8b5cf6',
            'text' => 'New category <strong>"' . htmlspecialchars($row['name']) . '"</strong> created',
            'time' => $row['created_at']
        ];
    }
}

// Sort activities by time (most recent first)
usort($recent_activities, function($a, $b) {
    return strtotime($b['time']) - strtotime($a['time']);
});

// Limit to 10 most recent activities
$recent_activities = array_slice($recent_activities, 0, 10);

// Function to format time ago
function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return $diff . ' seconds ago';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
    } elseif ($diff < 2592000) {
        $days = floor($diff / 86400);
        return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
    } else {
        return date('M j, Y', $timestamp);
    }
}

include "../layouts/head.php"; 
?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="admin-content">
                <h1 class="admin-page-title">Dashboard Overview</h1>

                <!-- Stats Cards -->
                <div class="admin-stats-grid">
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #10b981;">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($total_sets); ?></div>
                            <div class="stat-label">Study Sets</div>
                            <div class="stat-change <?php echo $sets_change_percent >= 0 ? 'positive' : 'negative'; ?>">
                                <?php echo $sets_change_percent >= 0 ? '+' : ''; ?><?php echo $sets_change_percent; ?>% from last month
                            </div>
                        </div>
                    </div>
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #f59e0b;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($pending_approvals); ?></div>
                            <div class="stat-label">Pending Approvals</div>
                            <div class="stat-change <?php echo $pending_change_percent >= 0 ? 'positive' : 'negative'; ?>">
                                <?php echo $pending_change_percent >= 0 ? '+' : ''; ?><?php echo $pending_change_percent; ?>% from last month
                            </div>
                        </div>
                    </div>
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #ef4444;">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($total_users); ?></div>
                            <div class="stat-label">Total Users</div>
                            <div class="stat-change positive">Active users</div>
                        </div>
                    </div>
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #8b5cf6;">
                            <i class="bi bi-folder"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value"><?php echo number_format($total_categories); ?></div>
                            <div class="stat-label">Categories</div>
                            <div class="stat-change positive">Available categories</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="admin-section">
                    <h2 class="admin-section-title">Recent Activity</h2>
                    <div class="admin-activity-list">
                        <?php if (count($recent_activities) > 0): ?>
                            <?php foreach ($recent_activities as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: <?php echo $activity['icon_bg']; ?>;">
                                        <i class="bi <?php echo $activity['icon']; ?>"></i>
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-text"><?php echo $activity['text']; ?></div>
                                        <div class="activity-time"><?php echo timeAgo($activity['time']); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="activity-item">
                                <div class="activity-content">
                                    <div class="activity-text" style="color: #8b8b9f;">No recent activity</div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="admin-section">
                    <h2 class="admin-section-title">Quick Actions</h2>
                    <div class="admin-actions-grid">
                        <a href="/quizyall/user-management" class="admin-action-card">
                            <i class="bi bi-people"></i>
                            <span>Manage Users</span>
                        </a>
                        <a href="/quizyall/study-set-management" class="admin-action-card">
                            <i class="bi bi-journal-check"></i>
                            <span>Review Study Sets</span>
                        </a>
                        <a href="/quizyall/content-moderation" class="admin-action-card">
                            <i class="bi bi-shield-exclamation"></i>
                            <span>Moderate Content</span>
                        </a>
                        <a href="/quizyall/statistics-reports" class="admin-action-card">
                            <i class="bi bi-graph-up"></i>
                            <span>View Reports</span>
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

 <?php include "../layouts/script.php"; ?>