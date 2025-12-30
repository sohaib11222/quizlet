// Class View JavaScript

// Redirect if URL contains .html
if (window.location.href.includes('class-view.html')) {
    const newUrl = window.location.href.replace('class-view.html', 'class-view.php');
    window.location.replace(newUrl);
}

// Load class data from URL parameters
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const className = urlParams.get('name') || 'helo';
    const classSchool = urlParams.get('school') || 'Cathedral High Scool • Lahore';

    const classNameEl = document.getElementById('className');
    const classSchoolEl = document.getElementById('classSchool');
    
    if (classNameEl) {
        classNameEl.textContent = className;
    }
    if (classSchoolEl) {
        classSchoolEl.textContent = classSchool;
    }
});

// Hide banner
window.hideBanner = function () {
    const banner = document.getElementById('classBanner');
    if (banner) {
        banner.style.display = 'none';
    }
};

// Toggle context menu
window.toggleContextMenu = function () {
    const menu = document.getElementById('contextMenu');
    if (menu) {
        menu.classList.toggle('show');
    }
};

// Close context menu when clicking outside
document.addEventListener('click', function (event) {
    const menu = document.getElementById('contextMenu');
    const btn = event.target.closest('.class-action-btn');
    if (menu && !btn && !menu.contains(event.target)) {
        menu.classList.remove('show');
    }
});

// Copy link
window.copyLink = function () {
    const link = window.location.href;
    navigator.clipboard.writeText(link).then(() => {
        alert('Link copied to clipboard!');
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = link;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('Link copied to clipboard!');
    });
};

// Update send button state
document.addEventListener('DOMContentLoaded', function () {
    const emailInput = document.getElementById('emailInput');
    const sendBtn = document.getElementById('sendInvitationsBtn');
    
    if (emailInput && sendBtn) {
        emailInput.addEventListener('input', function () {
            const emailInputValue = this.value.trim();
            if (emailInputValue) {
                sendBtn.classList.add('active');
            } else {
                sendBtn.classList.remove('active');
            }
        });
    }
});

// Send invitations
window.sendInvitations = function () {
    const emailInput = document.getElementById('emailInput');
    const sendBtn = document.getElementById('sendInvitationsBtn');
    
    if (emailInput && sendBtn) {
        const emailInputValue = emailInput.value.trim();
        if (emailInputValue) {
            alert('Invitations sent successfully!');
            emailInput.value = '';
            sendBtn.classList.remove('active');
        }
    }
};

