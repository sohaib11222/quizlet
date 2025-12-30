<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>


    <!-- Main Content -->
    <main class="assign-activity-main">
        <div class="container-fluid" style="max-width: 900px; margin: 0 auto; padding: 2rem;">
            <!-- Header Section -->
            <div class="assign-activity-header mb-5">
                <h1 class="assign-activity-title mb-3">Assign an activity</h1>
                <p class="assign-activity-description">
                    Choose an activity for your students to complete and get reporting on their progress. You'll get a
                    link to share and will be able to view their progress as they complete the assignment.
                </p>
            </div>

            <!-- Choose your content Section -->
            <div class="assign-activity-section mb-4">
                <h2 class="assign-activity-section-title mb-3">Choose your content</h2>
                <div class="assign-content-box">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="assign-content-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="4" width="16" height="20" rx="2" stroke="currentColor"
                                        stroke-width="1.5" fill="none" />
                                    <rect x="6" y="8" width="12" height="2" rx="1" fill="currentColor" />
                                    <rect x="6" y="12" width="8" height="2" rx="1" fill="currentColor" />
                                    <rect x="6" y="16" width="10" height="2" rx="1" fill="currentColor" />
                                </svg>
                            </div>
                            <span class="assign-content-name" id="assignContentName">Select a flashcard set</span>
                        </div>
                        <button class="assign-content-edit-btn" onclick="showSetSelectionModal()">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>
                </div>
                <input type="hidden" id="selectedSetId" value="">
            </div>

            <hr class="assign-activity-divider">

            <!-- Choose an activity Section -->
            <div class="assign-activity-section mb-4">
                <h2 class="assign-activity-section-title mb-3">Choose an activity to assign</h2>
                <div class="assign-activity-options">
                    <label class="assign-activity-option">
                        <input type="radio" name="activityType" value="learn" checked>
                        <div class="assign-activity-option-content">
                            <div class="assign-activity-icon assign-activity-icon-learn">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5"
                                        fill="none" />
                                    <path d="M8 12L11 15L16 9" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="assign-activity-option-text">
                                <div class="assign-activity-option-title">Learn</div>
                                <div class="assign-activity-option-desc">Study with multiple-choice and written
                                    questions</div>
                            </div>
                        </div>
                    </label>
                    <label class="assign-activity-option">
                        <input type="radio" name="activityType" value="flashcards">
                        <div class="assign-activity-option-content">
                            <div class="assign-activity-icon assign-activity-icon-flashcards">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="6" width="12" height="16" rx="2" stroke="currentColor"
                                        stroke-width="1.5" fill="none" />
                                    <rect x="8" y="2" width="12" height="16" rx="2" stroke="currentColor"
                                        stroke-width="1.5" fill="none" />
                                </svg>
                            </div>
                            <div class="assign-activity-option-text">
                                <div class="assign-activity-option-title">Flashcards</div>
                                <div class="assign-activity-option-desc">Review and memorise terms and definitions</div>
                            </div>
                        </div>
                    </label>
                    <label class="assign-activity-option">
                        <input type="radio" name="activityType" value="test">
                        <div class="assign-activity-option-content">
                            <div class="assign-activity-icon assign-activity-icon-test">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect x="4" y="4" width="16" height="20" rx="2" stroke="currentColor"
                                        stroke-width="1.5" fill="none" />
                                    <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="assign-activity-option-text">
                                <div class="assign-activity-option-title">Test</div>
                                <div class="assign-activity-option-desc">Check your understanding with a quick test
                                </div>
                            </div>
                        </div>
                    </label>
                    <label class="assign-activity-option">
                        <input type="radio" name="activityType" value="match">
                        <div class="assign-activity-option-content">
                            <div class="assign-activity-icon assign-activity-icon-match">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M8 12L12 8L16 12" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M8 12L12 16L16 12" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="assign-activity-option-text">
                                <div class="assign-activity-option-title">Match</div>
                                <div class="assign-activity-option-desc">Play a matching game with terms and definitions
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <hr class="assign-activity-divider">

            <!-- Activity details Section -->
            <div class="assign-activity-section mb-4">
                <h2 class="assign-activity-section-title mb-4">Activity details</h2>
                <div class="assign-activity-form">
                    <div class="assign-form-group mb-4">
                        <label class="assign-form-label">Title</label>
                        <input type="text" class="assign-form-input" id="activityTitle"
                            placeholder="biology chapter 2 activity" value="biology chapter 2 activity">
                    </div>
                    <div class="assign-form-group mb-4">
                        <label class="assign-form-label">Note</label>
                        <textarea class="assign-form-input assign-form-textarea" id="activityNote"
                            placeholder="Enter a brief note to your students (optional)" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="assign-form-label">Activity starts</label>
                            <div class="assign-date-input-wrapper">
                                <input type="datetime-local" class="assign-form-input assign-date-input" id="activityStarts">
                                <i class="bi bi-calendar assign-date-icon"></i>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="assign-form-label">Activity due</label>
                            <div class="assign-date-input-wrapper">
                                <input type="datetime-local" class="assign-form-input assign-date-input" id="activityDue">
                                <i class="bi bi-calendar assign-date-icon"></i>
                            </div>
                        </div>
                    </div>
                    <p class="assign-activity-hint">Students can access the activity until it's due.</p>
                </div>
            </div>

            <!-- Assign Button -->
            <div class="assign-activity-footer">
                <button type="button" class="assign-activity-btn" id="assignBtn" onclick="saveAssignment()">Assign</button>
                <button type="button" class="assign-activity-btn" id="updateBtn" onclick="updateAssignment()" style="display:none;">Update</button>
                <button type="button" class="btn btn-danger" id="deleteBtn" onclick="deleteAssignment()" style="display:none; margin-left: 1rem;">Delete</button>
            </div>
        </div>
    </main>

    <!-- Set Selection Modal -->
    <div class="modal fade" id="setSelectionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="background:#2E3856;border:1px solid #586380;border-radius:16px;">
                <div class="modal-header" style="border-bottom:1px solid #586380;">
                    <h5 class="text-white">Select Flashcard Set</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="max-height:400px;overflow-y:auto;">
                    <div id="setsList" style="color:#fff;">
                        <div style="text-align:center;padding:2rem;color:#8b8b9f;">Loading flashcard sets...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include "../layouts/script.php"; ?>

