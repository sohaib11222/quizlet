// Library Page JavaScript

document.addEventListener('DOMContentLoaded', function () {
    // Sidebar Toggle
    const menuToggleBtn = document.querySelector('.menu-toggle-btn');
    const sidebar = document.querySelector('.dashboard-sidebar');
    const mainContent = document.querySelector('.dashboard-main');
    const footer = document.querySelector('.dashboard-footer');

    if (menuToggleBtn && sidebar && mainContent) {
        menuToggleBtn.addEventListener('click', function () {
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
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!profileIcon.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.remove('show');
            }
        });

        // Prevent dropdown from closing when clicking inside it
        profileDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }

    // Load flashcard sets
    loadLibrarySets();
    
    // Load classes if Classes tab is active
    const classesTab = document.querySelector('.library-tab:nth-child(2)');
    if (classesTab && classesTab.classList.contains('active')) {
        loadLibraryClasses();
    }

    // Search functionality
    const searchInput = document.getElementById('librarySearchInput');
    if (searchInput) {
        searchInput.addEventListener('input', function (e) {
            const query = e.target.value.trim().toLowerCase();
            filterLibrarySets(query);
        });
    }

    // Tab switching
    const tabs = document.querySelectorAll('.library-tab');
    const tabContents = document.querySelectorAll('.library-tab-content');

    tabs.forEach((tab, index) => {
        tab.addEventListener('click', function () {
            // Update active tab
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            // Update active content
            tabContents.forEach(content => content.classList.remove('active'));

            // Show corresponding content based on tab index
            const tabNames = ['flashcards', 'classes', 'folders', 'practiceTests', 'expertSolutions'];
            if (index < tabNames.length) {
                const contentId = tabNames[index] + 'Tab';
                const content = document.getElementById(contentId);
                if (content) {
                    content.classList.add('active');

                    // Load folders when Folders tab is clicked
                    if (tabNames[index] === 'folders') {
                        loadLibraryFolders();
                    }
                    // Load classes when Classes tab is clicked
                    if (tabNames[index] === 'classes') {
                        loadLibraryClasses();
                    }
                }
            }
        });
    });

    // Load folders on page load if Folders tab is active
    const foldersTab = document.querySelector('.library-tab[data-tab="folders"]');
    if (foldersTab && foldersTab.classList.contains('active')) {
        loadLibraryFolders();
    }

    // Recent dropdown functionality
    const recentBtn = document.getElementById('recentBtn');
    const recentDropdown = document.getElementById('recentDropdownMenu');
    const recentBtnText = document.getElementById('recentBtnText');
    const recentDropdownItems = document.querySelectorAll('.recent-dropdown-item');

    if (recentBtn && recentDropdown) {
        recentBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            recentDropdown.classList.toggle('show');
        });

        // Handle dropdown item selection
        recentDropdownItems.forEach(item => {
            item.addEventListener('click', function (e) {
                e.stopPropagation();
                const sortType = this.dataset.sort;

                // Update active state
                recentDropdownItems.forEach(i => i.classList.remove('active'));
                this.classList.add('active');

                // Update button text
                recentBtnText.textContent = this.textContent;

                // Sort and reload sets
                sortLibrarySets(sortType);

                // Close dropdown
                recentDropdown.classList.remove('show');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            if (!recentBtn.contains(e.target) && !recentDropdown.contains(e.target)) {
                recentDropdown.classList.remove('show');
            }
        });
    }
});

let currentSortType = 'recent';

