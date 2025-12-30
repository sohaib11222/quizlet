<?php
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
requireAdmin();

// Fetch current limits from database
$current_limits = [
    'student' => ['max_sets' => 30, 'max_folders' => 10],
    'admin' => ['max_sets' => 100, 'max_folders' => 50]
];

// Check if user_limits table exists
$check_table = "SHOW TABLES LIKE 'user_limits'";
$table_result = mysqli_query($conn, $check_table);

if ($table_result && mysqli_num_rows($table_result) > 0) {
    $sql = "SELECT * FROM user_limits";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $role = $row['role'];
            $current_limits[$role] = [
                'max_sets' => intval($row['max_sets']),
                'max_folders' => intval($row['max_folders'])
            ];
        }
    }
}

// Fetch statistics
$total_sets = 0;
$total_folders = 0;
$total_users = 0;

$stats_sql = "SELECT COUNT(*) as total FROM flashcard_sets";
$stats_result = mysqli_query($conn, $stats_sql);
if ($stats_result) {
    $row = mysqli_fetch_assoc($stats_result);
    $total_sets = intval($row['total']);
}

$folders_check = "SHOW TABLES LIKE 'folders'";
$folders_table_result = mysqli_query($conn, $folders_check);
if ($folders_table_result && mysqli_num_rows($folders_table_result) > 0) {
    $folders_sql = "SELECT COUNT(*) as total FROM folders";
    $folders_result = mysqli_query($conn, $folders_sql);
    if ($folders_result) {
        $row = mysqli_fetch_assoc($folders_result);
        $total_folders = intval($row['total']);
    }
}

$users_sql = "SELECT COUNT(*) as total FROM users";
$users_result = mysqli_query($conn, $users_sql);
if ($users_result) {
    $row = mysqli_fetch_assoc($users_result);
    $total_users = intval($row['total']);
    if ($total_users > 0) {
        $avg_sets = round($total_sets / $total_users, 1);
        $avg_folders = round($total_folders / $total_users, 1);
    }
}

include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="admin-content">
                <h1 class="admin-page-title">User Limits Settings</h1>
                <p class="admin-page-description">Configure the maximum number of sets and folders that users can create.</p>

                <!-- Default User Limits Section -->
                <div class="admin-section">
                    <h2 class="admin-section-title">Default User Limits</h2>
                    <div class="admin-settings-form">
                        <div class="admin-setting-item">
                            <div class="setting-label-group">
                                <label class="setting-label">Maximum Study Sets</label>
                                <span class="setting-description">Maximum number of flashcard sets a user can create</span>
                            </div>
                            <div class="setting-input-group">
                                <input type="number" class="admin-limit-input" id="setsLimit" value="<?php echo $current_limits['student']['max_sets']; ?>" min="1" max="1000" onchange="document.getElementById('studentSetsLimit').value = this.value;">
                                <span class="setting-unit">sets</span>
                            </div>
                        </div>

                        <div class="admin-setting-item">
                            <div class="setting-label-group">
                                <label class="setting-label">Maximum Folders</label>
                                <span class="setting-description">Maximum number of folders a user can create</span>
                            </div>
                            <div class="setting-input-group">
                                <input type="number" class="admin-limit-input" id="foldersLimit" value="<?php echo $current_limits['student']['max_folders']; ?>" min="1" max="500" onchange="document.getElementById('studentFoldersLimit').value = this.value;">
                                <span class="setting-unit">folders</span>
                            </div>
                        </div>

                        <div class="admin-setting-actions">
                            <button class="btn-admin-save" onclick="saveUserLimits()">
                                <i class="bi bi-check-circle"></i>
                                Save Changes
                            </button>
                            <button class="btn-admin-reset" onclick="resetUserLimits()">
                                <i class="bi bi-arrow-counterclockwise"></i>
                                Reset to Defaults
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Account Type Specific Limits -->
                <div class="admin-section">
                    <h2 class="admin-section-title">Account Type Specific Limits</h2>
                    
                    <!-- Student Limits -->
                    <div class="account-type-limits">
                        <div class="account-type-title">
                            <i class="bi bi-person"></i>
                            <span>Student Account Limits</span>
                        </div>
                        <div class="admin-settings-form">
                            <div class="admin-setting-item">
                                <div class="setting-label-group">
                                    <label class="setting-label">Maximum Study Sets</label>
                                </div>
                                <div class="setting-input-group">
                                    <input type="number" class="admin-limit-input" id="studentSetsLimit" value="<?php echo $current_limits['student']['max_sets']; ?>" min="1" max="500" onchange="document.getElementById('setsLimit').value = this.value;">
                                    <span class="setting-unit">sets</span>
                                </div>
                            </div>
                            <div class="admin-setting-item">
                                <div class="setting-label-group">
                                    <label class="setting-label">Maximum Folders</label>
                                </div>
                                <div class="setting-input-group">
                                    <input type="number" class="admin-limit-input" id="studentFoldersLimit" value="<?php echo $current_limits['student']['max_folders']; ?>" min="1" max="200" onchange="document.getElementById('foldersLimit').value = this.value;">
                                    <span class="setting-unit">folders</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Teacher Limits -->
                    <div class="account-type-limits" style="margin-top: 1.5rem;">
                        <div class="account-type-title">
                            <i class="bi bi-person-badge"></i>
                            <span>Teacher Account Limits</span>
                        </div>
                        <div class="admin-settings-form">
                            <div class="admin-setting-item">
                                <div class="setting-label-group">
                                    <label class="setting-label">Maximum Study Sets</label>
                                </div>
                                <div class="setting-input-group">
                                    <input type="number" class="admin-limit-input" id="teacherSetsLimit" value="<?php echo $current_limits['admin']['max_sets']; ?>" min="1" max="2000">
                                    <span class="setting-unit">sets</span>
                                </div>
                            </div>
                            <div class="admin-setting-item">
                                <div class="setting-label-group">
                                    <label class="setting-label">Maximum Folders</label>
                                </div>
                                <div class="setting-input-group">
                                    <input type="number" class="admin-limit-input" id="teacherFoldersLimit" value="<?php echo $current_limits['admin']['max_folders']; ?>" min="1" max="500">
                                    <span class="setting-unit">folders</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Current Statistics -->
                <div class="admin-section">
                    <h2 class="admin-section-title">Current Usage Statistics</h2>
                    <div class="admin-stats-grid">
                        <div class="admin-stat-card">
                            <div class="stat-icon" style="background: #3b82f6;">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo number_format($total_sets); ?></div>
                                <div class="stat-label">Total Sets Created</div>
                                <div class="stat-change">Average: <?php echo isset($avg_sets) ? number_format($avg_sets, 1) : '0'; ?> sets/user</div>
                            </div>
                        </div>
                        <div class="admin-stat-card">
                            <div class="stat-icon" style="background: #10b981;">
                                <i class="bi bi-folder"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo number_format($total_folders); ?></div>
                                <div class="stat-label">Total Folders Created</div>
                                <div class="stat-change">Average: <?php echo isset($avg_folders) ? number_format($avg_folders, 1) : '0'; ?> folders/user</div>
                            </div>
                        </div>
                        <div class="admin-stat-card">
                            <div class="stat-icon" style="background: #f59e0b;">
                                <i class="bi bi-people"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value"><?php echo number_format($total_users); ?></div>
                                <div class="stat-label">Total Users</div>
                                <div class="stat-change">Active accounts</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

