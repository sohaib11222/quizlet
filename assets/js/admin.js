// Admin Dashboard JavaScript

// Wait for DOM and dashboard.js to be ready
document.addEventListener('DOMContentLoaded', function () {
    // Profile dropdown toggle
    const profileIcon = document.getElementById('profileIcon');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileIcon && profileDropdown) {
        profileIcon.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            if (!profileIcon.contains(event.target) && !profileDropdown.contains(event.target)) {
                profileDropdown.classList.remove('show');
            }
        });
    }

    // Sidebar toggle - override dashboard.js handler if needed
    setTimeout(function () {
        const menuToggle = document.querySelector('.menu-toggle-btn');
        const sidebar = document.querySelector('.dashboard-sidebar');
        const mainContent = document.querySelector('.dashboard-main');

        if (menuToggle && sidebar && mainContent) {
            // Remove existing listeners by cloning
            const newToggle = menuToggle.cloneNode(true);
            menuToggle.parentNode.replaceChild(newToggle, menuToggle);

            // Add fresh event listener
            newToggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                sidebar.classList.toggle('closed');
                mainContent.classList.toggle('sidebar-closed');
            });
        }
    }, 100);
});

