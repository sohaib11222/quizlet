<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <div>
                        <a href="/quizyall/notification-management" class="back-link" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                            <i class="bi bi-arrow-left"></i>
                            Back to Notification Management
                        </a>
                        <h1 class="admin-page-title">Edit Notification Template</h1>
                    </div>
                </div>

                <!-- Edit Notification Form -->
                <div class="admin-form-container">
                    <form class="admin-form" id="editNotificationForm">
                        <input type="hidden" id="notificationId" name="id">
                        <div id="notificationMessage" style="display: none; margin-bottom: 1rem; padding: 0.75rem; border-radius: 0.375rem;"></div>
                        
                        <div class="admin-form-group">
                            <label class="admin-form-label">Notification Title</label>
                            <input type="text" name="title" id="notificationTitle" class="admin-form-input" placeholder="Enter notification title" required>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Notification Type</label>
                            <select name="type" id="notificationType" class="admin-form-input" required>
                                <option value="email">Email</option>
                                <option value="push">Push Notification</option>
                                <option value="in-app">In-App Notification</option>
                            </select>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Message</label>
                            <textarea name="message" id="notificationMessageText" class="admin-form-input" rows="8" placeholder="Enter notification message" required></textarea>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Status</label>
                            <select name="status" id="notificationStatus" class="admin-form-input" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="sent">Sent</option>
                                <option value="scheduled">Scheduled</option>
                            </select>
                        </div>

                        <div class="admin-form-actions">
                            <a href="/quizyall/notification-management" class="admin-btn-cancel">Cancel</a>
                            <button type="submit" class="admin-btn-primary" id="submitBtn">
                                <i class="bi bi-check-lg"></i>
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

<?php include "../../layouts/script.php"; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editNotificationForm');
    const messageDiv = document.getElementById('notificationMessage');
    const submitBtn = document.getElementById('submitBtn');
    
    // Get notification ID from URL
    const urlParams = new URLSearchParams(window.location.search);
    const notificationId = urlParams.get('id');
    
    if (!notificationId) {
        messageDiv.className = 'alert alert-danger';
        messageDiv.textContent = 'Invalid notification ID';
        messageDiv.style.display = 'block';
        return;
    }
    
    document.getElementById('notificationId').value = notificationId;
    
    // Load notification data
    async function loadNotification() {
        try {
            const response = await fetch(`/quizyall/backend/notifications/get_notification.php?id=${notificationId}`);
            const data = await response.json();
            
            if (data.success && data.notification) {
                const notif = data.notification;
                document.getElementById('notificationTitle').value = notif.title || '';
                document.getElementById('notificationMessageText').value = notif.message || '';
                document.getElementById('notificationType').value = notif.type || 'in-app';
                document.getElementById('notificationStatus').value = notif.status || 'active';
            } else {
                messageDiv.className = 'alert alert-danger';
                messageDiv.textContent = data.message || 'Failed to load notification';
                messageDiv.style.display = 'block';
            }
        } catch (error) {
            console.error('Error:', error);
            messageDiv.className = 'alert alert-danger';
            messageDiv.textContent = 'An error occurred while loading notification';
            messageDiv.style.display = 'block';
        }
    }
    
    // Handle form submission
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        const originalText = submitBtn.innerHTML;
        
        // Disable button and show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
        messageDiv.style.display = 'none';
        
        try {
            const response = await fetch('/quizyall/backend/notifications/update_notification.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                messageDiv.className = 'alert alert-success';
                messageDiv.textContent = data.message;
                messageDiv.style.display = 'block';
                
                // Redirect after short delay
                setTimeout(() => {
                    window.location.href = '/quizyall/notification-management';
                }, 1500);
            } else {
                messageDiv.className = 'alert alert-danger';
                messageDiv.textContent = data.message || 'Failed to update notification';
                messageDiv.style.display = 'block';
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            messageDiv.className = 'alert alert-danger';
            messageDiv.textContent = 'An error occurred. Please try again.';
            messageDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
    
    // Load notification on page load
    loadNotification();
});
</script>

