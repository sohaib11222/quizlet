<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="notifications-main">
                <div class="notifications-panel" id="notificationsPanel">
                    <div style="padding: 2rem; text-align: center; color: #9ca3af;">
                        <i class="bi bi-hourglass-split"></i> Loading notifications...
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- New Folder Modal -->
    <div class="new-folder-modal" id="newFolderModal" style="display: none;">
        <div class="new-folder-modal-overlay" onclick="hideNewFolderModal()"></div>
    <div class="new-folder-modal-content" onclick="event.stopPropagation();">
        <div class="new-folder-icon">
            <i class="bi bi-folder"></i>
        </div>
        <input type="text" class="new-folder-input" id="newFolderInput" placeholder="Name your folder" autocomplete="off">
            <div class="new-folder-buttons">
                <button class="new-folder-btn new-folder-btn-cancel" onclick="hideNewFolderModal()">Cancel</button>
                <button class="new-folder-btn new-folder-btn-create" id="newFolderCreateBtn" onclick="createNewFolder()" disabled>Create</button>
            </div>
        </div>
    </div>

<?php include "../layouts/script.php"; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadNotifications();
});

async function loadNotifications() {
    const panel = document.getElementById('notificationsPanel');
    
    try {
        const response = await fetch('/quizyall/backend/notifications/get_notifications.php');
        const data = await response.json();
        
        if (data.success && data.notifications && data.notifications.length > 0) {
            panel.innerHTML = data.notifications.map(notif => {
                const isRead = notif.is_read == 1;
                
                const date = new Date(notif.created_at);
                const formattedDate = date.toLocaleDateString('en-US', {
                    month: '2-digit',
                    day: '2-digit',
                    year: 'numeric'
                }) + ' ' + date.toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
                
                return `
                    <div class="notification-card ${isRead ? 'read' : 'unread'}" onclick="markAsRead(${notif.id}, this)">
                        ${!isRead ? '<div class="notification-dot"></div>' : ''}
                        <div class="notification-content">
                            <div class="notification-title">${escapeHtml(notif.title)}</div>
                            <div class="notification-message">${escapeHtml(notif.message)}</div>
                            <div class="notification-time">${formattedDate}</div>
                        </div>
                        <div class="notification-divider"></div>
                    </div>
                `;
            }).join('');
        } else {
            panel.innerHTML = `
                <div style="padding: 3rem; text-align: center; color: #9ca3af;">
                    <i class="bi bi-bell-slash" style="font-size: 3rem; margin-bottom: 1rem; display: block; color: #586380;"></i>
                    <p style="font-size: 1.125rem; margin: 0; color: #d1d5db;">No notifications</p>
                    <p style="font-size: 0.875rem; margin-top: 0.5rem; color: #9ca3af;">You're all caught up!</p>
                </div>
            `;
        }
        
        // Update unread count in sidebar
        updateNotificationCount();
    } catch (error) {
        console.error('Error loading notifications:', error);
        panel.innerHTML = `
            <div style="padding: 3rem; text-align: center; color: #ef4444;">
                <i class="bi bi-exclamation-triangle" style="font-size: 3rem; margin-bottom: 1rem; display: block; color: #ef4444;"></i>
                <p style="color: #d1d5db;">Error loading notifications. Please try again.</p>
            </div>
        `;
    }
}

async function markAsRead(notificationId, element) {
    try {
        const formData = new FormData();
        formData.append('notification_id', notificationId);
        
        const response = await fetch('/quizyall/backend/notifications/mark_as_read.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Remove unread class and add read class
            element.classList.remove('unread');
            element.classList.add('read');
            
            // Remove the blue dot
            const dot = element.querySelector('.notification-dot');
            if (dot) {
                dot.remove();
            }
            
            // Adjust padding since dot is removed
            const content = element.querySelector('.notification-content');
            if (content) {
                content.style.paddingLeft = '0';
            }
            
            // Update unread count in sidebar
            updateNotificationCount();
        }
    } catch (error) {
        console.error('Error marking notification as read:', error);
    }
}

async function updateNotificationCount() {
    try {
        const response = await fetch('/quizyall/backend/notifications/get_unread_count.php');
        const data = await response.json();
        
        if (data.success) {
            const count = data.count || 0;
            const badge = document.getElementById('notificationBadge');
            if (badge) {
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            }
        }
    } catch (error) {
        console.error('Error updating notification count:', error);
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Update count on page load
updateNotificationCount();
</script>

