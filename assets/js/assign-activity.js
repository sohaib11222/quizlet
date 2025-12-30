// Assign Activity Page JavaScript

document.addEventListener('DOMContentLoaded', function () {
    // Get content name from URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const contentName = urlParams.get('content');
    if (contentName) {
        const assignContentNameEl = document.getElementById('assignContentName');
        if (assignContentNameEl) {
            assignContentNameEl.textContent = decodeURIComponent(contentName);
        }
    }

    // Initialize date pickers
    initializeDatePickers();
});

// Initialize date pickers
function initializeDatePickers() {
    // Set default dates
    const now = new Date();
    const tomorrow = new Date(now);
    tomorrow.setDate(tomorrow.getDate() + 1);
    tomorrow.setHours(23, 59, 0, 0);

    // Format dates
    const formatDate = (date) => {
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const year = date.getFullYear();
        const hours = date.getHours() % 12 || 12;
        const minutes = String(date.getMinutes()).padStart(2, '0');
        const ampm = date.getHours() >= 12 ? 'PM' : 'AM';
        return `${month}/${day}/${year} ${hours}:${minutes} ${ampm}`;
    };

    const activityStartsEl = document.getElementById('activityStarts');
    const activityDueEl = document.getElementById('activityDue');
    
    if (activityStartsEl) {
        activityStartsEl.value = formatDate(now);
    }
    if (activityDueEl) {
        activityDueEl.value = formatDate(tomorrow);
    }
}

// Assign activity function
window.assignActivity = function() {
    const activityTypeRadio = document.querySelector('input[name="activityType"]:checked');
    if (!activityTypeRadio) {
        alert('Please select an activity type');
        return;
    }
    
    const activityType = activityTypeRadio.value;
    const titleEl = document.getElementById('activityTitle');
    const noteEl = document.getElementById('activityNote');
    const startsEl = document.getElementById('activityStarts');
    const dueEl = document.getElementById('activityDue');
    const contentNameEl = document.getElementById('assignContentName');
    
    if (!titleEl || !startsEl || !dueEl || !contentNameEl) {
        console.error('Required form elements not found');
        return;
    }
    
    const title = titleEl.value;
    const note = noteEl ? noteEl.value : '';
    const starts = startsEl.value;
    const due = dueEl.value;
    const contentName = contentNameEl.textContent;

    // Navigate to activity results page with parameters
    const params = new URLSearchParams({
        title: title,
        content: contentName,
        type: activityType,
        starts: starts,
        due: due,
        note: note
    });
    window.location.href = 'activity-results.php?' + params.toString();
};