<script>
let currentAssignmentId = null;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Check if editing existing assignment
    const urlParams = new URLSearchParams(window.location.search);
    const assignmentId = urlParams.get('id');
    
    if (assignmentId) {
        currentAssignmentId = assignmentId;
        loadAssignment(assignmentId);
        document.getElementById('assignBtn').style.display = 'none';
        document.getElementById('updateBtn').style.display = 'inline-block';
        document.getElementById('deleteBtn').style.display = 'inline-block';
    } else {
        // Set default dates
        const now = new Date();
        const tomorrow = new Date(now);
        tomorrow.setDate(tomorrow.getDate() + 1);
        tomorrow.setHours(23, 59, 0, 0);
        
        document.getElementById('activityStarts').value = formatDateTimeLocal(now);
        document.getElementById('activityDue').value = formatDateTimeLocal(tomorrow);
    }
    
    // Load flashcard sets for selection
    loadFlashcardSets();
});

// Load flashcard sets for selection
async function loadFlashcardSets() {
    try {
        const response = await fetch('/quizyall/backend/flashcards/get_sets_for_modal.php?tab=library');
        const data = await response.json();
        
        const setsList = document.getElementById('setsList');
        if (!setsList) return;
        
        if (data.success && data.sets && data.sets.length > 0) {
            setsList.innerHTML = data.sets.map(set => `
                <div class="d-flex align-items-center gap-3 p-3 rounded mb-2" 
                     style="background:#0A092D;border:1px solid #586380;cursor:pointer;transition:all 0.2s ease;"
                     onmouseover="this.style.background='#1a1a2e';this.style.borderColor='#3b82f6';"
                     onmouseout="this.style.background='#0A092D';this.style.borderColor='#586380';"
                     onclick="selectSet(${set.id}, '${escapeHtml(set.title)}')">
                    <i class="bi bi-card-text" style="font-size:1.5rem;color:#60A5FA;flex-shrink:0;"></i>
                    <div class="flex-grow-1">
                        <div class="text-white fw-semibold mb-1" style="font-size:0.875rem;">${escapeHtml(set.title)}</div>
                        <div class="text-secondary" style="font-size:0.75rem;">
                            ${set.card_count} ${set.card_count === 1 ? 'term' : 'terms'}
                        </div>
                    </div>
                </div>
            `).join('');
        } else {
            setsList.innerHTML = '<div style="text-align:center;padding:2rem;color:#8b8b9f;">No flashcard sets found.</div>';
        }
    } catch (error) {
        console.error('Error loading flashcard sets:', error);
        document.getElementById('setsList').innerHTML = '<div style="text-align:center;padding:2rem;color:#8b8b9f;">Error loading flashcard sets.</div>';
    }
}

