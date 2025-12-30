<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";
?>

<main class="dashboard-main">
    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="admin-page-title">Advertisement Management</h1>
                <p class="admin-page-description">Manage advertisements and ad placements across the platform</p>
            </div>
            <button class="btn btn-primary" onclick="showCreateAdModal()">
                <i class="bi bi-plus-circle"></i>
                Create Advertisement
            </button>
        </div>

        <!-- Ad Placements Info -->
        <div class="admin-section mb-4">
            <h2 class="admin-section-title">Available Ad Placements</h2>
            <div class="row" id="placementsContainer">
                <!-- Placements will be loaded here -->
            </div>
        </div>

        <!-- Existing Advertisements -->
        <div class="admin-section">
            <h2 class="admin-section-title">All Advertisements</h2>
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Placement</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Clicks</th>
                            <th>Impressions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="adsTableBody">
                        <!-- Ads will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Create/Edit Ad Modal -->
<div class="modal fade" id="adModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="adModalTitle">Create Advertisement</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="adForm" enctype="multipart/form-data">
                    <input type="hidden" id="adId" name="id" value="">
                    
                    <div class="mb-3">
                        <label class="form-label">Placement <span class="text-danger">*</span></label>
                        <select class="form-select bg-dark border-secondary text-white" id="placementId" name="placement_id" required>
                            <option value="">Loading placements...</option>
                        </select>
                        <small class="text-secondary" id="placementInfo"></small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control bg-dark border-secondary text-white" id="adTitle" name="title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image <span class="text-danger">*</span></label>
                        <input type="file" class="form-control bg-dark border-secondary text-white" id="adImage" name="image" accept="image/*" required>
                        <small class="text-secondary">Recommended size: <span id="imageSize"></span>px</small>
                        <div id="currentImagePreview" class="mt-2" style="display: none;">
                            <img id="currentImage" src="" alt="Current image" style="max-width: 300px; max-height: 200px; border-radius: 8px;">
                            <p class="text-secondary small mt-2">Current image (upload new to replace)</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Link URL</label>
                        <input type="url" class="form-control bg-dark border-secondary text-white" id="adLinkUrl" name="link_url" placeholder="https://example.com">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control bg-dark border-secondary text-white" id="adStartDate" name="start_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control bg-dark border-secondary text-white" id="adEndDate" name="end_date">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="adIsActive" name="is_active" value="1" checked>
                            <label class="form-check-label" for="adIsActive">
                                Active
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="saveAd()">Save Advertisement</button>
            </div>
        </div>
    </div>
</div>

<?php include "../../layouts/script.php"; ?>
<script>
let placements = [];
let ads = [];
let editingAdId = null;
let placementsLoaded = false;

// Load placements and ads on page load
document.addEventListener('DOMContentLoaded', function() {
    loadPlacements();
    loadAds();
    
    // Listen for modal show event to populate select
    const adModal = document.getElementById('adModal');
    if (adModal) {
        adModal.addEventListener('show.bs.modal', function() {
            // Always populate when modal opens
            if (placements.length > 0) {
                populatePlacementSelect();
            } else {
                // If placements not loaded yet, load them first
                loadPlacements().then(() => {
                    populatePlacementSelect();
                });
            }
        });
    }
});

// Load ad placements
async function loadPlacements() {
    try {
        const response = await fetch('/quizyall/backend/advertisements/get_placements.php');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        if (data.success) {
            placements = data.placements || [];
            console.log('Loaded placements:', placements.length, placements);
            placementsLoaded = true;
            renderPlacements();
            // Only populate if modal is open or select exists
            const select = document.getElementById('placementId');
            if (select && select.offsetParent !== null) {
                // Modal is visible, populate it
                populatePlacementSelect();
            }
        } else {
            console.error('Failed to load placements:', data.message);
            const select = document.getElementById('placementId');
            if (select) {
                select.innerHTML = '<option value="">Failed to load placements: ' + (data.message || 'Unknown error') + '</option>';
            }
        }
    } catch (error) {
        console.error('Error loading placements:', error);
        const select = document.getElementById('placementId');
        if (select) {
            select.innerHTML = '<option value="">Error loading placements</option>';
        }
        alert('Error loading placements. Please check console for details.');
    }
}

