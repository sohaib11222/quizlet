<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>

<body class="dashboard-body">
    <!-- Top Header Bar -->
    <header class="dashboard-header">
        <div class="header-left">
            <button class="menu-toggle-btn" onclick="window.location.href='dashboard.php'">
                <i class="bi bi-arrow-left"></i>
            </button>
            <div class="logo">
                <span class="logo-q">Q</span>
            </div>
        </div>
        <div class="header-center">
            <div class="search-container">
                <i class="bi bi-search"></i>
                <input type="text" class="search-input" placeholder="Find it faster with a search">
            </div>
        </div>
        <div class="header-right">
            <div class="create-dropdown-wrapper">
                <button class="btn-create" type="button" onclick="window.location.href='assign-activity.php'">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
            <div class="profile-icon-wrapper">
                <div class="profile-icon" id="profileIcon">
                    <img src="/quizyall/assets/website/image/111.f9dd73353feb908.jpg" alt="Profile" class="profile-img">
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="assign-activity-main">
        <div class="container-fluid" style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="assign-activity-title mb-2">My Assignments</h1>
                    <p class="assign-activity-description mb-0">Manage and view all your assignments</p>
                </div>
                <button class="assign-activity-btn" onclick="window.location.href='assign-activity.php'">
                    <i class="bi bi-plus-lg"></i> Create Assignment
                </button>
            </div>

            <!-- Assignments List -->
            <div id="assignmentsList" style="color:#fff;">
                <div style="text-align:center;padding:2rem;color:#8b8b9f;">Loading assignments...</div>
            </div>
        </div>
    </main>

<?php include "../layouts/script.php"; ?>

<script>
// Load all assignments
async function loadAssignments() {
    try {
        const response = await fetch('../../../backend/assignments/get_assignments.php');
        const data = await response.json();
        
        const assignmentsList = document.getElementById('assignmentsList');
        if (!assignmentsList) return;
        
        if (data.success && data.assignments && data.assignments.length > 0) {
            assignmentsList.innerHTML = data.assignments.map(assignment => {
                const startsDate = new Date(assignment.starts_at);
                const dueDate = new Date(assignment.due_at);
                const now = new Date();
                
                let statusBadge = '';
                if (now < startsDate) {
                    statusBadge = '<span class="badge bg-info">Scheduled</span>';
                } else if (now >= startsDate && now <= dueDate) {
                    statusBadge = '<span class="badge bg-success">Active</span>';
                } else {
                    statusBadge = '<span class="badge bg-secondary">Expired</span>';
                }
                
                const activityTypeLabels = {
                    'learn': 'Learn',
                    'flashcards': 'Flashcards',
                    'test': 'Test',
                    'match': 'Match'
                };
                
                return `
                    <div class="card mb-3" style="background:#2E3856;border:1px solid #586380;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h5 class="text-white mb-2">${escapeHtml(assignment.title)}</h5>
                                    <p class="text-secondary mb-2">
                                        <i class="bi bi-card-text"></i> ${escapeHtml(assignment.set_title)}
                                    </p>
                                    <div class="d-flex gap-3 mb-2">
                                        <span class="text-secondary">
                                            <i class="bi bi-calendar"></i> ${formatDate(startsDate)} - ${formatDate(dueDate)}
                                        </span>
                                        <span class="text-secondary">
                                            <i class="bi bi-activity"></i> ${activityTypeLabels[assignment.activity_type] || assignment.activity_type}
                                        </span>
                                        ${statusBadge}
                                    </div>
                                    ${assignment.note ? `<p class="text-secondary mb-0">${escapeHtml(assignment.note)}</p>` : ''}
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-sm btn-success" onclick="viewAssignment(${assignment.id})">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                    <button class="btn btn-sm btn-primary" onclick="editAssignment(${assignment.id})">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteAssignmentFromList(${assignment.id})">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        } else {
            assignmentsList.innerHTML = `
                <div style="text-align:center;padding:4rem;color:#8b8b9f;">
                    <i class="bi bi-inbox" style="font-size:3rem;display:block;margin-bottom:1rem;"></i>
                    <p>No assignments found. Create your first assignment to get started!</p>
                    <button class="assign-activity-btn mt-3" onclick="window.location.href='assign-activity.php'">
                        Create Assignment
                    </button>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error loading assignments:', error);
        document.getElementById('assignmentsList').innerHTML = 
            '<div style="text-align:center;padding:2rem;color:#8b8b9f;">Error loading assignments.</div>';
    }
}

// View assignment results
function viewAssignment(assignmentId) {
    window.location.href = `activity-results.php?id=${assignmentId}`;
}

// Edit assignment
function editAssignment(assignmentId) {
    window.location.href = `assign-activity.php?id=${assignmentId}`;
}

// Delete assignment from list
async function deleteAssignmentFromList(assignmentId) {
    if (!confirm('Are you sure you want to delete this assignment?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('id', assignmentId);
        
        const response = await fetch('../../../backend/assignments/delete_assignment.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Assignment deleted successfully!');
            loadAssignments();
        } else {
            alert(data.message || 'Failed to delete assignment');
        }
    } catch (error) {
        console.error('Error deleting assignment:', error);
        alert('Error deleting assignment');
    }
}

// Helper functions
function formatDate(date) {
    return date.toLocaleDateString('en-US', { 
        month: 'short', 
        day: 'numeric', 
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit'
    });
}

function escapeHtml(text) {
    const d = document.createElement('div');
    d.textContent = text ?? '';
    return d.innerHTML;
}

// Load assignments on page load
document.addEventListener('DOMContentLoaded', function() {
    loadAssignments();
});
</script>

</body>

</html>

