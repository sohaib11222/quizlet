// Shared Modal Functions

// New Folder Modal Functions
window.showNewFolderModal = function (e) {
    if (e) e.preventDefault();
    const modal = document.getElementById('newFolderModal');
    const input = document.getElementById('newFolderInput');
    const createBtn = document.getElementById('newFolderCreateBtn');

    if (modal) {
        modal.style.display = 'flex';
        if (input) {
            input.value = '';
            setTimeout(() => input.focus(), 100);
        }
        if (createBtn) {
            createBtn.disabled = true;
        }
    }
};

window.hideNewFolderModal = function () {
    const modal = document.getElementById('newFolderModal');
    const input = document.getElementById('newFolderInput');
    if (modal) {
        modal.style.display = 'none';
    }
    if (input) {
        input.value = '';
    }
};

window.createNewFolder = async function () {
    const input = document.getElementById('newFolderInput');
    if (!input) return;

    const folderName = input.value.trim();
    if (!folderName) return;

    try {
        // Save folder to database
        const formData = new FormData();
        formData.append('name', folderName);

        const response = await fetch('/quizyall/backend/folders/create_folder.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            // Close modal
            hideNewFolderModal();

            // Refresh folder list in sidebar
            if (typeof loadFoldersInSidebar === 'function') {
                loadFoldersInSidebar();
            }

            // Refresh library folders if on library page
            if (typeof loadLibraryFolders === 'function') {
                loadLibraryFolders();
            }

            // Refresh recent items on dashboard
            if (typeof loadRecentItems === 'function') {
                loadRecentItems();
            }

            // Show success message
            alert(`Folder "${folderName}" created successfully!`);
        } else {
            alert('Failed to create folder: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error creating folder:', error);
        alert('Error creating folder. Please try again.');
    }
};

// Load and display folders in sidebar from database
async function loadFoldersInSidebar() {
    const foldersList = document.getElementById('foldersList');
    if (!foldersList) return;

    try {
        const response = await fetch('/quizyall/backend/folders/get_folders.php');
        const data = await response.json();

        if (data.success && data.folders && data.folders.length > 0) {
            // Get list of unpinned folders from localStorage
            const unpinnedFolders = JSON.parse(localStorage.getItem('unpinnedFolders') || '[]');

            // Filter out unpinned folders
            const visibleFolders = data.folders.filter(folder => !unpinnedFolders.includes(folder.id.toString()));

            if (visibleFolders.length > 0) {
                foldersList.innerHTML = visibleFolders.map(folder => {
                    const folderName = encodeURIComponent(folder.name);
                    return `
                        <div class="nav-item folder-item-wrapper" data-folder-id="${folder.id}">
                            <a href="/quizyall/folder-view?folder_id=${folder.id}&name=${folderName}" class="nav-item folder-item">
                                <i class="bi bi-folder"></i>
                                <span>${escapeHtml(folder.name)}</span>
                            </a>
                            <button class="folder-menu-btn" onclick="toggleFolderMenu('${folder.id}', event)">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <div class="folder-context-menu" id="folderMenu${folder.id}">
                                <button class="folder-menu-item" onclick="unpinFolder('${folder.id}')">
                                    <i class="bi bi-pin-angle"></i>
                                    <span>Unpin from sidebar</span>
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');
            } else {
                foldersList.innerHTML = '';
            }
        } else {
            foldersList.innerHTML = '';
        }
        
        // Load selected categories after folders are loaded
        if (typeof loadSelectedCategoriesInSidebar === 'function') {
            loadSelectedCategoriesInSidebar();
        }
    } catch (error) {
        console.error('Error loading folders in sidebar:', error);
        foldersList.innerHTML = '';
        
        // Still try to load categories even if folders fail
        if (typeof loadSelectedCategoriesInSidebar === 'function') {
            loadSelectedCategoriesInSidebar();
        }
    }
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Toggle folder context menu
window.toggleFolderMenu = function (folderId, e) {
    if (e) {
        e.preventDefault();
        e.stopPropagation();
    }

    // Close all other menus
    document.querySelectorAll('.folder-context-menu').forEach(menu => {
        if (menu.id !== `folderMenu${folderId}`) {
            menu.classList.remove('show');
        }
    });

    // Toggle current menu
    const menu = document.getElementById(`folderMenu${folderId}`);
    if (menu) {
        menu.classList.toggle('show');
    }
};

// Unpin folder from sidebar (Note: This could be enhanced to store pinned status in database)
window.unpinFolder = async function (folderId) {
    // For now, we'll just remove it from the display
    // In the future, you could add a 'pinned' column to the folders table
    const folderItem = document.querySelector(`[data-folder-id="${folderId}"]`);
    if (folderItem) {
        folderItem.remove();
    }

    // Close menu
    const menu = document.getElementById(`folderMenu${folderId}`);
    if (menu) {
        menu.classList.remove('show');
    }

    // Optionally, you could store unpinned folders in localStorage to hide them
    let unpinnedFolders = JSON.parse(localStorage.getItem('unpinnedFolders') || '[]');
    if (!unpinnedFolders.includes(folderId)) {
        unpinnedFolders.push(folderId);
        localStorage.setItem('unpinnedFolders', JSON.stringify(unpinnedFolders));
    }

    // Reload to apply filter
    loadFoldersInSidebar();
};

// Close folder menus when clicking outside
document.addEventListener('click', function (e) {
    if (!e.target.closest('.folder-item-wrapper')) {
        document.querySelectorAll('.folder-context-menu').forEach(menu => {
            menu.classList.remove('show');
        });
    }
});

// Load folders on page load
document.addEventListener('DOMContentLoaded', function () {
    loadFoldersInSidebar();
});

// Initialize modal input handler
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('newFolderInput');
    const createBtn = document.getElementById('newFolderCreateBtn');

    if (input && createBtn) {
        input.addEventListener('input', function () {
            const value = this.value.trim();
            createBtn.disabled = !value;
        });

        input.addEventListener('keypress', function (e) {
            if (e.key === 'Enter' && !createBtn.disabled) {
                createNewFolder();
            }
        });
    }
});

