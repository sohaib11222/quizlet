// Dashboard Global JavaScript

// Load notification count in sidebar
async function loadNotificationCount() {
    try {
        const response = await fetch('/quizyall/backend/notifications/get_unread_count.php');
        const data = await response.json();

        if (data.success) {
            const count = data.count || 0;
            const badge = document.getElementById('notificationBadge');
            if (badge) {
                if (count > 0) {
                    badge.textContent = count > 99 ? '99+' : count;
                    badge.style.display = 'flex';
                } else {
                    badge.style.display = 'none';
                }
            }
        }
    } catch (error) {
        console.error('Error loading notification count:', error);
    }
}

// Load notification count on page load
document.addEventListener('DOMContentLoaded', function () {
    loadNotificationCount();
    // Refresh count every 30 seconds
    setInterval(loadNotificationCount, 30000);
});

// Load recent items (folders and flashcard sets) from database
async function loadRecentItems() {
    try {
        const response = await fetch('/quizyall/backend/get_recent_items.php?limit=10');
        const data = await response.json();

        if (data.success && data.items && data.items.length > 0) {
            const recentsList = document.querySelector('.recents-list');

            if (!recentsList) return;

            // Clear existing items
            recentsList.innerHTML = '';

            // Create items for each recent item
            data.items.forEach((item) => {
                const recentItem = document.createElement('a');

                if (item.type === 'folder') {
                    recentItem.href = '/quizyall/folder-view?folder_id=' + item.id;
                    recentItem.className = 'recent-item';
                    recentItem.innerHTML = `
                        <i class="bi bi-folder recent-icon"></i>
                        <div class="recent-content">
                            <div class="recent-title">${escapeHtml(item.title)}</div>
                            <div class="recent-meta">${item.meta || 'Folder • by you'}</div>
                        </div>
                    `;
                } else {
                    // Flashcard set
                    recentItem.href = '/quizyall/flashcard-view?set_id=' + item.id;
                    recentItem.className = 'recent-item';
                    recentItem.innerHTML = `
                        <i class="bi bi-card-text recent-icon"></i>
                        <div class="recent-content">
                            <div class="recent-title">${escapeHtml(item.title)}</div>
                            <div class="recent-meta">${item.meta || (item.card_count + ' cards • by you')}</div>
                        </div>
                    `;
                }

                recentsList.appendChild(recentItem);
            });

            console.log('Loaded', data.items.length, 'recent items');
        } else {
            console.log('No recent items found');
            // Show empty state
            const recentsList = document.querySelector('.recents-list');
            if (recentsList) {
                recentsList.innerHTML = `
                    <div style="text-align: center; padding: 2rem; color: #8b8b9f;">
                        <p>No recent items</p>
                        <p style="font-size: 0.875rem; margin-top: 0.5rem;">Create flashcards or folders to see them here</p>
                    </div>
                `;
            }
        }
    } catch (error) {
        console.error('Error loading recent items:', error);
    }
}