<?php include "../layouts/script.php"; ?>
    <script>
        // Load current limits on page load
        async function loadUserLimits() {
            try {
                const response = await fetch('/quizyall/backend/user-limits/get_limits.php');
                const data = await response.json();
                
                if (data.success && data.limits) {
                    // Update form fields with loaded values
                    if (data.limits.student) {
                        document.getElementById('studentSetsLimit').value = data.limits.student.max_sets || 30;
                        document.getElementById('studentFoldersLimit').value = data.limits.student.max_folders || 10;
                    }
                    
                    if (data.limits.admin) {
                        document.getElementById('teacherSetsLimit').value = data.limits.admin.max_sets || 100;
                        document.getElementById('teacherFoldersLimit').value = data.limits.admin.max_folders || 50;
                    }
                }
            } catch (error) {
                console.error('Error loading user limits:', error);
            }
        }
        
        // Save user limits
        async function saveUserLimits() {
            // Use student section values (they sync with default section)
            const studentSets = parseInt(document.getElementById('studentSetsLimit').value) || 30;
            const studentFolders = parseInt(document.getElementById('studentFoldersLimit').value) || 10;
            const teacherSets = parseInt(document.getElementById('teacherSetsLimit').value) || 100;
            const teacherFolders = parseInt(document.getElementById('teacherFoldersLimit').value) || 50;
            
            const saveBtn = document.querySelector('.btn-admin-save');
            const originalText = saveBtn.innerHTML;
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
            
            try {
                const response = await fetch('/quizyall/backend/user-limits/save_limits.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        student_sets: studentSets,
                        student_folders: studentFolders,
                        admin_sets: teacherSets,
                        admin_folders: teacherFolders
                    })
                });
                
                // Check if response is OK
                if (!response.ok) {
                    throw new Error('Server returned error: ' + response.status);
                }
                
                // Get response text first to check if it's JSON
                const responseText = await response.text();
                
                // Check if response starts with HTML (error page)
                if (responseText.trim().startsWith('<!DOCTYPE') || responseText.trim().startsWith('<html')) {
                    throw new Error('Server returned HTML instead of JSON. This usually means a PHP error occurred. Check the server logs.');
                }
                
                // Try to parse as JSON
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (parseError) {
                    console.error('Response text:', responseText);
                    throw new Error('Invalid JSON response from server: ' + parseError.message);
                }
                
                if (data.success) {
                    alert('User limits saved successfully!');
                } else {
                    alert('Failed to save limits: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                alert('Error saving limits: ' + error.message);
                console.error('Error:', error);
            } finally {
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalText;
            }
        }
        
        // Reset to defaults
        function resetUserLimits() {
            if (confirm('Are you sure you want to reset all limits to default values?')) {
                document.getElementById('studentSetsLimit').value = 30;
                document.getElementById('studentFoldersLimit').value = 10;
                document.getElementById('teacherSetsLimit').value = 100;
                document.getElementById('teacherFoldersLimit').value = 50;
                
                // Also update default section
                document.getElementById('setsLimit').value = 30;
                document.getElementById('foldersLimit').value = 10;
            }
        }
        
        // Make functions globally available
        window.saveUserLimits = saveUserLimits;
        window.resetUserLimits = resetUserLimits;
        
        // Load limits on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadUserLimits();
        });
    </script>
</body>

</html>

