<?php
session_start();
require_once '../database/conn.php';
require_once '../sessions/session.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$period = isset($_GET['period']) ? $_GET['period'] : '30'; // days
$valid_periods = ['7', '30', '90', '365'];
if (!in_array($period, $valid_periods)) {
    $period = '30';
}

try {
    // Calculate date range
    $end_date = date('Y-m-d H:i:s');
    $start_date = date('Y-m-d H:i:s', strtotime("-{$period} days"));
    $previous_start_date = date('Y-m-d H:i:s', strtotime("-" . ($period * 2) . " days"));
    $previous_end_date = $start_date;
    
    // Total Users
    $total_users_query = "SELECT COUNT(*) as total FROM users";
    $total_users_result = mysqli_query($conn, $total_users_query);
    $total_users = 0;
    if ($total_users_result && $row = mysqli_fetch_assoc($total_users_result)) {
        $total_users = intval($row['total']);
    }
    
    // Users in current period
    $current_users_query = "SELECT COUNT(*) as total FROM users WHERE created_at >= '$start_date' AND created_at <= '$end_date'";
    $current_users_result = mysqli_query($conn, $current_users_query);
    $current_users = 0;
    if ($current_users_result && $row = mysqli_fetch_assoc($current_users_result)) {
        $current_users = intval($row['total']);
    }
    
    // Users in previous period
    $previous_users_query = "SELECT COUNT(*) as total FROM users WHERE created_at >= '$previous_start_date' AND created_at < '$previous_end_date'";
    $previous_users_result = mysqli_query($conn, $previous_users_query);
    $previous_users = 0;
    if ($previous_users_result && $row = mysqli_fetch_assoc($previous_users_result)) {
        $previous_users = intval($row['total']);
    }
    
    // Calculate user growth percentage
    $user_growth = 0;
    if ($previous_users > 0) {
        $user_growth = round((($current_users - $previous_users) / $previous_users) * 100, 1);
    } elseif ($current_users > 0) {
        $user_growth = 100;
    }
    
    // Total Study Sets (Flashcard Sets)
    $total_sets_query = "SELECT COUNT(*) as total FROM flashcard_sets";
    $total_sets_result = mysqli_query($conn, $total_sets_query);
    $total_sets = 0;
    if ($total_sets_result && $row = mysqli_fetch_assoc($total_sets_result)) {
        $total_sets = intval($row['total']);
    }
    
    // Sets in current period
    $current_sets_query = "SELECT COUNT(*) as total FROM flashcard_sets WHERE created_at >= '$start_date' AND created_at <= '$end_date'";
    $current_sets_result = mysqli_query($conn, $current_sets_query);
    $current_sets = 0;
    if ($current_sets_result && $row = mysqli_fetch_assoc($current_sets_result)) {
        $current_sets = intval($row['total']);
    }
    
    // Sets in previous period
    $previous_sets_query = "SELECT COUNT(*) as total FROM flashcard_sets WHERE created_at >= '$previous_start_date' AND created_at < '$previous_end_date'";
    $previous_sets_result = mysqli_query($conn, $previous_sets_query);
    $previous_sets = 0;
    if ($previous_sets_result && $row = mysqli_fetch_assoc($previous_sets_result)) {
        $previous_sets = intval($row['total']);
    }
    
    // Calculate sets growth percentage
    $sets_growth = 0;
    if ($previous_sets > 0) {
        $sets_growth = round((($current_sets - $previous_sets) / $previous_sets) * 100, 1);
    } elseif ($current_sets > 0) {
        $sets_growth = 100;
    }
    
    // Active Sessions (approximate - using flashcard views or recent activity)
    // For now, we'll use users who have created sets or flashcards in the period
    $active_sessions_query = "SELECT COUNT(DISTINCT user_id) as total 
                             FROM (
                                 SELECT user_id FROM flashcard_sets WHERE created_at >= '$start_date' AND created_at <= '$end_date'
                                 UNION
                                 SELECT fs.user_id FROM flashcards f
                                 INNER JOIN flashcard_sets fs ON f.set_id = fs.id
                                 WHERE f.created_at >= '$start_date' AND f.created_at <= '$end_date'
                             ) as activity";
    $active_sessions_result = mysqli_query($conn, $active_sessions_query);
    $active_sessions = 0;
    if ($active_sessions_result && $row = mysqli_fetch_assoc($active_sessions_result)) {
        $active_sessions = intval($row['total']);
    }
    
    // Previous period active sessions
    $previous_sessions_query = "SELECT COUNT(DISTINCT user_id) as total 
                                FROM (
                                    SELECT user_id FROM flashcard_sets WHERE created_at >= '$previous_start_date' AND created_at < '$previous_end_date'
                                    UNION
                                    SELECT fs.user_id FROM flashcards f
                                    INNER JOIN flashcard_sets fs ON f.set_id = fs.id
                                    WHERE f.created_at >= '$previous_start_date' AND f.created_at < '$previous_end_date'
                                ) as activity";
    $previous_sessions_result = mysqli_query($conn, $previous_sessions_query);
    $previous_sessions = 0;
    if ($previous_sessions_result && $row = mysqli_fetch_assoc($previous_sessions_result)) {
        $previous_sessions = intval($row['total']);
    }
    
    // Calculate sessions growth
    $sessions_growth = 0;
    if ($previous_sessions > 0) {
        $sessions_growth = round((($active_sessions - $previous_sessions) / $previous_sessions) * 100, 1);
    } elseif ($active_sessions > 0) {
        $sessions_growth = 100;
    }
    
    // User Retention (users who logged in in both periods)
    $retention_query = "SELECT 
                        COUNT(DISTINCT u1.id) as retained,
                        COUNT(DISTINCT u2.id) as total_previous
                        FROM users u1
                        INNER JOIN flashcard_sets fs1 ON u1.id = fs1.user_id
                        LEFT JOIN users u2 ON u2.id IN (
                            SELECT DISTINCT user_id FROM flashcard_sets 
                            WHERE created_at >= '$previous_start_date' AND created_at < '$previous_end_date'
                        )
                        WHERE fs1.created_at >= '$start_date' AND fs1.created_at <= '$end_date'
                        AND u2.id IS NOT NULL";
    
    // Simplified retention calculation
    $retention_percentage = 0;
    if ($previous_sessions > 0) {
        $retention_percentage = round(($active_sessions / $previous_sessions) * 100, 1);
    }
    
    // User Growth Chart Data (monthly for last 8 months)
    $user_growth_data = [];
    $months = [];
    for ($i = 7; $i >= 0; $i--) {
        $month_start = date('Y-m-01', strtotime("-$i months"));
        $month_end = date('Y-m-t 23:59:59', strtotime("-$i months"));
        $month_name = date('M', strtotime("-$i months"));
        
        $month_users_query = "SELECT COUNT(*) as total FROM users WHERE created_at >= '$month_start' AND created_at <= '$month_end'";
        $month_users_result = mysqli_query($conn, $month_users_query);
        $month_users = 0;
        if ($month_users_result && $row = mysqli_fetch_assoc($month_users_result)) {
            $month_users = intval($row['total']);
        }
        
        $user_growth_data[] = $month_users;
        $months[] = $month_name;
    }
    
    // Study Set Activity Chart Data (monthly)
    $set_activity_data = [];
    for ($i = 7; $i >= 0; $i--) {
        $month_start = date('Y-m-01', strtotime("-$i months"));
        $month_end = date('Y-m-t 23:59:59', strtotime("-$i months"));
        
        $month_sets_query = "SELECT COUNT(*) as total FROM flashcard_sets WHERE created_at >= '$month_start' AND created_at <= '$month_end'";
        $month_sets_result = mysqli_query($conn, $month_sets_query);
        $month_sets = 0;
        if ($month_sets_result && $row = mysqli_fetch_assoc($month_sets_result)) {
            $month_sets = intval($row['total']);
        }
        
        $set_activity_data[] = $month_sets;
    }
    
    echo json_encode([
        'success' => true,
        'stats' => [
            'total_users' => $total_users,
            'user_growth' => $user_growth,
            'total_sets' => $total_sets,
            'sets_growth' => $sets_growth,
            'active_sessions' => $active_sessions,
            'sessions_growth' => $sessions_growth,
            'retention_percentage' => $retention_percentage
        ],
        'charts' => [
            'user_growth' => [
                'labels' => $months,
                'data' => $user_growth_data
            ],
            'set_activity' => [
                'labels' => $months,
                'data' => $set_activity_data
            ]
        ],
        'period' => $period
    ]);
    
} catch (Exception $e) {
    error_log("Error in get_statistics.php: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

mysqli_close($conn);
?>