// Show set selection modal
function showSetSelectionModal() {
    const modal = new bootstrap.Modal(document.getElementById('setSelectionModal'));
    modal.show();
}

// Select flashcard set
function selectSet(setId, setName) {
    document.getElementById('selectedSetId').value = setId;
    document.getElementById('assignContentName').textContent = setName;
    const modal = bootstrap.Modal.getInstance(document.getElementById('setSelectionModal'));
    if (modal) modal.hide();
}

// Load assignment for editing
async function loadAssignment(assignmentId) {
    try {
        const response = await fetch(`/quizyall/backend/assignments/get_assignments.php?id=${assignmentId}`);
        const data = await response.json();
        
        if (data.success && data.assignment) {
            const assignment = data.assignment;
            
            // Set form values
            document.getElementById('selectedSetId').value = assignment.set_id;
            document.getElementById('assignContentName').textContent = assignment.set_title;
            document.getElementById('activityTitle').value = assignment.title;
            document.getElementById('activityNote').value = assignment.note || '';
            
            // Set activity type
            document.querySelector(`input[name="activityType"][value="${assignment.activity_type}"]`).checked = true;
            
            // Set dates
            const startsDate = new Date(assignment.starts_at);
            const dueDate = new Date(assignment.due_at);
            document.getElementById('activityStarts').value = formatDateTimeLocal(startsDate);
            document.getElementById('activityDue').value = formatDateTimeLocal(dueDate);
        }
    } catch (error) {
        console.error('Error loading assignment:', error);
        alert('Error loading assignment');
    }
}

