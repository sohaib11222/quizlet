// User Limits Settings JavaScript

document.addEventListener('DOMContentLoaded', function () {
    console.log('User Limits Settings page loaded');

    // Load saved limits from localStorage (simulating backend)
    loadUserLimits();

    // Add input validation
    const limitInputs = document.querySelectorAll('.admin-limit-input');
    limitInputs.forEach(input => {
        input.addEventListener('change', function () {
            const value = parseInt(this.value);
            const max = parseInt(this.getAttribute('max'));
            const min = parseInt(this.getAttribute('min'));

            if (value > max) {
                this.value = max;
                showNotification('Value cannot exceed maximum limit', 'warning');
            } else if (value < min) {
                this.value = min;
                showNotification('Value cannot be negative', 'warning');
            }
        });
    });
});

// Load user limits (simulating backend fetch)
function loadUserLimits() {
    const savedLimits = localStorage.getItem('userLimits');
    if (savedLimits) {
        const limits = JSON.parse(savedLimits);
        document.getElementById('setsLimit').value = limits.sets || 50;
        document.getElementById('foldersLimit').value = limits.folders || 20;
        document.getElementById('quizzesLimit').value = limits.quizzes || 30;
        document.getElementById('studentSetsLimit').value = limits.studentSets || 30;
        document.getElementById('studentFoldersLimit').value = limits.studentFolders || 10;
        document.getElementById('studentQuizzesLimit').value = limits.studentQuizzes || 15;
        document.getElementById('teacherSetsLimit').value = limits.teacherSets || 100;
        document.getElementById('teacherFoldersLimit').value = limits.teacherFolders || 50;
        document.getElementById('teacherQuizzesLimit').value = limits.teacherQuizzes || 75;
    }
}

// Save user limits
window.saveUserLimits = function () {
    const limits = {
        sets: parseInt(document.getElementById('setsLimit').value),
        folders: parseInt(document.getElementById('foldersLimit').value),
        quizzes: parseInt(document.getElementById('quizzesLimit').value),
        studentSets: parseInt(document.getElementById('studentSetsLimit').value),
        studentFolders: parseInt(document.getElementById('studentFoldersLimit').value),
        studentQuizzes: parseInt(document.getElementById('studentQuizzesLimit').value),
        teacherSets: parseInt(document.getElementById('teacherSetsLimit').value),
        teacherFolders: parseInt(document.getElementById('teacherFoldersLimit').value),
        teacherQuizzes: parseInt(document.getElementById('teacherQuizzesLimit').value)
    };

    // Save to localStorage (simulating backend save)
    localStorage.setItem('userLimits', JSON.stringify(limits));

    showNotification('User limits saved successfully!', 'success');

    // In a real application, this would make an API call:
    // fetch('/api/admin/user-limits', {
    //     method: 'POST',
    //     headers: { 'Content-Type': 'application/json' },
    //     body: JSON.stringify(limits)
    // });
};

// Reset to default limits
window.resetUserLimits = function () {
    if (confirm('Are you sure you want to reset all limits to default values?')) {
        document.getElementById('setsLimit').value = 50;
        document.getElementById('foldersLimit').value = 20;
        document.getElementById('quizzesLimit').value = 30;
        document.getElementById('studentSetsLimit').value = 30;
        document.getElementById('studentFoldersLimit').value = 10;
        document.getElementById('studentQuizzesLimit').value = 15;
        document.getElementById('teacherSetsLimit').value = 100;
        document.getElementById('teacherFoldersLimit').value = 50;
        document.getElementById('teacherQuizzesLimit').value = 75;

        showNotification('Limits reset to default values', 'info');
    }
};

// Show notification
function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `admin-notification admin-notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#10b981' : type === 'warning' ? '#f59e0b' : '#3b82f6'};
        color: #ffffff;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

