<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
?>
<?php include "../layouts/head.php"; ?>
<?php include "../layouts/navbar.php"; ?>
<?php include "../layouts/sidebar.php"; ?>

<main class="dashboard-main">
    <div class="folder-main">

        <!-- Header -->
        <div class="folder-header">
            <div class="folder-header-left">
                <i class="bi bi-folder folder-icon"></i>
                <h1 class="folder-title">Folder</h1>
            </div>
            <div class="folder-header-right">
                <button class="folder-add-btn" onclick="showAddStudyMaterialsModal()">
                    <i class="bi bi-plus-lg"></i>
                </button>
            </div>
        </div>

        <!-- Empty State -->
        <div class="folder-empty-state" id="folderEmptyState">
            <h2>Let's start building your folder</h2>
            <button class="folder-empty-btn" onclick="showAddStudyMaterialsModal()">
                Add study materials
            </button>
        </div>

        <!-- Flashcard Sets Section -->
        <div id="folderSetsSection" style="display: none; margin-top: 2rem;">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-white fw-semibold" style="font-size: 1rem;">Recent</span>
                    <i class="bi bi-chevron-up text-secondary" style="font-size: 0.875rem;"></i>
                </div>
            </div>
            <div id="folderSetsList" class="d-flex flex-column gap-2">
                <!-- Flashcard sets will be loaded here -->
            </div>
        </div>

    </div>
</main>

<!-- ADD STUDY MATERIAL MODAL -->
<div class="modal fade" id="addStudyMaterialsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="background:#2E3856;border:1px solid #586380;border-radius:16px;max-height:80vh;display:flex;flex-direction:column;">

            <div class="modal-header" style="border-bottom:1px solid #586380;padding:1.5rem;">
                <div class="d-flex align-items-center justify-content-between w-100 gap-3">
                    <h5 class="text-white fw-bold mb-0" style="font-size:1.5rem;">Add study materials</h5>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm add-study-tab active rounded-pill px-3" data-tab="recents"
                            style="background:#3b82f6;color:#ffffff;border:1px solid #3b82f6;font-size:0.875rem;font-weight:600;">Recents</button>
                        <button type="button" class="btn btn-sm add-study-tab rounded-pill px-3" data-tab="library"
                            style="background:#0A092D;color:#ffffff;border:1px solid #586380;font-size:0.875rem;font-weight:600;">Your library</button>
                        <button type="button" class="btn btn-sm add-study-tab rounded-pill px-3" data-tab="others"
                            style="background:#0A092D;color:#ffffff;border:1px solid #586380;font-size:0.875rem;font-weight:600;">Others are studying</button>
                    </div>
                    <button type="button" class="btn p-0 d-flex align-items-center justify-content-center rounded-circle"
                        data-bs-dismiss="modal" aria-label="Close" onclick="loadFolderSets();"
                        style="background:#0A092D;width:32px;height:32px;flex-shrink:0;border:none;color:#ffffff;font-size:1.25rem;transition:background 0.2s ease;"
                        onmouseover="this.style.background='#586380';"
                        onmouseout="this.style.background='#0A092D';">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
            </div>

            <div class="modal-body" style="flex:1;padding:1.5rem;overflow-y:auto;">
                <div class="mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-white fw-semibold" style="font-size:0.875rem;">Flashcard sets</span>
                            <i class="bi bi-sliders text-secondary" style="font-size:1rem;"></i>
                        </div>
                        <button class="btn btn-sm"
                            style="background:#2E3856;border:1px solid #586380;color:#ffffff;border-radius:8px;font-size:0.875rem;font-weight:600;">+
                            Create new</button>
                    </div>
                    <div id="addStudySetsList" class="d-flex flex-column gap-2" style="min-height:200px;">
                        <div style="text-align:center;padding:2rem;color:#8b8b9f;">
                            <p>Click a tab to load data</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer" style="border-top:1px solid #586380;padding:1.5rem;justify-content:flex-end;">
                <button class="btn rounded-pill px-4" data-bs-dismiss="modal" onclick="loadFolderSets();"
                    style="background:#3b82f6;color:#ffffff;font-size:0.875rem;font-weight:600;">Done</button>
            </div>

        </div>
    </div>
</div>

<?php include "../layouts/script.php"; ?>

<style>
/* Modal Scrollbar Styling */
#addStudyMaterialsModal .modal-body {
    scrollbar-width: thin;
    scrollbar-color: #586380 #0A092D;
}

#addStudyMaterialsModal .modal-body::-webkit-scrollbar {
    width: 8px;
}

#addStudyMaterialsModal .modal-body::-webkit-scrollbar-track {
    background: #0A092D;
    border-radius: 4px;
}

#addStudyMaterialsModal .modal-body::-webkit-scrollbar-thumb {
    background: #586380;
    border-radius: 4px;
}

#addStudyMaterialsModal .modal-body::-webkit-scrollbar-thumb:hover {
    background: #3b82f6;
}

/* Tab Styling */
.add-study-tab {
    transition: all 0.2s ease;
}

