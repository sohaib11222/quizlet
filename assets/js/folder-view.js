// Folder View JavaScript

// Load folder data from URL parameters
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const folderId = urlParams.get('id') || urlParams.get('folder_id');
    const folderName = urlParams.get('name');
    const categoryId = urlParams.get('category_id');

    // Check if this is a category view
    if (categoryId) {
        loadCategoryView(categoryId, folderName);
    } else {
        // Regular folder view
        // Load folder from localStorage
        const folders = JSON.parse(localStorage.getItem('folders') || '[]');
        let folder = null;

        if (folderId) {
            folder = folders.find(f => f.id === folderId);
        } else if (folderName) {
            folder = folders.find(f => f.name === decodeURIComponent(folderName));
        }

        if (folder) {
            document.getElementById('folderTitle').textContent = folder.name;

            // Show popular section only for exam folders
            if (folder.isExam && folder.examName) {
                loadPopularStudySets(folder.examName);
            } else {
                document.getElementById('popularSection').style.display = 'none';
            }
        } else if (folderName) {
            // If folder name is provided but not found, use it anyway
            document.getElementById('folderTitle').textContent = decodeURIComponent(folderName);
            document.getElementById('popularSection').style.display = 'none';
        }
    }

    // Load folders in sidebar
    if (typeof loadFoldersInSidebar === 'function') {
        loadFoldersInSidebar();
    }
});

