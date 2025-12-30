// Search Page JavaScript

// Redirect if URL contains .html
if (window.location.href.includes('search.html')) {
    const newUrl = window.location.href.replace('search.html', 'search.php');
    window.location.replace(newUrl);
}

// Search by subject
window.searchBySubject = function (subject) {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.value = subject;
        // You can add search functionality here
        console.log('Searching for:', subject);
    }
};

// Handle search input
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    console.log('Searching for:', query);
                    // Add search functionality here
                }
            }
        });
    }
});

