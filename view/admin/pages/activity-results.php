<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>


    <!-- Main Content -->
    <main class="activity-results-main">
        <div class="container-fluid" style="max-width: 1200px; margin: 0 auto; padding: 2rem;">
            <!-- Page Header -->
            <div class="activity-results-header mb-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h1 class="activity-results-title mb-2" id="activityTitle">biology chapter 2 activity</h1>
                        <p class="activity-results-subtitle mb-0" id="activityDetails">
                            <span id="activityContent">biology chapter 2</span> • 
                            <span id="activityType">Learn</span> • 
                            Due <span id="activityDueDate">21 December 2025 at 11:59 pm</span>
                        </p>
                    </div>
                    <button class="activity-results-menu-btn">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                </div>
            </div>

            <!-- Share this activity Section -->
            <div class="activity-share-section mb-5">
                <h2 class="activity-section-title mb-4">Share this activity</h2>
                
                <div class="activity-share-item mb-4">
                    <div class="activity-share-label mb-2">Students go to this URL to join</div>
                    <div class="d-flex gap-2 align-items-center">
                        <div class="activity-share-field" id="activityUrl">quizlet.com/join-activity</div>
                        <button class="activity-share-btn" onclick="copyActivityUrl(event)">
                            <i class="bi bi-link-45deg"></i>
                            <span>Copy link</span>
                        </button>
                    </div>
                </div>

                <div class="activity-share-item mb-4">
                    <div class="activity-share-label mb-2">Students enter this code to join</div>
                    <div class="d-flex gap-2 align-items-center">
                        <div class="activity-share-code" id="activityCode">A V L G C 7</div>
                        <button class="activity-share-btn activity-share-qr-btn">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <rect x="2" y="2" width="6" height="6" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <rect x="12" y="2" width="6" height="6" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <rect x="2" y="12" width="6" height="6" stroke="currentColor" stroke-width="1.5" fill="none"/>
                                <rect x="12" y="12" width="6" height="6" stroke="currentColor" stroke-width="1.5" fill="none"/>
                            </svg>
                            <span>Scan code</span>
                        </button>
                    </div>
                </div>

                <div class="activity-share-divider">
                    <hr class="activity-divider-line">
                    <span class="activity-divider-text">OR</span>
                    <hr class="activity-divider-line">
                </div>

                <div class="activity-share-buttons">
                    <button class="activity-share-option-btn" onclick="showShareEmailModal()">
                        <i class="bi bi-envelope"></i>
                        <span>Share with email</span>
                    </button>
                    <button class="activity-share-option-btn">
                        <i class="bi bi-bell"></i>
                        <span>Remind</span>
                    </button>
                </div>
            </div>

            <!-- Activity results Section -->
            <div class="activity-results-section">
                <div class="activity-results-header-section mb-4">
                    <h2 class="activity-section-title mb-2">Activity results</h2>
                    <p class="activity-results-description">Track progress here as students complete the assigned activity.</p>
                </div>

                <!-- Metrics -->
                <div class="activity-metrics mb-4">
                    <div class="activity-metric-item">
                        <span class="activity-metric-value" id="joinedCount">0</span>
                        <span class="activity-metric-label">joined</span>
                    </div>
                    <div class="activity-metric-item">
                        <span class="activity-metric-value" id="completedCount">0</span>
                        <span class="activity-metric-label">completed</span>
                    </div>
                    <div class="activity-metric-item">
                        <span class="activity-metric-value" id="inProgressCount">0</span>
                        <span class="activity-metric-label">in progress</span>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="activity-stat-card">
                            <div class="activity-stat-label">Average score</div>
                            <div class="activity-stat-value" id="averageScore">0%</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="activity-stat-card">
                            <div class="activity-stat-label">&lt;50% correct</div>
                            <div class="activity-stat-value" id="lowScore">0</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="activity-stat-card">
                            <div class="activity-stat-label">&gt;80% correct</div>
                            <div class="activity-stat-value" id="highScore">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Share Email Modal -->
    <div class="modal fade" id="shareEmailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background:#2E3856;border:1px solid #586380;border-radius:16px;">
                <div class="modal-header" style="border-bottom:1px solid #586380;">
                    <h5 class="text-white mb-0">Share activity via email</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" style="padding:1.5rem;">
                    <p class="text-white-50 mb-3">Enter email addresses to send the activity join link. Separate multiple emails with commas.</p>
                    <div class="mb-3">
                        <label class="text-white mb-2 d-block">Email addresses</label>
                        <textarea class="form-control " id="emailAddresses" rows="4" 
                            placeholder="email1@gmail.com" 
                            style="background:#0A092D;border:1px solid #586380;color:#fff; "></textarea>
                    </div>
                    <div id="emailStatus" class="mb-3" style="display:none;"></div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #586380;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="sendShareEmails()">Send</button>
                </div>
            </div>
        </div>
    </div>

<?php include "../layouts/script.php"; ?>