// Render placements
function renderPlacements() {
    const container = document.getElementById('placementsContainer');
    if (!container) return;
    
    if (placements.length === 0) {
        container.innerHTML = '<div class="col-12"><p class="text-secondary">No placements found. Please run the setup script.</p></div>';
        return;
    }
    
    container.innerHTML = placements.map(placement => `
        <div class="col-md-4 mb-3">
            <div class="card bg-dark border-secondary">
                <div class="card-body">
                    <h6 class="card-title">${escapeHtml(placement.name)}</h6>
                    <p class="card-text text-secondary small">${escapeHtml(placement.description || '')}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-primary">${placement.width} x ${placement.height}px</span>
                        <span class="text-secondary small">${escapeHtml(placement.location)}</span>
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

// Populate placement select dropdown
function populatePlacementSelect() {
    const select = document.getElementById('placementId');
    if (!select) {
        console.warn('Placement select element not found');
        return;
    }
    
    if (placements.length === 0) {
        select.innerHTML = '<option value="">No placements available. Please run setup script.</option>';
        console.warn('No placements loaded');
        return;
    }
    
    console.log('Populating placement select with', placements.length, 'placements');
    
    select.innerHTML = '<option value="">Select a placement</option>' + 
        placements.map(p => `<option value="${p.id}" data-width="${p.width}" data-height="${p.height}" data-location="${escapeHtml(p.location)}">${escapeHtml(p.name)} (${p.width}x${p.height}) - ${escapeHtml(p.location)}</option>`).join('');
    
    // Remove existing event listeners by cloning the select
    const newSelect = select.cloneNode(true);
    select.parentNode.replaceChild(newSelect, select);
    
    // Update image size hint when placement changes
    const updatedSelect = document.getElementById('placementId');
    if (updatedSelect) {
        updatedSelect.addEventListener('change', function() {
            const selected = updatedSelect.options[updatedSelect.selectedIndex];
            if (selected.value) {
                const width = selected.getAttribute('data-width');
                const height = selected.getAttribute('data-height');
                const location = selected.getAttribute('data-location');
                const imageSizeEl = document.getElementById('imageSize');
                const placementInfoEl = document.getElementById('placementInfo');
                if (imageSizeEl) {
                    imageSizeEl.textContent = `${width} x ${height}`;
                }
                if (placementInfoEl) {
                    placementInfoEl.textContent = `Location: ${location}`;
                }
            }
        });
    }
}

// Load advertisements
async function loadAds() {
    try {
        const response = await fetch('/quizyall/backend/advertisements/get_ads.php');
        const data = await response.json();
        
        if (data.success) {
            ads = data.ads;
            renderAds();
        }
    } catch (error) {
        console.error('Error loading ads:', error);
    }
}

// Render advertisements table
function renderAds() {
    const tbody = document.getElementById('adsTableBody');
    if (!tbody) return;
    
    if (ads.length === 0) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-secondary">No advertisements found</td></tr>';
        return;
    }
    
    tbody.innerHTML = ads.map(ad => `
        <tr>
            <td>${ad.id}</td>
            <td><img src="/quizyall/${ad.image_path}" alt="${escapeHtml(ad.title)}" style="max-width: 100px; max-height: 60px; object-fit: cover; border-radius: 4px;"></td>
            <td>${escapeHtml(ad.title)}</td>
            <td>${escapeHtml(ad.placement_name)}</td>
            <td><span class="badge bg-secondary">${escapeHtml(ad.location)}</span></td>
            <td>
                <span class="badge ${ad.is_active ? 'bg-success' : 'bg-secondary'}">
                    ${ad.is_active ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td>${ad.clicks}</td>
            <td>${ad.impressions}</td>
            <td>
                <button class="btn btn-sm btn-primary" onclick="editAd(${ad.id})">
                    <i class="bi bi-pencil"></i>
                </button>
                <button class="btn btn-sm btn-danger" onclick="deleteAd(${ad.id})">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

// Show create ad modal
function showCreateAdModal() {
    editingAdId = null;
    document.getElementById('adModalTitle').textContent = 'Create Advertisement';
    document.getElementById('adForm').reset();
    document.getElementById('adId').value = '';
    document.getElementById('currentImagePreview').style.display = 'none';
    document.getElementById('adImage').required = true;
    document.getElementById('adIsActive').checked = true;
    
    // Reset placement select to loading state
    const select = document.getElementById('placementId');
    if (select) {
        select.innerHTML = '<option value="">Loading placements...</option>';
    }
    
    // Ensure placements are loaded and select is populated
    if (placements.length === 0) {
        console.log('Placements not loaded, loading now...');
        loadPlacements().then(() => {
            populatePlacementSelect();
            // Wait a bit for DOM to update
            setTimeout(() => {
                const modal = new bootstrap.Modal(document.getElementById('adModal'));
                modal.show();
            }, 100);
        });
    } else {
        // Re-populate select in case modal was already shown
        populatePlacementSelect();
        const modal = new bootstrap.Modal(document.getElementById('adModal'));
        modal.show();
    }
}

// Edit ad
async function editAd(adId) {
    try {
        const response = await fetch(`/quizyall/backend/advertisements/get_ad.php?id=${adId}`);
        const data = await response.json();
        
        if (data.success) {
            const ad = data.ad;
            editingAdId = ad.id;
            
            document.getElementById('adModalTitle').textContent = 'Edit Advertisement';
            document.getElementById('adId').value = ad.id;
            document.getElementById('placementId').value = ad.placement_id;
            document.getElementById('adTitle').value = ad.title;
            document.getElementById('adLinkUrl').value = ad.link_url || '';
            document.getElementById('adStartDate').value = ad.start_date || '';
            document.getElementById('adEndDate').value = ad.end_date || '';
            document.getElementById('adIsActive').checked = ad.is_active;
            document.getElementById('adImage').required = false;
            
            // Show current image
            document.getElementById('currentImage').src = '/quizyall/' + ad.image_path;
            document.getElementById('currentImagePreview').style.display = 'block';
            
            // Update image size hint
            document.getElementById('imageSize').textContent = `${ad.width} x ${ad.height}`;
            document.getElementById('placementInfo').textContent = `Location: ${ad.location}`;
            
            const modal = new bootstrap.Modal(document.getElementById('adModal'));
            modal.show();
        }
    } catch (error) {
        console.error('Error loading ad:', error);
        alert('Failed to load advertisement');
    }
}

// Save ad (create or update)
async function saveAd() {
    const form = document.getElementById('adForm');
    const formData = new FormData(form);
    
    // Validate
    if (!formData.get('placement_id') || !formData.get('title')) {
        alert('Please fill in all required fields');
        return;
    }
    
    if (!editingAdId && !formData.get('image').size) {
        alert('Please upload an image');
        return;
    }
    
    const url = editingAdId 
        ? '/quizyall/backend/advertisements/update_ad.php'
        : '/quizyall/backend/advertisements/create_ad.php';
    
    try {
        const response = await fetch(url, {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            bootstrap.Modal.getInstance(document.getElementById('adModal')).hide();
            loadAds();
        } else {
            alert('Error: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error saving ad:', error);
        alert('Failed to save advertisement');
    }
}

// Delete ad
async function deleteAd(adId) {
    if (!confirm('Are you sure you want to delete this advertisement?')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('id', adId);
        
        const response = await fetch('/quizyall/backend/advertisements/delete_ad.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            loadAds();
        } else {
            alert('Error: ' + (data.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error deleting ad:', error);
        alert('Failed to delete advertisement');
    }
}

// Escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>