// Save new assignment
async function saveAssignment() {
    console.log('saveAssignment() called');
    
    const setId = document.getElementById('selectedSetId').value;
    const title = document.getElementById('activityTitle').value.trim();
    const note = document.getElementById('activityNote').value.trim();
    const activityType = document.querySelector('input[name="activityType"]:checked').value;
    const startsAt = document.getElementById('activityStarts').value;
    const dueAt = document.getElementById('activityDue').value;
    
    console.log('Form data:', { setId, title, note, activityType, startsAt, dueAt });
    
    // Validation
    if (!setId) {
        alert('Please select a flashcard set');
        return;
    }
    
    if (!title) {
        alert('Please enter a title');
        return;
    }
    
    if (!startsAt || !dueAt) {
        alert('Please select start and due dates');
        return;
    }
    
    // Convert datetime-local to MySQL format
    const startsDateTime = new Date(startsAt).toISOString().slice(0, 19).replace('T', ' ');
    const dueDateTime = new Date(dueAt).toISOString().slice(0, 19).replace('T', ' ');
    
    try {
        // Disable button to prevent double submission
        const assignBtn = document.getElementById('assignBtn');
        const originalText = assignBtn.textContent;
        assignBtn.disabled = true;
        assignBtn.textContent = 'Assigning...';
        
        const formData = new FormData();
        formData.append('set_id', setId);
        formData.append('title', title);
        formData.append('note', note);
        formData.append('activity_type', activityType);
        formData.append('starts_at', startsDateTime);
        formData.append('due_at', dueDateTime);
        
        const response = await fetch('/quizyall/backend/assignments/create_assignment.php', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const text = await response.text();
        console.log('Response text:', text);
        
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('Failed to parse JSON:', e);
            console.error('Response was:', text);
            throw new Error('Server returned invalid response. Check console for details.');
        }
        
        if (data.success) {
            // Redirect to activity results page with assignment ID
            window.location.href = `/quizyall/activity-results?id=${data.assignment_id}`;
        } else {
            alert(data.message || 'Failed to create assignment');
            assignBtn.disabled = false;
            assignBtn.textContent = originalText;
        }
    } catch (error) {
        console.error('Error creating assignment:', error);
        alert('Error creating assignment: ' + error.message + '\n\nCheck browser console for details.');
        const assignBtn = document.getElementById('assignBtn');
        if (assignBtn) {
            assignBtn.disabled = false;
            assignBtn.textContent = 'Assign';
        }
    }
}

// Update assignment
async function updateAssignment() {
    if (!currentAssignmentId) return;
    
    const setId = document.getElementById('selectedSetId').value;
    const title = document.getElementById('activityTitle').value.trim();
    const note = document.getElementById('activityNote').value.trim();
    const activityType = document.querySelector('input[name="activityType"]:checked').value;
    const startsAt = document.getElementById('activityStarts').value;
    const dueAt = document.getElementById('activityDue').value;
    
    // Validation
    if (!setId) {
        alert('Please select a flashcard set');
        return;
    }
    
    if (!title) {
        alert('Please enter a title');
        return;
    }
    
    if (!startsAt || !dueAt) {
        alert('Please select start and due dates');
        return;
    }
    
    // Convert datetime-local to MySQL format
    const startsDateTime = new Date(startsAt).toISOString().slice(0, 19).replace('T', ' ');
    const dueDateTime = new Date(dueAt).toISOString().slice(0, 19).replace('T', ' ');
    
    try {
        const formData = new FormData();
        formData.append('id', currentAssignmentId);
        formData.append('set_id', setId);
        formData.append('title', title);
        formData.append('note', note);
        formData.append('activity_type', activityType);
        formData.append('starts_at', startsDateTime);
        formData.append('due_at', dueDateTime);
        
        const response = await fetch('/quizyall/backend/assignments/update_assignment.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Redirect to activity results page with assignment ID
            window.location.href = `/quizyall/activity-results?id=${currentAssignmentId}`;
        } else {
            alert(data.message || 'Failed to update assignment');
        }
    } catch (error) {
        console.error('Error updating assignment:', error);
        alert('Error updating assignment');
    }
}

// Delete assignment
async function deleteAssignment() {
    if (!currentAssignmentId) return;
    
    if (!confirm('Are you sure you want to delete this assignment?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('id', currentAssignmentId);
        
        const response = await fetch('/quizyall/backend/assignments/delete_assignment.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Assignment deleted successfully!');
            window.location.href = '/quizyall/assign-activity';
        } else {
            alert(data.message || 'Failed to delete assignment');
        }
    } catch (error) {
        console.error('Error deleting assignment:', error);
        alert('Error deleting assignment');
    }
}

// Helper functions
function formatDateTimeLocal(date) {
    const d = new Date(date);
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    const hours = String(d.getHours()).padStart(2, '0');
    const minutes = String(d.getMinutes()).padStart(2, '0');
    return `${year}-${month}-${day}T${hours}:${minutes}`;
}

function escapeHtml(text) {
    const d = document.createElement('div');
    d.textContent = text ?? '';
    return d.innerHTML;
}
</script>

</body>

</html>