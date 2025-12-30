<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Notification Management</h1>
                    <div class="admin-page-actions">
                        <a href="/quizyall/create-notification" class="admin-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="bi bi-plus-lg"></i>
                            Create Notification
                        </a>
                    </div>
                </div>

                <!-- All Notifications -->
                <div class="admin-section">
                    <h2 class="admin-section-title">All Notifications</h2>
                    <div class="admin-table-container">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Recipient Type</th>
                                    <th>Status</th>
                                    <th>Recipients</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="notificationsTableBody">
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 2rem;">
                                        <i class="bi bi-hourglass-split"></i> Loading notifications...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

  <?php include "../../layouts/script.php"; ?>
  
  <script>
  document.addEventListener('DOMContentLoaded', function() {
      loadNotifications();
  });
  
  async function loadNotifications() {
      const tbody = document.getElementById('notificationsTableBody');
      
      try {
          const response = await fetch('/quizyall/backend/notifications/get_notifications.php?admin=1');
          const data = await response.json();
          
          if (data.success && data.notifications && data.notifications.length > 0) {
              tbody.innerHTML = data.notifications.map(notif => {
                  const statusClass = notif.status === 'active' ? 'badge-active' : 
                                     notif.status === 'sent' ? 'badge-active' : 
                                     notif.status === 'scheduled' ? 'badge-warning' : 'badge-inactive';
                  
                  const statusText = notif.status.charAt(0).toUpperCase() + notif.status.slice(1);
                  const typeText = notif.type === 'in-app' ? 'In-App' : 
                                  notif.type === 'push' ? 'Push' : 
                                  notif.type.charAt(0).toUpperCase() + notif.type.slice(1);
                  
                  const recipientTypeText = notif.recipient_type === 'all' ? 'All Users' :
                                           notif.recipient_type === 'students' ? 'Students' :
                                           notif.recipient_type === 'teachers' ? 'Teachers' : 'Custom';
                  
                  const createdDate = new Date(notif.created_at).toLocaleDateString();
                  const recipientCount = notif.recipient_count || 0;
                  
                  return `
                      <tr>
                          <td><strong>${escapeHtml(notif.title)}</strong></td>
                          <td>${typeText}</td>
                          <td>${recipientTypeText}</td>
                          <td><span class="table-badge ${statusClass}">${statusText}</span></td>
                          <td>${recipientCount} users</td>
                          <td>${createdDate}</td>
                          <td>
                              <div class="table-actions">
                                  <a href="/quizyall/edit-notification?id=${notif.id}" class="table-action-btn" title="Edit">
                                      <i class="bi bi-pencil"></i>
                                  </a>
                                  <button onclick="deleteNotification(${notif.id})" class="table-action-btn" title="Delete" style="border: none; background: none; cursor: pointer; color: #dc3545;">
                                      <i class="bi bi-trash"></i>
                                  </button>
                              </div>
                          </td>
                      </tr>
                  `;
              }).join('');
          } else {
              tbody.innerHTML = `
                  <tr>
                      <td colspan="7" style="text-align: center; padding: 2rem; color: #9ca3af;">
                          <i class="bi bi-bell-slash"></i> No notifications found. Create your first notification!
                      </td>
                  </tr>
              `;
          }
      } catch (error) {
          console.error('Error loading notifications:', error);
          tbody.innerHTML = `
              <tr>
                  <td colspan="7" style="text-align: center; padding: 2rem; color: #dc3545;">
                      <i class="bi bi-exclamation-triangle"></i> Error loading notifications. Please try again.
                  </td>
              </tr>
          `;
      }
  }
  
  async function deleteNotification(id) {
      if (!confirm('Are you sure you want to delete this notification?')) {
          return;
      }
      
      try {
          const formData = new FormData();
          formData.append('id', id);
          
          const response = await fetch('/quizyall/backend/notifications/delete_notification.php', {
              method: 'POST',
              body: formData
          });
          
          const data = await response.json();
          
          if (data.success) {
              alert(data.message);
              loadNotifications();
          } else {
              alert('Error: ' + (data.message || 'Failed to delete notification'));
          }
      } catch (error) {
          console.error('Error deleting notification:', error);
          alert('Failed to delete notification');
      }
  }
  
  function escapeHtml(text) {
      const div = document.createElement('div');
      div.textContent = text;
      return div.innerHTML;
  }
  </script>