// Load flashcard sets from database for "Jump back in" section
async function loadJumpBackFlashcards() {
    try {
        const response = await fetch('/quizyall/backend/flashcards/get_sets.php?limit=10');
        const data = await response.json();

        if (data.success && data.sets && data.sets.length > 0) {
            const jumpBackCards = document.getElementById('jumpBackCards');
            const jumpBackPagination = document.getElementById('jumpBackPagination');

            if (!jumpBackCards) return;

            // Clear existing cards
            jumpBackCards.innerHTML = '';

            // Create cards for each flashcard set
            data.sets.forEach((set, index) => {
                const cardItem = document.createElement('div');
                cardItem.className = `jump-back-card-item ${index === 0 ? 'active' : ''}`;

                // Calculate progress (for now, default to 0% - can be enhanced with actual progress tracking)
                const progress = 0; // TODO: Get actual progress from database
                const progressPercent = Math.round(progress);

                cardItem.innerHTML = `
                    <div class="jump-back-card">
                        <div class="card-menu-wrapper">
                            <button class="card-menu-btn">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                        </div>
                        <div style="flex: 1; position: relative; z-index: 2;">
                            <h3 style="color: #ffffff; font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; text-transform: lowercase;">${escapeHtml(set.title || 'Untitled')}</h3>
                            <div class="card-progress">
                                <div class="progress-bar-container">
                                    <div class="progress-bar" style="width: ${progressPercent}%;"></div>
                                </div>
                                <div class="progress-text">${progressPercent}% of questions completed</div>
                            </div>
                            <a href="/quizyall/learn?set_id=${set.id}" style="display: inline-block; padding: 0.875rem 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 1rem; margin-top: 1rem;">Continue</a>
                        </div>
                        <div style="position: absolute; right: 0; top: 0; bottom: 0; width: 50%; z-index: 1; pointer-events: none; overflow: hidden; display: flex; align-items: center; justify-content: flex-end;">
                            <img src="/quizyall/assets/admin/images/progress-hero-FC-swipe-dark.png" alt="Progress Hero" style="height: 80%; width: auto; object-fit: contain; margin-top: 100px; max-width: 100%;">
                        </div>
                    </div>
                `;

                jumpBackCards.appendChild(cardItem);
            });

            // Update pagination dots
            if (jumpBackPagination) {
                jumpBackPagination.innerHTML = '';
                for (let i = 0; i < Math.min(data.sets.length, 3); i++) {
                    const dot = document.createElement('button');
                    dot.className = `pagination-dot ${i === 0 ? 'active' : ''}`;
                    jumpBackPagination.appendChild(dot);
                }
            }

            console.log('Loaded', data.sets.length, 'flashcard sets for Jump back in section');
        } else {
            console.log('No flashcard sets found');
            // Show empty state or keep default cards
        }
    } catch (error) {
        console.error('Error loading flashcard sets:', error);
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', function () {
    console.log('Dashboard.js loaded');

    // Load flashcard sets for "Jump back in" section
    loadJumpBackFlashcards();

    // Load recent items (folders and flashcard sets)
    loadRecentItems();

    // Sidebar Toggle
    const menuToggleBtn = document.querySelector('.menu-toggle-btn');
    const sidebar = document.querySelector('.dashboard-sidebar');
    const mainContent = document.querySelector('.dashboard-main');
    const footer = document.querySelector('.dashboard-footer');

    if (menuToggleBtn && sidebar && mainContent) {
        menuToggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Menu toggle clicked');
            sidebar.classList.toggle('closed');
            mainContent.classList.toggle('sidebar-closed');
            if (footer) {
                footer.classList.toggle('sidebar-closed');
            }
        });
    }

    // Profile Dropdown Toggle
    const profileIcon = document.getElementById('profileIcon');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileIcon && profileDropdown) {
        profileIcon.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Profile icon clicked');
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (profileIcon && profileDropdown &&
                !profileIcon.contains(e.target) &&
                !profileDropdown.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });

        // Prevent dropdown from closing when clicking inside it
        profileDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // Search functionality
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                const query = e.target.value.trim();
                if (query) {
                    window.location.href = '/quizyall/search?q=' + encodeURIComponent(query);
                }
            }
        });
    }

    // Show/hide Teacher Action Buttons based on account type
    const accountType = localStorage.getItem('accountType') || 'Student';
    const teacherActionsSection = document.getElementById('teacherActionsSection');

    if (teacherActionsSection) {
        if (accountType === 'Teacher') {
            teacherActionsSection.style.display = 'block';
            console.log('Teacher actions section shown');
        } else {
            teacherActionsSection.style.display = 'none';
            console.log('Teacher actions section hidden');
        }
    }

    // Teacher dropdown functionality
    const createContentBtn = document.getElementById('createContentBtn');
    const playClassGamesBtn = document.getElementById('playClassGamesBtn');

    if (createContentBtn) {
        const createDropdown = createContentBtn.nextElementSibling;
        if (createDropdown && createDropdown.classList.contains('teacher-dropdown-menu')) {
            createContentBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const wrapper = createContentBtn.closest('.teacher-dropdown-wrapper');
                if (wrapper) {
                    wrapper.classList.toggle('active');
                }
            });
        }
    }

    if (playClassGamesBtn) {
        const gamesDropdown = document.getElementById('playClassGamesDropdown');
        if (gamesDropdown) {
            playClassGamesBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const wrapper = playClassGamesBtn.closest('.teacher-dropdown-wrapper');
                if (wrapper) {
                    wrapper.classList.toggle('active');
                }
            });
        }
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.teacher-dropdown-wrapper')) {
            document.querySelectorAll('.teacher-dropdown-wrapper').forEach(wrapper => {
                wrapper.classList.remove('active');
            });
        }
    });
});

// Page Navigation Functions

