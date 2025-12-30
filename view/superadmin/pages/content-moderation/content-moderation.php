<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Content Moderation</h1>
                    <div class="admin-page-actions">
                        <input type="text" class="admin-search-input" id="searchInput" placeholder="Search reports..." onkeyup="handleSearch()">
                    </div>
                </div>

                <!-- Filters -->
                <div class="admin-filters">
                    <button class="admin-filter-btn active" data-filter="all" onclick="filterReports('all')">All Reports (<span id="countAll">0</span>)</button>
                    <button class="admin-filter-btn" data-filter="pending" onclick="filterReports('pending')">Pending (<span id="countPending">0</span>)</button>
                    <button class="admin-filter-btn" data-filter="resolved" onclick="filterReports('resolved')">Resolved (<span id="countResolved">0</span>)</button>
                    <button class="admin-filter-btn" data-filter="dismissed" onclick="filterReports('dismissed')">Dismissed (<span id="countDismissed">0</span>)</button>
                </div>

                <!-- Reports Table -->
                <div class="admin-table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Reported Content</th>
                                <th>Reporter</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Reported</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="reportsTableBody">
                            <tr>
                                <td colspan="6" style="text-align: center; padding: 2rem; color: #9ca3af;">Loading reports...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

<?php include "../../layouts/script.php"; ?>

<script>
let currentFilter = 'all';
let currentSearch = '';
let searchTimeout = null;

// Load reports on page load
document.addEventListener('DOMContentLoaded', function() {
    loadReports();
});

// Load reports from backend
async function loadReports(filter = 'all', search = '') {
    currentFilter = filter;
    currentSearch = search;
    
    const tbody = document.getElementById('reportsTableBody');
    tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #9ca3af;">Loading reports...</td></tr>';
    
    try {
        let url = `/quizyall/backend/reports/get_reports.php?filter=${filter}`;
        if (search) {
            url += `&search=${encodeURIComponent(search)}`;
        }
        
        const response = await fetch(url);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        // Log response for debugging
        console.log('API Response:', data);
        
        if (!data.success) {
            const errorMsg = data.message || 'Unknown error occurred';
            if (data.error_details) {
                console.error('Error details:', data.error_details);
            }
            throw new Error(errorMsg);
        }
        
        if (data.success && data.reports) {
            // Update counts
            if (data.counts) {
                document.getElementById('countAll').textContent = data.counts.all || 0;
                document.getElementById('countPending').textContent = data.counts.pending || 0;
                document.getElementById('countResolved').textContent = data.counts.resolved || 0;
                document.getElementById('countDismissed').textContent = data.counts.dismissed || 0;
            }
            
            // Render reports
            if (data.reports.length > 0) {
                tbody.innerHTML = data.reports.map(report => {
                    const statusBadge = getStatusBadge(report.status);
                    return `
                        <tr>
                            <td><strong>${escapeHtml(report.content_title)}</strong></td>
                            <td>${escapeHtml(report.reporter_username)}</td>
                            <td>${escapeHtml(report.reason)}</td>
                            <td>${statusBadge}</td>
                            <td>${report.reported_date}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="/quizyall/view-content-report?id=${report.id}" class="table-action-btn" title="View"><i class="bi bi-eye"></i></a>
                                    ${report.status !== 'resolved' ? `
                                    <button class="table-action-btn text-success" title="Resolve" onclick="updateReportStatus(${report.id}, 'resolved')">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                    ` : ''}
                                    ${report.status !== 'dismissed' ? `
                                    <button class="table-action-btn text-danger" title="Dismiss" onclick="updateReportStatus(${report.id}, 'dismissed')">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                    ` : ''}
                                </div>
                            </td>
                        </tr>
                    `;
                }).join('');
            } else {
                tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #9ca3af;">No reports found.</td></tr>';
            }
        } else {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #ef4444;">Error loading reports: ' + (data.message || 'Unknown error') + '</td></tr>';
        }
    } catch (error) {
        console.error('Error loading reports:', error);
        let errorMsg = 'Error loading reports. Please try again.';
        if (error.message) {
            errorMsg += '<br><small style="color: #9ca3af;">' + escapeHtml(error.message) + '</small>';
        }
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center; padding: 2rem; color: #ef4444;">' + errorMsg + '</td></tr>';
    }
}

// Get status badge HTML
function getStatusBadge(status) {
    const badges = {
        'pending': '<span class="table-badge badge-warning">Pending</span>',
        'resolved': '<span class="table-badge badge-active">Resolved</span>',
        'dismissed': '<span class="table-badge badge-suspended">Dismissed</span>'
    };
    return badges[status] || '<span class="table-badge">' + status + '</span>';
}

// Filter reports
function filterReports(filter) {
    // Update active filter button
    document.querySelectorAll('.admin-filter-btn').forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-filter') === filter) {
            btn.classList.add('active');
        }
    });
    
    loadReports(filter, currentSearch);
}

// Handle search
function handleSearch() {
    const searchInput = document.getElementById('searchInput');
    const search = searchInput.value.trim();
    
    // Debounce search
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        loadReports(currentFilter, search);
    }, 500);
}

// Update report status
async function updateReportStatus(reportId, status) {
    const action = status === 'resolved' ? 'resolve' : 'dismiss';
    if (!confirm(`Are you sure you want to ${action} this report?`)) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('report_id', reportId);
        formData.append('status', status);
        
        const response = await fetch('/quizyall/backend/reports/update_report_status.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Reload reports
            loadReports(currentFilter, currentSearch);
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
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