// Load category view
async function loadCategoryView(categoryId, categoryName) {
    // Hide empty state
    const emptyState = document.getElementById('folderEmptyState');
    if (emptyState) {
        emptyState.style.display = 'none';
    }

    // Hide popular section
    const popularSection = document.getElementById('popularSection');
    if (popularSection) {
        popularSection.style.display = 'none';
    }

    // Show category sets section
    const categorySetsSection = document.getElementById('categorySetsSection');
    if (categorySetsSection) {
        categorySetsSection.style.display = 'block';
    }

    // Set category name
    const folderTitle = document.getElementById('folderTitle');
    if (folderTitle && categoryName) {
        folderTitle.textContent = decodeURIComponent(categoryName);
    }

    // Update icon to category icon (fetch category details)
    try {
        const categoryResponse = await fetch(`../../../backend/categories/get_categories_public.php`);
        const categoryData = await categoryResponse.json();

        if (categoryData.success && categoryData.categories) {
            const category = categoryData.categories.find(c => c.id == categoryId);
            if (category) {
                const folderIcon = document.getElementById('folderIcon');
                if (folderIcon) {
                    // Update icon class
                    let iconClass = 'bi bi-folder';
                    if (category.icon && category.icon.startsWith('bi-')) {
                        iconClass = `bi ${category.icon}`;
                    } else if (category.icon) {
                        iconClass = category.icon;
                    }
                    folderIcon.className = iconClass + ' folder-icon';
                    folderIcon.style.color = category.color || '#3b82f6';
                }
            }
        }
    } catch (error) {
        console.error('Error loading category details:', error);
    }

    // Load flashcard sets for this category
    try {
        const response = await fetch(`../../../backend/flashcards/get_sets_by_category.php?category_id=${categoryId}`);
        const data = await response.json();

        if (data.success && data.sets && data.sets.length > 0) {
            const categorySetsList = document.getElementById('categorySetsList');
            if (categorySetsList) {
                categorySetsList.innerHTML = data.sets.map(set => {
                    const cardCountText = set.card_count === 1 ? '1 card' : `${set.card_count} cards`;
                    return `
                        <div class="popular-item" style="cursor: pointer;" onclick="window.location.href='flashcard-view.php?set_id=${set.id}'">
                            <i class="bi bi-card-text popular-item-icon"></i>
                            <div class="popular-item-content">
                                <div class="popular-item-title">${escapeHtml(set.title)}</div>
                                <div class="popular-item-meta">${cardCountText} • by ${escapeHtml(set.creator_username)}</div>
                            </div>
                            <button class="popular-item-add" onclick="event.stopPropagation();">
                                <i class="bi bi-plus-circle"></i>
                            </button>
                        </div>
                    `;
                }).join('');
            }
        } else {
            const categorySetsList = document.getElementById('categorySetsList');
            if (categorySetsList) {
                categorySetsList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>No flashcard sets found in this category.</p></div>';
            }
        }
    } catch (error) {
        console.error('Error loading category sets:', error);
        const categorySetsList = document.getElementById('categorySetsList');
        if (categorySetsList) {
            categorySetsList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>Error loading flashcard sets. Please try again.</p></div>';
        }
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function loadPopularStudySets(examName) {
    // Dummy data for popular study sets
    const popularSets = {
        'IELTS Academic': [
            { title: 'IELTS: Beginner Activities and Hobbies Vocabulary Set 1', cards: 51 },
            { title: 'IELTS: Beginner Anatomy, Health, and Beauty Vocabulary Set 1', cards: 58 },
            { title: 'IELTS: Beginner Business Vocabulary Set 1', cards: 47 },
            { title: 'IELTS: Beginner Cause and Effect Vocabulary Set 1', cards: 66 },
            { title: 'IELTS: Beginner Communication Vocabulary Set 1', cards: 62 }
        ],
        'SAT': [
            { title: 'SAT: Math Vocabulary Set 1', cards: 45 },
            { title: 'SAT: Reading Comprehension Set 1', cards: 52 },
            { title: 'SAT: Writing and Language Set 1', cards: 38 }
        ],
        'JEE Main': [
            { title: 'JEE Main: Physics Formulas Set 1', cards: 75 },
            { title: 'JEE Main: Chemistry Concepts Set 1', cards: 68 },
            { title: 'JEE Main: Mathematics Problems Set 1', cards: 82 }
        ],
        'ENEM': [
            { title: 'ENEM: Português Set 1', cards: 55 },
            { title: 'ENEM: Matemática Set 1', cards: 60 },
            { title: 'ENEM: História Set 1', cards: 48 }
        ]
    };

    const sets = popularSets[examName] || popularSets['IELTS Academic'];
    const popularList = document.getElementById('popularList');

    if (popularList) {
        popularList.innerHTML = sets.map(set => `
            <div class="popular-item">
                <i class="bi bi-card-text popular-item-icon"></i>
                <div class="popular-item-content">
                    <div class="popular-item-title">${set.title}</div>
                    <div class="popular-item-meta">${set.cards} cards • by Quizyall</div>
                </div>
                <button class="popular-item-add">
                    <i class="bi bi-plus-circle"></i>
                </button>
            </div>
        `).join('');
    }
}

// Add Study Materials Modal Functions
function showAddStudyMaterialsModal() {
    const modalElement = document.getElementById('addStudyMaterialsModal');
    if (modalElement) {
        const modal = new bootstrap.Modal(modalElement);
        modal.show();

        // Check if this is a category view
        const urlParams = new URLSearchParams(window.location.search);
        const categoryId = urlParams.get('category_id');

        if (categoryId) {
            // Load category-specific flashcards
            loadStudyMaterialsSets('recents', categoryId);
        } else {
            // Load all flashcards for regular folder
            loadStudyMaterialsSets('recents');
        }
    }
}

function hideAddStudyMaterialsModal() {
    const modalElement = document.getElementById('addStudyMaterialsModal');
    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
    }
}

async function loadStudyMaterialsSets(tab, categoryId = null) {
    const setsList = document.getElementById('addStudySetsList');
    if (!setsList) return;

    // Show loading state
    setsList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>Loading flashcard sets...</p></div>';

    try {
        let response;

        if (categoryId) {
            // Fetch sets from specific category
            response = await fetch(`../../../backend/flashcards/get_sets_by_category.php?category_id=${categoryId}`);
        } else {
            // Fetch all sets based on tab
            if (tab === 'recents') {
                // Get recent sets (all approved sets or user's sets)
                response = await fetch(`../../../backend/flashcards/get_sets.php?limit=100`);
            } else if (tab === 'library') {
                // Get user's library sets
                response = await fetch(`../../../backend/flashcards/get_sets.php?limit=100`);
            } else if (tab === 'others') {
                // Get other users' sets (approved sets not created by current user)
                const userId = await getCurrentUserId();
                response = await fetch(`../../../backend/flashcards/get_sets.php?limit=100&exclude_user=${userId}`);
            } else {
                response = await fetch(`../../../backend/flashcards/get_sets.php?limit=100`);
            }
        }

        const data = await response.json();

        if (data.success && data.sets && data.sets.length > 0) {
            let setsToDisplay = data.sets;

            // Filter based on tab if not category
            if (!categoryId) {
                // For 'library' tab, get_sets.php already returns only user's sets
                // For 'others' tab, we'll show approved sets from all users (simplified for now)
                if (tab === 'others') {
                    // For now, show empty or fetch from a different endpoint
                    // This can be enhanced later to fetch all approved sets
                    setsToDisplay = [];
                }
                // 'recents' and 'library' use the default setsToDisplay
            }

            if (setsToDisplay.length > 0) {
                setsList.innerHTML = setsToDisplay.map(set => {
                    const cardCountText = set.card_count === 1 ? '1 term' : `${set.card_count} terms`;
                    // Use creator_username if available, show 'you' if it's likely the user's set
                    let creatorName = set.creator_username || 'Unknown';
                    // If no creator_username but we have user_id, we can check if it matches current user
                    // For now, if creator_username is missing, assume it's the user's set
                    if (!set.creator_username && set.user_id) {
                        creatorName = 'you';
                    }

                    return `
                        <div class="d-flex align-items-center gap-3 p-3 rounded" style="background: #0A092D; border: 1px solid #586380; cursor: pointer; transition: all 0.2s ease;" onmouseover="this.style.background='#1a1a2e'; this.style.borderColor='#3b82f6';" onmouseout="this.style.background='#0A092D'; this.style.borderColor='#586380';" onclick="window.location.href='flashcard-view.php?set_id=${set.id}'">
                            <i class="bi bi-card-text" style="font-size: 1.5rem; color: #60A5FA; flex-shrink: 0;"></i>
                            <div class="flex-grow-1">
                                <div class="text-white fw-semibold mb-1" style="font-size: 0.875rem;">${escapeHtml(set.title)}</div>
                                <div class="text-secondary" style="font-size: 0.75rem;">Flashcard set • ${cardCountText} • by ${escapeHtml(creatorName)}</div>
                            </div>
                            <button class="btn p-0 d-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; background: none; border: none; color: #ffffff; font-size: 1.25rem; flex-shrink: 0;" onmouseover="this.style.background='#586380'; this.style.color='#3b82f6';" onmouseout="this.style.background='none'; this.style.color='#ffffff';" onclick="event.stopPropagation();">
                                <i class="bi bi-plus-circle"></i>
                            </button>
                        </div>
                    `;
                }).join('');
            } else {
                setsList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>No flashcard sets found.</p></div>';
            }
        } else {
            setsList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>No flashcard sets found.</p></div>';
        }
    } catch (error) {
        console.error('Error loading flashcard sets:', error);
        setsList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>Error loading flashcard sets. Please try again.</p></div>';
    }
}

// Helper function to get current user ID
async function getCurrentUserId() {
    try {
        // Fetch a set to get user_id from response (sets include user_id)
        const response = await fetch('../../../backend/flashcards/get_sets.php?limit=1');
        const data = await response.json();
        if (data.success && data.sets && data.sets.length > 0) {
            // The sets returned are user's own sets, so we can infer user_id
            // But we need a better way - let's check if there's a user_id in the response
            // Actually, let's just use a simpler approach - check if creator is 'you'
            return null; // We'll handle this differently
        }
        return null;
    } catch (error) {
        console.error('Error getting user ID:', error);
        return null;
    }
}

// Tab switching for Add Study Materials Modal
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.add-study-tab');
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            // Update active tab styling
            tabs.forEach(t => {
                t.classList.remove('active');
                t.style.background = '#0A092D';
                t.style.color = '#ffffff';
                t.style.borderColor = '#586380';
            });
            this.classList.add('active');
            this.style.background = '#3b82f6';
            this.style.color = '#ffffff';
            this.style.borderColor = '#3b82f6';

            // Load sets for selected tab
            const tabName = this.dataset.tab;

            // Check if this is a category view
            const urlParams = new URLSearchParams(window.location.search);
            const categoryId = urlParams.get('category_id');

            if (categoryId) {
                // Load category-specific flashcards
                loadStudyMaterialsSets(tabName, categoryId);
            } else {
                // Load all flashcards for regular folder
                loadStudyMaterialsSets(tabName);
            }
        });
    });
});