// Load flashcard sets from database
async function loadLibrarySets() {
    try {
        console.log('Loading flashcard sets from database...');
        const response = await fetch('/quizyall/backend/flashcards/get_sets.php?limit=100');
        const data = await response.json();

        if (data.success && data.sets && data.sets.length > 0) {
            // Convert database sets to library format
            const setsToDisplay = data.sets.map(set => ({
                id: set.id,
                title: set.title,
                description: set.description || '',
                cardCount: set.card_count || 0,
                createdAt: set.created_at,
                updatedAt: set.updated_at,
                lastStudied: set.updated_at, // Use updated_at as last studied
                createdBy: 'you', // You can get this from user data if needed
                flashcards: [] // We don't need full flashcards for library view
            }));

            console.log('Loaded', setsToDisplay.length, 'flashcard sets from database');
            sortLibrarySets(currentSortType, setsToDisplay);
        } else {
            console.log('No flashcard sets found in database');
            // Show empty state
            const grid = document.getElementById('librarySetsGrid');
            if (grid) {
                grid.innerHTML = '<p style="color: #9ca3af; grid-column: 1 / -1; text-align: center; padding: 2rem;">No flashcard sets found. Create your first set to get started!</p>';
            }
        }
    } catch (error) {
        console.error('Error loading flashcard sets from database:', error);
        // Fallback to empty state
        const grid = document.getElementById('librarySetsGrid');
        if (grid) {
            grid.innerHTML = '<p style="color: #9ca3af; grid-column: 1 / -1; text-align: center; padding: 2rem;">Error loading flashcard sets. Please try again.</p>';
        }
    }
}

function sortLibrarySets(sortType, setsToDisplay = null) {
    currentSortType = sortType;

    // If no sets provided, reload from database
    if (!setsToDisplay) {
        loadLibrarySets();
        return;
    }

    const grid = document.getElementById('librarySetsGrid');
    const sectionTitle = document.getElementById('sectionTitle');

    if (!grid) return;

    // Sort based on selected type
    if (sortType === 'created') {
        // Sort by creation date (newest first)
        setsToDisplay.sort((a, b) => {
            const dateA = new Date(a.createdAt || a.lastStudied || Date.now());
            const dateB = new Date(b.createdAt || b.lastStudied || Date.now());
            return dateB - dateA;
        });
    } else if (sortType === 'recent') {
        // Sort by last studied (most recent first)
        setsToDisplay.sort((a, b) => {
            const dateA = new Date(a.lastStudied || a.createdAt || Date.now());
            const dateB = new Date(b.lastStudied || b.createdAt || Date.now());
            return dateB - dateA;
        });
    } else if (sortType === 'studied') {
        // Sort by most studied (most cards first, then by last studied)
        setsToDisplay.sort((a, b) => {
            const countA = a.cardCount || (a.flashcards ? a.flashcards.length : 0);
            const countB = b.cardCount || (b.flashcards ? b.flashcards.length : 0);
            if (countB !== countA) {
                return countB - countA;
            }
            const dateA = new Date(a.lastStudied || a.createdAt || Date.now());
            const dateB = new Date(b.lastStudied || b.createdAt || Date.now());
            return dateB - dateA;
        });
    }

    // Update section title based on date
    if (setsToDisplay.length > 0) {
        const mostRecent = new Date(setsToDisplay[0].lastStudied || setsToDisplay[0].createdAt || Date.now());
        const today = new Date();
        if (mostRecent.toDateString() === today.toDateString()) {
            sectionTitle.textContent = 'TODAY';
        } else {
            sectionTitle.textContent = 'RECENT';
        }
    }

    displaySets(setsToDisplay);
}

function getDummySets() {
    const now = new Date();
    const yesterday = new Date(now);
    yesterday.setDate(yesterday.getDate() - 1);
    const twoDaysAgo = new Date(now);
    twoDaysAgo.setDate(twoDaysAgo.getDate() - 2);

    return [
        {
            id: 'dummy-1',
            title: 'biology chapter 2',
            flashcards: Array(2).fill(null),
            lastStudied: now.toISOString(),
            createdAt: twoDaysAgo.toISOString(),
            createdBy: 'M_Hamza80'
        },
        {
            id: 'dummy-2',
            title: 'biology chapter 1',
            flashcards: Array(5).fill(null),
            lastStudied: yesterday.toISOString(),
            createdAt: twoDaysAgo.toISOString(),
            createdBy: 'M_Hamza80'
        },
        {
            id: 'dummy-3',
            title: 'Et quia perferendis doloremque dolores',
            flashcards: Array(10).fill(null),
            lastStudied: now.toISOString(),
            createdAt: now.toISOString(),
            createdBy: 'M_Hamza80'
        },
        {
            id: 'dummy-4',
            title: 'biology',
            flashcards: Array(3).fill(null),
            lastStudied: yesterday.toISOString(),
            createdAt: yesterday.toISOString(),
            createdBy: 'M_Hamza80'
        }
    ];
}