.add-study-tab.active {
    background: #3b82f6 !important;
    color: #ffffff !important;
    border-color: #3b82f6 !important;
}

.add-study-tab:not(.active) {
    background: #0A092D !important;
    color: #ffffff !important;
    border-color: #586380 !important;
}

.add-study-tab:not(.active):hover {
    background: #1a1a2e !important;
    border-color: #3b82f6 !important;
}
</style>

<script>
/* ==========================
   LOAD MODAL
========================== */
function showAddStudyMaterialsModal() {
    const modal = new bootstrap.Modal(
        document.getElementById('addStudyMaterialsModal')
    );
    modal.show();
    loadStudyMaterialsSets('recents');
}

/* ==========================
   LOAD SETS FROM DB
========================== */
async function loadStudyMaterialsSets(tab) {
    const box = document.getElementById('addStudySetsList');
    box.innerHTML = '<div style="text-align:center;padding:2rem;color:#8b8b9f;"><p>Loading flashcard sets...</p></div>';

    try {
        const res = await fetch(
            '/quizyall/backend/flashcards/get_sets_for_modal.php?tab=' + tab
        );
        const data = await res.json();

        if (!data.success || data.sets.length === 0) {
            box.innerHTML = '<div style="text-align:center;padding:2rem;color:#8b8b9f;"><p>No flashcard sets found.</p></div>';
            return;
        }

        // Get user's own sets to determine "you" vs username
        let userSetIds = new Set();
        if (tab === 'library' || tab === 'recents') {
            try {
                const userRes = await fetch('/quizyall/backend/flashcards/get_sets_for_modal.php?tab=library');
                const userData = await userRes.json();
                if (userData.success && userData.sets) {
                    userSetIds = new Set(userData.sets.map(s => s.id));
                }
            } catch (e) {
                console.error('Error getting user sets:', e);
            }
        }

        box.innerHTML = data.sets.map(set => {
            const cardCountText = set.card_count === 1 ? '1 term' : `${set.card_count} terms`;
            let creatorName = set.creator_username || 'Unknown';
            // Show "you" if it's the user's own set
            if (userSetIds.has(set.id) || tab === 'library') {
                creatorName = 'you';
            }
            const isDraft = set.status === 'draft' || set.status === 'pending';
            
            return `
                <div class="d-flex align-items-center gap-3 p-3 rounded" 
                     style="background:#0A092D;border:1px solid #586380;cursor:pointer;transition:all 0.2s ease;"
                     onmouseover="this.style.background='#1a1a2e';this.style.borderColor='#3b82f6';"
                     onmouseout="this.style.background='#0A092D';this.style.borderColor='#586380';"
                     onclick="window.location.href='/quizyall/flashcard-view?set_id=${set.id}'">
                    <i class="bi bi-card-text" style="font-size:1.5rem;color:#60A5FA;flex-shrink:0;"></i>
                    <div class="flex-grow-1">
                        <div class="text-white fw-semibold mb-1" style="font-size:0.875rem;">${escapeHtml(set.title)}</div>
                        <div class="text-secondary" style="font-size:0.75rem;">
                            ${isDraft ? 'Draft • ' : 'Flashcard set • '}${cardCountText} • by ${escapeHtml(creatorName)}
                        </div>
                    </div>
                    <button class="btn p-0 d-flex align-items-center justify-content-center rounded-circle" 
                            style="width:32px;height:32px;background:none;border:none;color:#ffffff;font-size:1.25rem;flex-shrink:0;"
                            onmouseover="this.style.background='#586380';this.style.color='#3b82f6';"
                            onmouseout="this.style.background='none';this.style.color='#ffffff';"
                            onclick="addSetToFolder(${set.id}, event);">
                        <i class="bi bi-plus-circle"></i>
                    </button>
                </div>
            `;
        }).join('');

    } catch (e) {
        console.error(e);
        box.innerHTML = '<div style="text-align:center;padding:2rem;color:#8b8b9f;"><p>Error loading flashcard sets. Please try again.</p></div>';
    }
}

/* ==========================
   TABS
========================== */
document.querySelectorAll('.add-study-tab').forEach(btn => {
    btn.addEventListener('click', () => {
        // Remove active class from all tabs
        document.querySelectorAll('.add-study-tab').forEach(b => {
            b.classList.remove('active');
            b.style.background = '#0A092D';
            b.style.color = '#ffffff';
            b.style.borderColor = '#586380';
        });
        
        // Add active class to clicked tab
        btn.classList.add('active');
        btn.style.background = '#3b82f6';
        btn.style.color = '#ffffff';
        btn.style.borderColor = '#3b82f6';
        
        // Load sets for selected tab
        loadStudyMaterialsSets(btn.dataset.tab);
    });
});

