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
                        <a href="/quizyall/content-moderation" class="back-link" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                            <i class="bi bi-arrow-left"></i>
                            Back to Content Moderation
                        </a>
                        <h1 class="admin-page-title" id="reportTitle">View Report</h1>
                    </div>
                </div>

                <!-- Report Details -->
                <div class="admin-form-container">
                    <div class="admin-section" style="margin-bottom: 2rem;">
                        <div class="admin-form-group">
                            <label class="admin-form-label">Reported Content</label>
                            <div id="reportedContent" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 1rem; font-weight: 600;">
                                Chemistry Basics
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Reporter</label>
                            <div id="reporter" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                user123
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Reason</label>
                            <div id="reason" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                Inappropriate content
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Status</label>
                            <div id="reportStatus">
                                <span class="table-badge badge-warning">Loading...</span>
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Reported Date</label>
                            <div id="reportedDate" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                2024-03-20
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Report Description</label>
                            <div id="reportDescription" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem; min-height: 100px;">
                                This study set contains inappropriate content that violates community guidelines. The content includes offensive language and inappropriate material that should not be accessible to students.
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Content Creator</label>
                            <div id="contentCreator" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                Jane Smith
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Study Set Details</label>
                            <div id="studySetDetails" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                <div style="margin-bottom: 0.5rem;"><strong>Title:</strong> Chemistry Basics</div>
                                <div style="margin-bottom: 0.5rem;"><strong>Cards:</strong> 32</div>
                                <div><strong>Created:</strong> 2024-03-10</div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="admin-form-actions">
                        <a href="/quizyall/content-moderation" class="admin-btn-cancel">Back</a>
                        <button class="admin-btn-primary" id="resolveBtn" style="background: #10b981; border: none; display: none;" onclick="updateReportStatus('resolved')">
                            <i class="bi bi-check-circle"></i>
                            Resolve Report
                        </button>
                        <button class="admin-btn-primary" id="dismissBtn" style="background: #ef4444; border: none; display: none;" onclick="updateReportStatus('dismissed')">
                            <i class="bi bi-x-circle"></i>
                            Dismiss Report
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

<?php include "../../layouts/script.php"; ?>

<script>
let currentReportId = null;
let currentReport = null;

// Load report on page load
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const reportId = urlParams.get('id');
    
    if (reportId) {
        currentReportId = reportId;
        loadReport(reportId);
    } else {
        alert('Report ID not found');
        window.location.href = '/quizyall/content-moderation';
    }
});

// Load report details
async function loadReport(reportId) {
    try {
        const response = await fetch(`/quizyall/backend/reports/get_report.php?id=${reportId}`);
        const data = await response.json();
        
        if (data.success && data.report) {
            currentReport = data.report;
            populateReportData(data.report);
        } else {
            alert('Report not found: ' + (data.message || 'Unknown error'));
            window.location.href = '/quizyall/content-moderation';
        }
    } catch (error) {
        console.error('Error loading report:', error);
        alert('Error loading report. Please try again.');
    }
}

// Populate report data in the form
function populateReportData(report) {
    document.getElementById('reportTitle').textContent = 'View Report: ' + escapeHtml(report.content_title);
    document.getElementById('reportedContent').textContent = report.content_title;
    document.getElementById('reporter').textContent = report.reporter_username + ' (' + report.reporter_email + ')';
    document.getElementById('reason').textContent = report.reason;
    document.getElementById('reportedDate').textContent = new Date(report.created_at).toLocaleDateString();
    document.getElementById('reportDescription').textContent = report.description || 'No description provided.';
    
    // Update status badge
    const statusDiv = document.getElementById('reportStatus');
    if (report.status === 'pending') {
        statusDiv.innerHTML = '<span class="table-badge badge-warning">Pending</span>';
        document.getElementById('resolveBtn').style.display = 'inline-block';
        document.getElementById('dismissBtn').style.display = 'inline-block';
    } else if (report.status === 'resolved') {
        statusDiv.innerHTML = '<span class="table-badge badge-active">Resolved</span>';
        if (report.resolver_username) {
            statusDiv.innerHTML += '<div style="margin-top: 0.5rem; font-size: 0.875rem; color: #9ca3af;">Resolved by: ' + escapeHtml(report.resolver_username) + '</div>';
        }
        if (report.resolved_at) {
            statusDiv.innerHTML += '<div style="font-size: 0.875rem; color: #9ca3af;">On: ' + new Date(report.resolved_at).toLocaleString() + '</div>';
        }
    } else if (report.status === 'dismissed') {
        statusDiv.innerHTML = '<span class="table-badge badge-suspended">Dismissed</span>';
        if (report.resolver_username) {
            statusDiv.innerHTML += '<div style="margin-top: 0.5rem; font-size: 0.875rem; color: #9ca3af;">Dismissed by: ' + escapeHtml(report.resolver_username) + '</div>';
        }
        if (report.resolved_at) {
            statusDiv.innerHTML += '<div style="font-size: 0.875rem; color: #9ca3af;">On: ' + new Date(report.resolved_at).toLocaleString() + '</div>';
        }
    }
    
    // Load content details if it's a flashcard set
    if (report.content_type === 'flashcard_set') {
        loadFlashcardSetDetails(report.content_id);
    }
}

// Load flashcard set details
async function loadFlashcardSetDetails(setId) {
    try {
        const response = await fetch(`/quizyall/backend/flashcards/get_sets.php?set_id=${setId}`);
        const data = await response.json();
        
        if (data.success && data.set) {
            const set = data.set;
            const cardCount = set.flashcards ? set.flashcards.length : 0;
            const createdDate = new Date(set.created_at).toLocaleDateString();
            
            document.getElementById('studySetDetails').innerHTML = `
                <div style="margin-bottom: 0.5rem;"><strong>Title:</strong> ${escapeHtml(set.title)}</div>
                <div style="margin-bottom: 0.5rem;"><strong>Cards:</strong> ${cardCount}</div>
                <div><strong>Created:</strong> ${createdDate}</div>
            `;
            
            // Try to get creator info
            if (set.user_id) {
                // You might want to fetch creator username here
                document.getElementById('contentCreator').textContent = 'User ID: ' + set.user_id;
            }
        }
    } catch (error) {
        console.error('Error loading flashcard set details:', error);
    }
}

// Update report status
async function updateReportStatus(status) {
    if (!currentReportId) {
        alert('Report ID not found');
        return;
    }
    
    const action = status === 'resolved' ? 'resolve' : 'dismiss';
    if (!confirm(`Are you sure you want to ${action} this report?`)) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('report_id', currentReportId);
        formData.append('status', status);
        
        const response = await fetch('/quizyall/backend/reports/update_report_status.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Reload report to show updated status
            loadReport(currentReportId);
        } else {
            alert('Failed to update report: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error updating report status:', error);
        alert('Error updating report status. Please try again.');
    }
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