function displaySets(sets) {
    const grid = document.getElementById('librarySetsGrid');
    if (!grid) return;

    if (sets.length === 0) {
        grid.innerHTML = '<p style="color: #9ca3af; grid-column: 1 / -1; text-align: center; padding: 2rem;">No flashcard sets found.</p>';
        return;
    }

    grid.innerHTML = sets.map(set => {
        // Use cardCount if available, otherwise try flashcards array length
        const cardCount = set.cardCount || (set.flashcards ? set.flashcards.length : 0);
        const username = set.createdBy || 'you';
        const initials = username.substring(0, 2).toUpperCase();
        const setTitle = escapeHtml(set.title || 'Untitled');
        const setId = set.id;

        return `
            <div class="library-set-card" onclick="openFlashcardSet('${setId}')">
                <div class="library-set-meta">
                    <span>${cardCount} ${cardCount === 1 ? 'term' : 'terms'}</span>
                    <span class="library-set-meta-separator"></span>
                    <div class="library-set-user">
                        <div class="library-set-avatar">${initials}</div>
                        <span>${username}</span>
                    </div>
                </div>
                <h3 class="library-set-title">${setTitle}</h3>
            </div>
        `;
    }).join('');
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Filter library sets - reload from database and filter
async function filterLibrarySets(query) {
    try {
        const response = await fetch('/quizyall/backend/flashcards/get_sets.php?limit=100');
        const data = await response.json();

        if (data.success && data.sets && data.sets.length > 0) {
            // Convert database sets to library format
            let setsToDisplay = data.sets.map(set => ({
                id: set.id,
                title: set.title,
                description: set.description || '',
                cardCount: set.card_count || 0,
                createdAt: set.created_at,
                updatedAt: set.updated_at,
                lastStudied: set.updated_at,
                createdBy: 'you',
                flashcards: []
            }));

            // Apply search filter if query provided
            if (query) {
                const queryLower = query.toLowerCase();
                setsToDisplay = setsToDisplay.filter(set =>
                    set.title.toLowerCase().includes(queryLower) ||
                    (set.description && set.description.toLowerCase().includes(queryLower))
                );
            }

            // Apply current sort after filtering
            sortLibrarySets(currentSortType, setsToDisplay);
        } else {
            // No sets found
            const grid = document.getElementById('librarySetsGrid');
            if (grid) {
                grid.innerHTML = '<p style="color: #9ca3af; grid-column: 1 / -1; text-align: center; padding: 2rem;">No flashcard sets found.</p>';
            }
        }
    } catch (error) {
        console.error('Error filtering flashcard sets:', error);
    }
}

// Load and display folders in library
async function loadLibraryFolders() {
    const emptyState = document.getElementById('foldersEmptyState');
    const foldersGrid = document.getElementById('libraryFoldersGrid');

    if (!emptyState || !foldersGrid) return;

    try {
        // Fetch folders from database
        const response = await fetch('/quizyall/backend/folders/get_folders.php');
        const data = await response.json();

        if (!data.success) {
            console.error('Error loading folders:', data.message);
            emptyState.style.display = 'flex';
            foldersGrid.style.display = 'none';
            return;
        }

        const folders = data.folders || [];

        if (folders.length === 0) {
            emptyState.style.display = 'flex';
            foldersGrid.style.display = 'none';
            return;
        }

        emptyState.style.display = 'none';
        foldersGrid.style.display = 'grid';

        foldersGrid.innerHTML = folders.map(folder => {
            const createdDate = new Date(folder.created_at);
            const formattedDate = createdDate.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            const folderName = encodeURIComponent(folder.name);
            const setCount = folder.set_count || 0;
            const setCountText = setCount === 1 ? '1 set' : `${setCount} sets`;

            return `
                <div class="library-folder-card-wrapper" style="position: relative;">
                    <a href="/quizyall/folder-view?id=${folder.id}&name=${folderName}" class="library-set-card" style="text-decoration: none; display: block;">
                        <div class="library-set-meta">
                            <span>Created ${formattedDate}</span>
                            ${setCount > 0 ? `<span style="margin-left: 0.5rem;">• ${setCountText}</span>` : ''}
                        </div>
                        <h3 class="library-set-title">
                            <i class="bi bi-folder" style="margin-right: 0.5rem;"></i>
                            ${escapeHtml(folder.name)}
                        </h3>
                    </a>
                    <button class="library-folder-menu-btn" onclick="toggleLibraryFolderMenu(event, '${folder.id}')">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <div class="library-folder-context-menu" id="folderMenu_${folder.id}">
                        <button class="library-folder-menu-item delete" onclick="deleteLibraryFolder(event, '${folder.id}')">
                            <i class="bi bi-trash"></i>
                            <span>Delete</span>
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    } catch (error) {
        console.error('Error loading folders:', error);
        emptyState.style.display = 'flex';
        foldersGrid.style.display = 'none';
    }
}

// Folder menu functions
function toggleLibraryFolderMenu(event, folderId) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    // Close all other menus
    document.querySelectorAll('.library-folder-context-menu').forEach(menu => {
        if (menu.id !== `folderMenu_${folderId}`) {
            menu.classList.remove('show');
        }
    });

    const menu = document.getElementById(`folderMenu_${folderId}`);
    if (menu) {
        menu.classList.toggle('show');
    }
}

async function deleteLibraryFolder(event, folderId) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    if (!confirm('Are you sure you want to delete this folder? This action cannot be undone.')) {
        return;
    }

    // Close the menu
    const menu = document.getElementById(`folderMenu_${folderId}`);
    if (menu) {
        menu.classList.remove('show');
    }

    try {
        // Delete folder from database
        const formData = new FormData();
        formData.append('id', folderId);

        const response = await fetch('/quizyall/backend/folders/delete_folder.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Reload folders to update the display
            await loadLibraryFolders();

            // Reload folders in sidebar if function exists
            if (typeof loadFoldersInSidebar === 'function') {
                loadFoldersInSidebar();
            }
        } else {
            alert('Failed to delete folder: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error deleting folder:', error);
        alert('Error deleting folder: ' + error.message);
    }
}


// Close menu when clicking outside
document.addEventListener('click', function (e) {
    if (!e.target.closest('.library-folder-menu-btn') && !e.target.closest('.library-folder-context-menu')) {
        document.querySelectorAll('.library-folder-context-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

// Make functions globally available
window.loadLibraryFolders = loadLibraryFolders;
window.toggleLibraryFolderMenu = toggleLibraryFolderMenu;
window.deleteLibraryFolder = deleteLibraryFolder;

window.openFlashcardSet = function (setId) {
    localStorage.setItem('currentFlashcardSetId', setId);
    window.location.href = `/quizyall/flashcard-view?set_id=${setId}`;
};

// Create Class Modal Functions
function showCreateClassModal() {
    const modal = document.getElementById('createClassModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        // Focus on class name input
        const classNameInput = document.getElementById('classNameInput');
        if (classNameInput) classNameInput.focus();
        // Clear school input
        const schoolInput = document.getElementById('schoolInput');
        const schoolClearBtn = document.getElementById('schoolClearBtn');
        if (schoolInput) {
            schoolInput.value = '';
            if (schoolClearBtn) schoolClearBtn.style.display = 'none';
        }
        updateCreateClassButton();
    }
}

function hideCreateClassModal() {
    const modal = document.getElementById('createClassModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        // Reset form
        const classNameInput = document.getElementById('classNameInput');
        const schoolInput = document.getElementById('schoolInput');
        const schoolClearBtn = document.getElementById('schoolClearBtn');
        if (classNameInput) classNameInput.value = '';
        if (schoolInput) {
            schoolInput.value = '';
            if (schoolClearBtn) schoolClearBtn.style.display = 'none';
        }
        updateCreateClassButton();
    }
}

function clearSchoolInput() {
    const schoolInput = document.getElementById('schoolInput');
    const schoolClearBtn = document.getElementById('schoolClearBtn');
    if (schoolInput) {
        schoolInput.value = '';
        if (schoolClearBtn) schoolClearBtn.style.display = 'none';
        schoolInput.focus();
        updateCreateClassButton();
    }
}

function updateCreateClassButton() {
    const classNameInput = document.getElementById('classNameInput');
    const schoolInput = document.getElementById('schoolInput');
    const createBtn = document.getElementById('createClassBtn');

    if (classNameInput && schoolInput && createBtn) {
        if (classNameInput.value.trim() && schoolInput.value.trim()) {
            createBtn.disabled = false;
        } else {
            createBtn.disabled = true;
        }
    }
}

async function createClass() {
    const classNameInput = document.getElementById('classNameInput');
    const schoolInput = document.getElementById('schoolInput');
    const createBtn = document.getElementById('createClassBtn');

    if (!classNameInput || !schoolInput) return;

    const className = classNameInput.value.trim();
    const school = schoolInput.value.trim();

    if (!className || !school) {
        alert('Please fill in both class name and school');
        return;
    }

    // Disable button and show loading
    const originalText = createBtn.innerHTML;
    createBtn.disabled = true;
    createBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Creating...';

    try {
        const formData = new FormData();
        formData.append('name', className);
        formData.append('school', school);

        const response = await fetch('/quizyall/backend/classes/create_class.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Close modal
            hideCreateClassModal();
            
            // Reload classes to show the new one
            await loadLibraryClasses();
            
            // Navigate to class view page
            window.location.href = `/quizyall/class-view?name=${encodeURIComponent(className)}&school=${encodeURIComponent(school)}`;
        } else {
            alert('Error: ' + (data.message || 'Failed to create class'));
            createBtn.disabled = false;
            createBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Error creating class:', error);
        alert('An error occurred. Please try again.');
        createBtn.disabled = false;
        createBtn.innerHTML = originalText;
    }
}

// Load and display classes in library
async function loadLibraryClasses() {
    const emptyState = document.getElementById('classesEmptyState');
    const classesGrid = document.getElementById('libraryClassesGrid');

    if (!emptyState || !classesGrid) return;

    try {
        const response = await fetch('/quizyall/backend/classes/get_classes.php');
        const data = await response.json();

        if (!data.success) {
            console.error('Error loading classes:', data.message);
            emptyState.style.display = 'flex';
            classesGrid.style.display = 'none';
            return;
        }

        const classes = data.classes || [];

        if (classes.length === 0) {
            // Show empty state
            emptyState.style.display = 'flex';
            classesGrid.style.display = 'none';
        } else {
            // Hide empty state and show classes grid
            emptyState.style.display = 'none';
            classesGrid.style.display = 'grid';

            // Display classes
            classesGrid.innerHTML = classes.map(cls => {
                const className = escapeHtml(cls.name);
                const schoolName = escapeHtml(cls.school || '');
                const classId = cls.id;

                return `
                    <div class="library-set-card" onclick="window.location.href='/quizyall/class-view?name=${encodeURIComponent(cls.name)}&school=${encodeURIComponent(cls.school || '')}'" style="cursor: pointer;">
                        <div class="library-set-meta">
                            <span><i class="bi bi-people"></i> Class</span>
                            ${schoolName ? `<span class="library-set-meta-separator"></span><span>${schoolName}</span>` : ''}
                        </div>
                        <h3 class="library-set-title">${className}</h3>
                    </div>
                `;
            }).join('');
        }
    } catch (error) {
        console.error('Error loading classes:', error);
        emptyState.style.display = 'flex';
        classesGrid.style.display = 'none';
    }
}

// Make functions globally accessible
window.showCreateClassModal = showCreateClassModal;
window.hideCreateClassModal = hideCreateClassModal;
window.clearSchoolInput = clearSchoolInput;
window.updateCreateClassButton = updateCreateClassButton;
window.createClass = createClass;
window.loadLibraryClasses = loadLibraryClasses;

// Add event listeners for create class modal
document.addEventListener('DOMContentLoaded', function () {
    const classNameInput = document.getElementById('classNameInput');
    const schoolInput = document.getElementById('schoolInput');

    if (classNameInput) {
        classNameInput.addEventListener('input', updateCreateClassButton);
    }

    if (schoolInput) {
        const schoolClearBtn = document.getElementById('schoolClearBtn');
        schoolInput.addEventListener('input', function() {
            updateCreateClassButton();
            // Show/hide clear button based on input value
            if (schoolClearBtn) {
                if (this.value.trim()) {
                    schoolClearBtn.style.display = 'flex';
                } else {
                    schoolClearBtn.style.display = 'none';
                }
            }
        });
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('createClassModal');
            if (modal && modal.style.display === 'flex') {
                hideCreateClassModal();
            }
        }
    });
});

