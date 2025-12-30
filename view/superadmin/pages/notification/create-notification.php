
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
                        <h1 class="admin-page-title">Create Notification</h1>
                    </div>
                </div>

                <!-- Create Notification Form -->
                <div class="admin-form-container">
                    <form class="admin-form" id="createNotificationForm">
                        <div id="notificationMessage" style="display: none; margin-bottom: 1rem; padding: 0.75rem; border-radius: 0.375rem;"></div>
                        
                        <div class="admin-form-group">
                            <label class="admin-form-label">Notification Title</label>
                            <input type="text" name="title" id="notificationTitle" class="admin-form-input" placeholder="Enter notification title" required>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Notification Type</label>
                            <select name="type" id="notificationType" class="admin-form-input" required>
                                <option value="">Select type</option>
                                <option value="email">Email</option>
                                <option value="push">Push Notification</option>
                                <option value="in-app">In-App Notification</option>
                            </select>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Message</label>
                            <textarea name="message" id="notificationMessageText" class="admin-form-input" rows="6" placeholder="Enter notification message" required></textarea>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Recipients</label>
                            <select name="recipient_type" id="recipientType" class="admin-form-input" required>
                                <option value="">Select recipients</option>
                                <option value="all">All Users</option>
                                <option value="students">Students Only</option>
                                <option value="teachers">Teachers Only</option>
                                <option value="custom">Custom Selection</option>
                            </select>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Schedule</label>
                            <select name="schedule" id="scheduleType" class="admin-form-input" required>
                                <option value="immediate">Send Immediately</option>
                                <option value="scheduled">Schedule for Later</option>
                            </select>
                        </div>

                        <div class="admin-form-group" id="scheduleDateGroup" style="display: none;">
                            <label class="admin-form-label">Scheduled Date & Time</label>
                            <input type="datetime-local" name="scheduled_at" id="scheduledAt" class="admin-form-input">
                        </div>

                        <div class="admin-form-actions">
                            <a href="/quizyall/notification-management" class="admin-btn-cancel">Cancel</a>
                            <button type="submit" class="admin-btn-primary" id="submitBtn">
                                <i class="bi bi-check-lg"></i>
                                Create Notification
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
       const form = document.getElementById('createNotificationForm');
       const scheduleType = document.getElementById('scheduleType');
       const scheduleDateGroup = document.getElementById('scheduleDateGroup');
       const messageDiv = document.getElementById('notificationMessage');
       const submitBtn = document.getElementById('submitBtn');
       
       // Show/hide schedule date field
       scheduleType.addEventListener('change', function() {
           if (this.value === 'scheduled') {
               scheduleDateGroup.style.display = 'block';
           } else {
               scheduleDateGroup.style.display = 'none';
           }
       });
       
       // Handle form submission
       form.addEventListener('submit', async function(e) {
           e.preventDefault();
           
           const formData = new FormData(form);
           const originalText = submitBtn.innerHTML;
           
           // Disable button and show loading
           submitBtn.disabled = true;
           submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Creating...';
           messageDiv.style.display = 'none';
           
           try {
               const response = await fetch('/quizyall/backend/notifications/create_notification.php', {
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
                   messageDiv.textContent = data.message || 'Failed to create notification';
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
   });
   </script>