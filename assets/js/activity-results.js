// Activity Results Page JavaScript

document.addEventListener('DOMContentLoaded', function () {
    // Get activity details from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const title = urlParams.get('title') || 'biology chapter 2 activity';
    const content = urlParams.get('content') || 'biology chapter 2';
    const type = urlParams.get('type') || 'Learn';
    const due = urlParams.get('due') || '12/21/2025 11:59 PM';

    // Format activity type for display
    const typeMap = {
        'learn': 'Learn',
        'flashcards': 'Flashcards',
        'test': 'Test',
        'match': 'Match'
    };

    // Format date for display
    function formatDateForDisplay(dateString) {
        try {
            const date = new Date(dateString);
            if (isNaN(date.getTime())) {
                // If date parsing fails, try parsing the format "MM/DD/YYYY HH:MM AM/PM"
                const parts = dateString.match(/(\d+)\/(\d+)\/(\d+)\s+(\d+):(\d+)\s+(AM|PM)/i);
                if (parts) {
                    let month = parseInt(parts[1]) - 1;
                    let day = parseInt(parts[2]);
                    let year = parseInt(parts[3]);
                    let hours = parseInt(parts[4]);
                    let minutes = parseInt(parts[5]);
                    let ampm = parts[6].toUpperCase();
                    
                    if (ampm === 'PM' && hours !== 12) hours += 12;
                    if (ampm === 'AM' && hours === 12) hours = 0;
                    
                    const dateObj = new Date(year, month, day, hours, minutes);
                    const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                                  'July', 'August', 'September', 'October', 'November', 'December'];
                    const dayNum = dateObj.getDate();
                    const monthName = months[dateObj.getMonth()];
                    const yearNum = dateObj.getFullYear();
                    const hours12 = dateObj.getHours() % 12 || 12;
                    const minutesStr = String(dateObj.getMinutes()).padStart(2, '0');
                    const ampmStr = dateObj.getHours() >= 12 ? 'pm' : 'am';
                    return `${dayNum} ${monthName} ${yearNum} at ${hours12}:${minutesStr} ${ampmStr}`;
                }
                return dateString; // Return original if can't parse
            }
            const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                          'July', 'August', 'September', 'October', 'November', 'December'];
            const day = date.getDate();
            const month = months[date.getMonth()];
            const year = date.getFullYear();
            const hours = date.getHours() % 12 || 12;
            const minutes = String(date.getMinutes()).padStart(2, '0');
            const ampm = date.getHours() >= 12 ? 'pm' : 'am';
            return `${day} ${month} ${year} at ${hours}:${minutes} ${ampm}`;
        } catch (e) {
            console.error('Error formatting date:', e);
            return dateString;
        }
    }

    // Set page content
    const activityTitleEl = document.getElementById('activityTitle');
    const activityContentEl = document.getElementById('activityContent');
    const activityTypeEl = document.getElementById('activityType');
    const activityDueDateEl = document.getElementById('activityDueDate');
    
    if (activityTitleEl) activityTitleEl.textContent = title;
    if (activityContentEl) activityContentEl.textContent = content;
    if (activityTypeEl) activityTypeEl.textContent = typeMap[type.toLowerCase()] || type;
    if (activityDueDateEl) activityDueDateEl.textContent = formatDateForDisplay(due);

    // Generate random code
    function generateActivityCode() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        let code = '';
        for (let i = 0; i < 6; i++) {
            code += chars.charAt(Math.floor(Math.random() * chars.length));
            if (i < 5) code += ' ';
        }
        return code;
    }

    // Set activity code
    const activityCodeEl = document.getElementById('activityCode');
    if (activityCodeEl) {
        activityCodeEl.textContent = generateActivityCode();
    }
});

// Copy URL function
window.copyActivityUrl = function() {
    const urlEl = document.getElementById('activityUrl');
    if (!urlEl) return;
    
    const url = urlEl.textContent;
    navigator.clipboard.writeText(`https://${url}`).then(function() {
        const btn = event.target.closest('button');
        if (btn) {
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check"></i> <span>Copied!</span>';
            setTimeout(function() {
                btn.innerHTML = originalText;
            }, 2000);
        }
    }).catch(function(err) {
        console.error('Failed to copy URL:', err);
        // Fallback: select text
        if (urlEl) {
            const range = document.createRange();
            range.selectNode(urlEl);
            window.getSelection().removeAllRanges();
            window.getSelection().addRange(range);
            alert('URL copied: ' + url);
        }
    });
};