<script>
let currentAssignmentId = null;
let currentAssignmentData = null;

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Get assignment ID from URL
    const urlParams = new URLSearchParams(window.location.search);
    const assignmentId = urlParams.get('id');
    
    if (assignmentId) {
        currentAssignmentId = assignmentId;
        loadAssignmentData(assignmentId);
    } else {
        // If no ID, show error or redirect
        alert('Assignment ID not found');
        window.location.href = 'assignments-list.php';
    }
});

// Load assignment data
async function loadAssignmentData(assignmentId) {
    try {
        const response = await fetch(`/quizyall/backend/assignments/get_assignments.php?id=${assignmentId}`);
        const data = await response.json();
        
        if (data.success && data.assignment) {
            const assignment = data.assignment;
            currentAssignmentData = assignment; // Store for email sharing
            
            // Update page title
            document.getElementById('activityTitle').textContent = assignment.title;
            
            // Update activity details
            document.getElementById('activityContent').textContent = assignment.set_title;
            
            const activityTypeLabels = {
                'learn': 'Learn',
                'flashcards': 'Flashcards',
                'test': 'Test',
                'match': 'Match'
            };
            document.getElementById('activityType').textContent = activityTypeLabels[assignment.activity_type] || assignment.activity_type;
            
            // Format due date
            const dueDate = new Date(assignment.due_at);
            const formattedDueDate = dueDate.toLocaleDateString('en-US', { 
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: 'numeric',
                minute: '2-digit'
            });
            document.getElementById('activityDueDate').textContent = formattedDueDate;
            
            // Update share URL and code
            if (assignment.share_link) {
                const shareUrl = `${window.location.origin}/quizyall/join-activity?code=${assignment.share_link}`;
                document.getElementById('activityUrl').textContent = shareUrl;
                
                // Format code with spaces (e.g., "A V L G C 7")
                const codeFormatted = assignment.share_link.toUpperCase().split('').join(' ');
                document.getElementById('activityCode').textContent = codeFormatted;
            }
            
            // Load activity results/stats (placeholder for now)
            loadActivityStats(assignmentId);
        } else {
            alert('Assignment not found');
            window.location.href = '/quizyall/assignments-list';
        }
    } catch (error) {
        console.error('Error loading assignment:', error);
        alert('Error loading assignment data');
    }
}

// Load activity statistics
async function loadActivityStats(assignmentId) {
    try {
        const response = await fetch(`/quizyall/backend/assignments/get_activity_stats.php?assignment_id=${assignmentId}`);
        const data = await response.json();
        
        if (data.success && data.stats) {
            const stats = data.stats;
            
            // Update metrics
            document.getElementById('joinedCount').textContent = stats.joined || 0;
            document.getElementById('completedCount').textContent = stats.completed || 0;
            document.getElementById('inProgressCount').textContent = stats.in_progress || 0;
            
            // Update stats cards
            document.getElementById('averageScore').textContent = (stats.average_score || 0) + '%';
            document.getElementById('lowScore').textContent = stats.low_score_count || 0;
            document.getElementById('highScore').textContent = stats.high_score_count || 0;
        } else {
            // Set default values if stats not available
            document.getElementById('joinedCount').textContent = '0';
            document.getElementById('completedCount').textContent = '0';
            document.getElementById('inProgressCount').textContent = '0';
            document.getElementById('averageScore').textContent = '0%';
            document.getElementById('lowScore').textContent = '0';
            document.getElementById('highScore').textContent = '0';
        }
    } catch (error) {
        console.error('Error loading activity stats:', error);
        // Set default values on error
        document.getElementById('joinedCount').textContent = '0';
        document.getElementById('completedCount').textContent = '0';
        document.getElementById('inProgressCount').textContent = '0';
        document.getElementById('averageScore').textContent = '0%';
        document.getElementById('lowScore').textContent = '0';
        document.getElementById('highScore').textContent = '0';
    }
}

// Copy activity URL to clipboard
function copyActivityUrl(event) {
    event = event || window.event;
    const urlElement = document.getElementById('activityUrl');
    if (!urlElement) {
        alert('URL element not found');
        return;
    }
    
    const url = urlElement.textContent.trim();
    if (!url) {
        alert('No URL to copy');
        return;
    }
    
    // Try modern clipboard API first
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(() => {
            showCopySuccess(event);
        }).catch(err => {
            console.error('Clipboard API failed:', err);
            // Fallback to older method
            fallbackCopyTextToClipboard(url, event);
        });
    } else {
        // Fallback to older method
        fallbackCopyTextToClipboard(url, event);
    }
}