// Show Home Page
window.showHomePage = function (event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    console.log('showHomePage called');

    // Check if we're on the dashboard page
    const isDashboardPage = window.location.pathname.includes('dashboard') || window.location.pathname.endsWith('/dashboard');

    // If not on dashboard page, navigate to it
    if (!isDashboardPage) {
        window.location.href = '/quizyall/dashboard';
        return false;
    }

    // Hide favorites
    const favoritesSection = document.getElementById('favoritesSection');
    if (favoritesSection) {
        favoritesSection.style.display = 'none';
    }

    // Show all home sections (use querySelectorAll to get all instances)
    const jumpBackSection = document.querySelector('.jump-back-section');
    const recentsSection = document.querySelector('.recents-section');
    const gameSections = document.querySelectorAll('.game-section');
    const staffPicksSection = document.querySelector('.staff-picks-section');
    const personalizeSection = document.querySelector('.personalize-section');
    const advertisementSections = document.querySelectorAll('.advertisement-section');
    const teacherActionsSection = document.getElementById('teacherActionsSection');

    if (jumpBackSection) jumpBackSection.style.display = 'block';
    if (recentsSection) recentsSection.style.display = 'block';
    gameSections.forEach(section => section.style.display = 'block');
    if (staffPicksSection) staffPicksSection.style.display = 'block';
    if (personalizeSection) personalizeSection.style.display = 'block';
    advertisementSections.forEach(section => section.style.display = 'block');

    // Show teacher actions if account type is Teacher
    const accountType = localStorage.getItem('accountType') || 'Student';
    if (teacherActionsSection && accountType === 'Teacher') {
        teacherActionsSection.style.display = 'block';
    }

    // Update active nav items
    const homeNavItem = document.getElementById('homeNavItem');
    const favoritesNavItem = document.getElementById('favoritesNavItem');

    if (homeNavItem) homeNavItem.classList.add('active');
    if (favoritesNavItem) favoritesNavItem.classList.remove('active');

    console.log('Home page shown');
    return false;
};

// Show Favorites Page
window.showFavoritesPage = function (event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    console.log('showFavoritesPage called');

    // Check if we're on the dashboard page
    const isDashboardPage = window.location.pathname.includes('dashboard') || window.location.pathname.endsWith('/dashboard');

    // If not on dashboard page, navigate to it
    if (!isDashboardPage) {
        window.location.href = '/quizyall/dashboard';
        return false;
    }

    // Show favorites section
    const favoritesSection = document.getElementById('favoritesSection');
    if (favoritesSection) {
        favoritesSection.style.display = 'block';
        console.log('Favorites section shown');
    } else {
        console.error('Favorites section not found');
    }

    // Hide all home sections (use querySelectorAll to get all instances)
    const jumpBackSection = document.querySelector('.jump-back-section');
    const recentsSection = document.querySelector('.recents-section');
    const gameSections = document.querySelectorAll('.game-section');
    const staffPicksSection = document.querySelector('.staff-picks-section');
    const personalizeSection = document.querySelector('.personalize-section');
    const advertisementSections = document.querySelectorAll('.advertisement-section');
    const teacherActionsSection = document.getElementById('teacherActionsSection');

    if (jumpBackSection) jumpBackSection.style.display = 'none';
    if (recentsSection) recentsSection.style.display = 'none';
    gameSections.forEach(section => section.style.display = 'none');
    if (staffPicksSection) staffPicksSection.style.display = 'none';
    if (personalizeSection) personalizeSection.style.display = 'none';
    advertisementSections.forEach(section => section.style.display = 'none');
    if (teacherActionsSection) teacherActionsSection.style.display = 'none';

    // Update active nav items
    const homeNavItem = document.getElementById('homeNavItem');
    const favoritesNavItem = document.getElementById('favoritesNavItem');

    if (homeNavItem) homeNavItem.classList.remove('active');
    if (favoritesNavItem) favoritesNavItem.classList.add('active');

    // Load favorites (always refresh)
    loadFavorites(true);

    console.log('Favorites page shown');
    return false;
};

// Load Favorites
async function loadFavorites(forceRefresh = false) {
    const favoritesList = document.getElementById('favoritesList');
    if (!favoritesList) return;

    // Check if already loaded (unless force refresh)
    if (!forceRefresh && favoritesList.children.length > 0) {
        return;
    }

    // Show loading state
    favoritesList.innerHTML = `
        <div style="text-align: center; padding: 3rem; color: #8b8b9f;">
            <i class="bi bi-hourglass-split" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p style="font-size: 0.875rem;">Loading favorites...</p>
        </div>
    `;

    try {
        const response = await fetch('/quizyall/backend/favorites/get_favorites.php');
        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message || 'Failed to load favorites');
        }

        const favorites = data.favorites || [];

        if (favorites.length === 0) {
            favoritesList.innerHTML = `
                <div style="text-align: center; padding: 3rem; color: #8b8b9f;">
                    <i class="bi bi-star" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p style="font-size: 1.125rem; margin-bottom: 0.5rem;">No favorites yet</p>
                    <p style="font-size: 0.875rem;">Start adding flashcard sets to your favorites to see them here</p>
                </div>
            `;
            return;
        }

        // Display favorites
        favoritesList.innerHTML = favorites.map(fav => {
            const cardCountText = fav.card_count === 1 ? '1 term' : `${fav.card_count} terms`;
            return `
                <a href="/quizyall/flashcard-view?set_id=${fav.id}" class="recent-item">
                    <i class="bi bi-card-text recent-icon"></i>
                    <div class="recent-content">
                        <div class="recent-title">${escapeHtml(fav.title)}</div>
                        <div class="recent-meta">${cardCountText} • by ${escapeHtml(fav.creator)}</div>
                    </div>
                    <button class="favorite-btn active" onclick="removeFavorite(${fav.id}, event); event.stopPropagation();">
                        <i class="bi bi-star-fill"></i>
                    </button>
                </a>
            `;
        }).join('');
    } catch (error) {
        console.error('Error loading favorites:', error);
        favoritesList.innerHTML = `
            <div style="text-align: center; padding: 3rem; color: #ef4444;">
                <i class="bi bi-exclamation-triangle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <p style="font-size: 0.875rem;">Error loading favorites. Please try again.</p>
            </div>
        `;
    }
}