// Folder Menu Functions
function toggleFolderMenu(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    const menu = document.getElementById('folderContextMenu');
    if (menu) {
        menu.classList.toggle('show');
    }
}

function deleteFolder() {
    if (confirm('Are you sure you want to delete this folder? This action cannot be undone.')) {
        const urlParams = new URLSearchParams(window.location.search);
        const folderId = urlParams.get('id');
        const folderName = urlParams.get('name');

        if (folderId || folderName) {
            const folders = JSON.parse(localStorage.getItem('folders') || '[]');
            let updatedFolders;

            if (folderId) {
                updatedFolders = folders.filter(f => f.id !== folderId);
            } else if (folderName) {
                const decodedName = decodeURIComponent(folderName);
                updatedFolders = folders.filter(f => f.name !== decodedName);
            }

            localStorage.setItem('folders', JSON.stringify(updatedFolders));

            // Reload folders in sidebar if function exists
            if (typeof loadFoldersInSidebar === 'function') {
                loadFoldersInSidebar();
            }

            // Redirect to library page
            window.location.href = 'library.php';
        }
    }
    closeFolderMenu();
}

function closeFolderMenu() {
    const menu = document.getElementById('folderContextMenu');
    if (menu) {
        menu.classList.remove('show');
    }
}

// Close menu when clicking outside
document.addEventListener('click', function (e) {
    const menu = document.getElementById('folderContextMenu');
    const menuBtn = document.querySelector('.folder-menu-btn');
    if (menu && menuBtn && !menu.contains(e.target) && !menuBtn.contains(e.target)) {
        menu.classList.remove('show');
    }
});

// Make functions globally accessible
window.showAddStudyMaterialsModal = showAddStudyMaterialsModal;
window.hideAddStudyMaterialsModal = hideAddStudyMaterialsModal;
window.toggleFolderMenu = toggleFolderMenu;
window.deleteFolder = deleteFolder;

