<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
require_once '../../../../backend/database/conn.php';

// Fetch all users from database
$users_query = mysqli_query($conn, "SELECT id, username, email, role, profile_picture, created_at FROM users ORDER BY created_at DESC");
$users = [];
if ($users_query) {
    while ($row = mysqli_fetch_assoc($users_query)) {
        $users[] = $row;
    }
}

// Function to get user initials
function getUserInitials($username) {
    $words = explode(' ', $username);
    if (count($words) >= 2) {
        return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
    }
    return strtoupper(substr($username, 0, 2));
}

// Function to format date
function formatDate($date) {
    return date('Y-m-d', strtotime($date));
}

include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>
   

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">User Management</h1>
                    <div class="admin-page-actions">
                        <input type="text" class="admin-search-input" placeholder="Search users...">
                        <a href="/quizyall/create-user" class="admin-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="bi bi-plus-lg"></i>
                            Add User
                        </a>
                    </div>
                </div>

                <!-- Success Messages -->
                <?php if (isset($_GET['created']) && $_GET['created'] == '1'): ?>
                    <div class="alert alert-success" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: 0.5rem; background-color: #10b981; color: white;">
                        User created successfully!
                    </div>
                <?php endif; ?>
                <?php if (isset($_GET['updated']) && $_GET['updated'] == '1'): ?>
                    <div class="alert alert-success" style="margin-bottom: 1.5rem; padding: 1rem; border-radius: 0.5rem; background-color: #10b981; color: white;">
                        User updated successfully!
                    </div>
                <?php endif; ?>

                <!-- Filters -->
                <div class="admin-filters">
                    <button class="admin-filter-btn active">All Users</button>
                    <button class="admin-filter-btn">Active</button>
                    <button class="admin-filter-btn">New Users</button>
                </div>

                <!-- Users Table -->
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Joined</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($users)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center; padding: 2rem;">
                                        <p>No users found in the database.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($users as $user): 
                                    $user_id = $user['id'];
                                    $username = htmlspecialchars($user['username']);
                                    $email = htmlspecialchars($user['email']);
                                    $role = $user['role'];
                                    $profile_picture = $user['profile_picture'];
                                    $created_at = formatDate($user['created_at']);
                                    $initials = getUserInitials($username);
                                    
                                    // Determine role badge class
                                    $role_badge_class = ($role === 'admin') ? 'badge-teacher' : 'badge-student';
                                    $role_display = ucfirst($role);
                                ?>
                                <tr>
                                    <td>
                                        <div class="table-user" style="display: flex; align-items: center; gap: 0.75rem;">
                                            <?php 
                                            // Use absolute path for profile picture or default
                                            if (!empty($profile_picture)) {
                                                $profile_img_path = '/quizyall/' . htmlspecialchars($profile_picture);
                                            } else {
                                                $profile_img_path = '/quizyall/assets/website/image/111.f9dd73353feb908.jpg';
                                            }
                                            ?>
                                            <img src="<?php echo $profile_img_path; ?>" 
                                                 alt="<?php echo $username; ?>" 
                                                 class="table-avatar-img"
                                                 style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; flex-shrink: 0;">
                                            <span><?php echo $username; ?></span>
                                        </div>
                                    </td>
                                    <td><?php echo $email; ?></td>
                                    <td><span class="table-badge <?php echo $role_badge_class; ?>"><?php echo $role_display; ?></span></td>
                                    <td><?php echo $created_at; ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="/quizyall/edit-user?id=<?php echo $user_id; ?>" class="table-action-btn" title="Edit"><i class="bi bi-pencil"></i></a>
                                            <button class="table-action-btn text-danger delete-user-btn" 
                                                    data-user-id="<?php echo $user_id; ?>" 
                                                    data-username="<?php echo htmlspecialchars($username); ?>"
                                                    title="Delete"><i class="bi bi-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

  <?php include "../../layouts/script.php"; ?>
  
  <script>
  // Delete user functionality
  document.addEventListener('DOMContentLoaded', function() {
      const deleteButtons = document.querySelectorAll('.delete-user-btn');
      
      deleteButtons.forEach(button => {
          button.addEventListener('click', function(e) {
              e.preventDefault();
              
              const userId = this.getAttribute('data-user-id');
              const username = this.getAttribute('data-username');
              
              // Confirmation
              if (!confirm(`Are you sure you want to delete user "${username}"? This action cannot be undone.`)) {
                  return;
              }
              
              // Disable button
              this.disabled = true;
              const originalHTML = this.innerHTML;
              this.innerHTML = '<i class="bi bi-hourglass-split"></i>';
              
              // Send delete request
              const formData = new FormData();
              formData.append('action', 'delete_user');
              formData.append('user_id', userId);
              
              fetch('/quizyall/backend/users/update_profile.php', {
                  method: 'POST',
                  body: formData
              })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                      // Remove the row from table
                      this.closest('tr').remove();
                      alert('User deleted successfully.');
                  } else {
                      alert(data.message || 'Failed to delete user. Please try again.');
                      this.disabled = false;
                      this.innerHTML = originalHTML;
                  }
              })
              .catch(error => {
                  console.error('Error:', error);
                  alert('An error occurred while deleting the user. Please try again.');
                  this.disabled = false;
                  this.innerHTML = originalHTML;
              });
          });
      });
  });
  </script>