// Remove from favorites
window.removeFavorite = async function (setId, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    if (!confirm('Are you sure you want to remove this from favorites?')) {
        return;
    }

    try {
        const formData = new FormData();
        formData.append('set_id', setId);

        const response = await fetch('/quizyall/backend/favorites/remove_favorite.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Reload favorites list
            loadFavorites();
            console.log('Favorite removed');
        } else {
            alert(data.message || 'Failed to remove favorite');
        }
    } catch (error) {
        console.error('Error removing favorite:', error);
        alert('An error occurred. Please try again.');
    }
};

// Modal Functions for Dashboard

// Study Guide Modal
window.showStudyGuideModal = function () {
    const modal = document.getElementById('studyGuideModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
};

window.closeStudyGuideModal = function () {
    const modal = document.getElementById('studyGuideModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
};

// Practice Test Modal
window.showPracticeTestModal = function () {
    const modal = document.getElementById('practiceTestModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
};

window.closePracticeTestModal = function () {
    const modal = document.getElementById('practiceTestModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
};

// Blast Modal
window.showBlastModal = function () {
    const modal = document.getElementById('blastModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
};

window.closeBlastModal = function () {
    const modal = document.getElementById('blastModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
};

window.startBlastGame = function () {
    const selectedSet = document.querySelector('input[name="flashcardSet"]:checked');
    if (selectedSet) {
        const setId = selectedSet.value;
        localStorage.setItem('currentFlashcardSetId', setId);
        window.location.href = '/quizyall/blast';
    } else {
        alert('Please select a flashcard set');
    }
};

// Live Modal
window.showLiveModal = function () {
    const modal = document.getElementById('liveModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
};

window.closeLiveModal = function () {
    const modal = document.getElementById('liveModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
};

window.startLiveGame = function () {
    const selectedSet = document.querySelector('input[name="liveFlashcardSet"]:checked');
    if (selectedSet) {
        const setId = selectedSet.value;
        localStorage.setItem('currentFlashcardSetId', setId);
        window.location.href = '/quizyall/quizlet-live';
    } else {
        alert('Please select a flashcard set');
    }
};

// Blast Live Modal
window.showBlastLiveModal = function () {
    const modal = document.getElementById('blastLiveModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
};

window.closeBlastLiveModal = function () {
    const modal = document.getElementById('blastLiveModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
};

window.startBlastLiveGame = function () {
    const selectedSet = document.querySelector('input[name="blastLiveFlashcardSet"]:checked');
    if (selectedSet) {
        const setId = selectedSet.value;
        localStorage.setItem('currentFlashcardSetId', setId);
        window.location.href = '/quizyall/blast-live';
    } else {
        alert('Please select a flashcard set');
    }
};

// Close modals when clicking outside
document.addEventListener('click', function (e) {
    // Study Guide Modal
    const studyGuideModal = document.getElementById('studyGuideModal');
    if (studyGuideModal && e.target === studyGuideModal) {
        closeStudyGuideModal();
    }

    // Practice Test Modal
    const practiceTestModal = document.getElementById('practiceTestModal');
    if (practiceTestModal && e.target === practiceTestModal) {
        closePracticeTestModal();
    }

    // Blast Modal
    const blastModal = document.getElementById('blastModal');
    if (blastModal && e.target === blastModal) {
        closeBlastModal();
    }

    // Live Modal
    const liveModal = document.getElementById('liveModal');
    if (liveModal && e.target === liveModal) {
        closeLiveModal();
    }

    // Blast Live Modal
    const blastLiveModal = document.getElementById('blastLiveModal');
    if (blastLiveModal && e.target === blastLiveModal) {
        closeBlastLiveModal();
    }
});