// Fallback copy method for older browsers
function fallbackCopyTextToClipboard(text, event) {
    const textArea = document.createElement("textarea");
    textArea.value = text;
    
    // Avoid scrolling to bottom
    textArea.style.top = "0";
    textArea.style.left = "0";
    textArea.style.position = "fixed";
    textArea.style.opacity = "0";
    textArea.style.pointerEvents = "none";
    
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    textArea.setSelectionRange(0, 99999); // For mobile devices
    
    try {
        const successful = document.execCommand('copy');
        document.body.removeChild(textArea);
        
        if (successful) {
            showCopySuccess(event);
        } else {
            // If execCommand fails, try selecting the URL element
            selectAndCopyUrlElement(event);
        }
    } catch (err) {
        console.error('Fallback copy failed:', err);
        document.body.removeChild(textArea);
        // Try selecting the URL element as last resort
        selectAndCopyUrlElement(event);
    }
}

// Alternative: Select the URL element text
function selectAndCopyUrlElement(event) {
    const urlElement = document.getElementById('activityUrl');
    if (!urlElement) return;
    
    const range = document.createRange();
    range.selectNodeContents(urlElement);
    const selection = window.getSelection();
    selection.removeAllRanges();
    selection.addRange(range);
    
    try {
        const successful = document.execCommand('copy');
        selection.removeAllRanges();
        if (successful) {
            showCopySuccess(event);
        } else {
            alert('Please manually copy the URL: ' + urlElement.textContent);
        }
    } catch (err) {
        selection.removeAllRanges();
        alert('Please manually copy the URL: ' + urlElement.textContent);
    }
}

// Show copy success feedback
function showCopySuccess(event) {
    // Find the button that was clicked
    let btn = null;
    if (event && event.target) {
        btn = event.target.closest('button');
    }
    
    // If we can't find it via event, find it by class
    if (!btn) {
        const buttons = document.querySelectorAll('.activity-share-btn');
        btn = buttons[0]; // Get the first copy button
    }
    
    if (btn) {
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check"></i> <span>Copied!</span>';
        btn.style.background = '#10b981';
        btn.style.borderColor = '#10b981';
        
        setTimeout(() => {
            btn.innerHTML = originalHTML;
            btn.style.background = '';
            btn.style.borderColor = '';
        }, 2000);
    }
}

// Show share email modal
function showShareEmailModal() {
    const modal = new bootstrap.Modal(document.getElementById('shareEmailModal'));
    modal.show();
    document.getElementById('emailAddresses').value = '';
    document.getElementById('emailStatus').style.display = 'none';
}

// Send share emails
async function sendShareEmails() {
    const emailInput = document.getElementById('emailAddresses');
    const emailStatus = document.getElementById('emailStatus');
    const emails = emailInput.value.trim();
    
    if (!emails) {
        emailStatus.style.display = 'block';
        emailStatus.className = 'alert alert-danger mb-3';
        emailStatus.textContent = 'Please enter at least one email address';
        return;
    }
    
    if (!currentAssignmentId || !currentAssignmentData) {
        alert('Assignment data not loaded');
        return;
    }
    
    // Parse email addresses (split by comma and clean)
    const emailList = emails.split(',')
        .map(email => email.trim())
        .filter(email => email.length > 0);
    
    if (emailList.length === 0) {
        emailStatus.style.display = 'block';
        emailStatus.className = 'alert alert-danger mb-3';
        emailStatus.textContent = 'Please enter valid email addresses';
        return;
    }
    
    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const invalidEmails = emailList.filter(email => !emailRegex.test(email));
    if (invalidEmails.length > 0) {
        emailStatus.style.display = 'block';
        emailStatus.className = 'alert alert-warning mb-3';
        emailStatus.textContent = 'Invalid email format: ' + invalidEmails.join(', ');
        return;
    }
    
    // Disable send button
    const sendBtn = document.querySelector('#shareEmailModal .btn-primary');
    const originalBtnText = sendBtn.textContent;
    sendBtn.disabled = true;
    sendBtn.textContent = 'Sending...';
    emailStatus.style.display = 'none';
    
    try {
        const formData = new FormData();
        formData.append('assignment_id', currentAssignmentId);
        formData.append('emails', JSON.stringify(emailList));
        
        const response = await fetch('/quizyall/backend/assignments/send_share_email.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            emailStatus.style.display = 'block';
            emailStatus.className = 'alert alert-success mb-3';
            emailStatus.innerHTML = `Successfully sent emails to ${data.sent} recipient(s). ${data.failed > 0 ? data.failed + ' failed.' : ''}`;
            
            // Clear input after successful send
            emailInput.value = '';
            
            // Close modal after 2 seconds
            setTimeout(() => {
                const modal = bootstrap.Modal.getInstance(document.getElementById('shareEmailModal'));
                if (modal) modal.hide();
            }, 2000);
        } else {
            emailStatus.style.display = 'block';
            emailStatus.className = 'alert alert-danger mb-3';
            emailStatus.textContent = data.message || 'Failed to send emails';
        }
    } catch (error) {
        console.error('Error sending emails:', error);
        emailStatus.style.display = 'block';
        emailStatus.className = 'alert alert-danger mb-3';
        emailStatus.textContent = 'Error sending emails. Please try again.';
    } finally {
        sendBtn.disabled = false;
        sendBtn.textContent = originalBtnText;
    }
}
</script>

</body>

</html>

