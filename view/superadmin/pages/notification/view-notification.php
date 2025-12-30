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
                        <h1 class="admin-page-title">View: Welcome Email</h1>
                    </div>
                </div>

                <!-- Notification Details -->
                <div class="admin-form-container">
                    <div class="admin-section" style="margin-bottom: 2rem;">
                        <div class="admin-form-group">
                            <label class="admin-form-label">Template Name</label>
                            <div id="templateName" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 1rem; font-weight: 600;">
                                Welcome Email
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Notification Type</label>
                            <div id="notificationType" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                Email
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Subject/Title</label>
                            <div id="notificationTitle" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                Welcome to Quizyall!
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Status</label>
                            <div id="notificationStatus">
                                <span class="table-badge badge-active">Active</span>
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Last Sent</label>
                            <div id="lastSent" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                2024-03-20
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Message Content</label>
                            <div id="notificationMessage" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem; min-height: 150px; white-space: pre-wrap;">
                                Welcome to Quizyall! We're excited to have you join our learning community. Start creating study sets and explore thousands of flashcards created by other learners.
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="admin-form-actions">
                        <a href="/quizyall/notification-management" class="admin-btn-cancel">Back</a>
                        <a href="/quizyall/edit-notification?id=1" class="admin-btn-primary">
                            <i class="bi bi-pencil"></i>
                            Edit Template
                        </a>
                    </div>
                </div>
            </div>
        </main>
    </div>

<?php include "../../layouts/script.php"; ?>