/* ==========================
   LOAD FOLDER SETS
========================== */
async function loadFolderSets() {
    const urlParams = new URLSearchParams(window.location.search);
    const folderId = urlParams.get('folder_id') || urlParams.get('id');
    
    if (!folderId) {
        return;
    }
    
    const folderEmptyState = document.getElementById('folderEmptyState');
    const folderSetsSection = document.getElementById('folderSetsSection');
    const folderSetsList = document.getElementById('folderSetsList');
    
    try {
        const res = await fetch(`/quizyall/backend/folders/get_sets_by_folder.php?folder_id=${folderId}`);
        const data = await res.json();
        
        if (data.success && data.sets && data.sets.length > 0) {
            // Hide empty state
            if (folderEmptyState) {
                folderEmptyState.style.display = 'none';
            }
            
            // Show folder sets section
            if (folderSetsSection) {
                folderSetsSection.style.display = 'block';
            }
            
            // Get user's own sets to determine "you" vs username
            let userSetIds = new Set();
            try {
                const userRes = await fetch('/quizyall/backend/flashcards/get_sets_for_modal.php?tab=library');
                const userData = await userRes.json();
                if (userData.success && userData.sets) {
                    userSetIds = new Set(userData.sets.map(s => s.id));
                }
            } catch (e) {
                console.error('Error getting user sets:', e);
            }
            
            // Display sets
            if (folderSetsList) {
                folderSetsList.innerHTML = data.sets.map(set => {
                    const cardCountText = set.card_count === 1 ? '1 term' : `${set.card_count} terms`;
                    let creatorName = set.creator_username || 'Unknown';
                    if (userSetIds.has(set.id)) {
                        creatorName = 'you';
                    }
                    const isDraft = set.status === 'draft' || set.status === 'pending';
                    
                    return `
                        <div class="d-flex align-items-center gap-3 p-3 rounded" 
                             style="background:#0A092D;border:1px solid #586380;cursor:pointer;transition:all 0.2s ease;"
                             onmouseover="this.style.background='#1a1a2e';this.style.borderColor='#3b82f6';"
                             onmouseout="this.style.background='#0A092D';this.style.borderColor='#586380';"
                             onclick="window.location.href='/quizyall/flashcard-view?set_id=${set.id}'">
                            <div style="width:48px;height:48px;background:#1a1a2e;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="bi bi-card-text" style="font-size:1.5rem;color:#60A5FA;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="text-white fw-semibold mb-1" style="font-size:0.875rem;">${escapeHtml(set.title)}</div>
                                <div class="text-secondary" style="font-size:0.75rem;">
                                    ${isDraft ? 'Draft • ' : 'Flashcard set • '}${cardCountText} • by ${escapeHtml(creatorName)}
                                </div>
                            </div>
                        </div>
                    `;
                }).join('');
            }
        } else {
            // Show empty state
            if (folderEmptyState) {
                folderEmptyState.style.display = 'block';
            }
            if (folderSetsSection) {
                folderSetsSection.style.display = 'none';
            }
        }
    } catch (e) {
        console.error('Error loading folder sets:', e);
        if (folderEmptyState) {
            folderEmptyState.style.display = 'block';
        }
        if (folderSetsSection) {
            folderSetsSection.style.display = 'none';
        }
    }
}

/* ==========================
   ADD SET TO FOLDER
========================== */
async function addSetToFolder(setId, event) {
    if (event) {
        event.stopPropagation();
    }
    
    const urlParams = new URLSearchParams(window.location.search);
    const folderId = urlParams.get('folder_id') || urlParams.get('id');
    
    if (!folderId) {
        alert('Folder ID not found');
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('folder_id', folderId);
        formData.append('set_id', setId);
        
        const res = await fetch('/quizyall/backend/folders/add_set_to_folder.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await res.json();
        
        if (data.success) {
            // Show success feedback
            const btn = event ? event.target.closest('button') : null;
            if (btn) {
                const icon = btn.querySelector('i');
                if (icon) {
                    const originalClass = icon.className;
                    icon.className = 'bi bi-check-circle';
                    icon.style.color = '#3b82f6';
                    setTimeout(() => {
                        icon.className = originalClass;
                        icon.style.color = '';
                    }, 2000);
                }
            }
            
            // Reload folder sets to show the newly added set
            await loadFolderSets();
        } else {
            alert(data.message || 'Failed to add flashcard set to folder');
        }
    } catch (e) {
        console.error('Error adding set to folder:', e);
        alert('Error adding flashcard set to folder');
    }
}

/* ==========================
   INITIALIZE ON LOAD
========================== */
document.addEventListener('DOMContentLoaded', function() {
    // Load folder name from URL
    const urlParams = new URLSearchParams(window.location.search);
    const folderName = urlParams.get('name');
    if (folderName) {
        const folderTitle = document.querySelector('.folder-title');
        if (folderTitle) {
            folderTitle.textContent = decodeURIComponent(folderName);
        }
    }
    
    // Load folder sets
    loadFolderSets();
});

/* ==========================
   UTIL
========================== */
function escapeHtml(text) {
    const d = document.createElement('div');
    d.textContent = text ?? '';
    return d.innerHTML;
}
</script>
