// Image Review JavaScript

let currentImageId = null;
let currentImageSrc = null;

document.addEventListener('DOMContentLoaded', function () {
    console.log('Image Review page loaded');

    // Initialize with pending images
    filterImages('pending');
});

// Filter images by status
window.filterImages = function (status) {
    // Update tabs
    document.querySelectorAll('.review-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelector(`[data-filter="${status}"]`).classList.add('active');

    // Show/hide sections
    document.querySelectorAll('.review-section').forEach(section => {
        section.style.display = 'none';
    });

    if (status === 'pending') {
        document.getElementById('pendingSection').style.display = 'block';
    } else if (status === 'approved') {
        document.getElementById('approvedSection').style.display = 'block';
    } else if (status === 'rejected') {
        document.getElementById('rejectedSection').style.display = 'block';
    }

    // Update counts (simulating backend)
    updateCounts();
};

// View image in full size modal
window.viewImageFull = function (imageSrc, imageId) {
    currentImageSrc = imageSrc;
    currentImageId = imageId;
    const modal = document.getElementById('imageViewModal');
    const fullImage = document.getElementById('fullSizeImage');

    if (modal && fullImage) {
        fullImage.src = imageSrc;
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
    }
};

// Close image modal
window.closeImageModal = function () {
    const modal = document.getElementById('imageViewModal');
    modal.style.display = 'none';
    document.body.style.overflow = '';
    currentImageId = null;
    currentImageSrc = null;
};

// Approve image
window.approveImage = function (imageId) {
    currentImageId = imageId;

    if (confirm('Are you sure you want to approve this image?')) {
        const card = event.target.closest('.image-review-card');
        card.classList.remove('pending');
        card.classList.add('approved');

        // Move to approved section (simulating backend)
        moveImageToSection(card, 'approved');

        showNotification('Image approved successfully', 'success');
        updateCounts();
    }
};

// Reject image
window.rejectImage = function (imageId) {
    currentImageId = imageId;

    const reason = prompt('Please provide a reason for rejection (optional):');

    if (reason !== null) {
        const card = event.target.closest('.image-review-card');
        card.classList.remove('pending');
        card.classList.add('rejected');

        // Move to rejected section (simulating backend)
        moveImageToSection(card, 'rejected');

        showNotification('Image rejected', 'info');
        updateCounts();
    }
};

// Approve from modal
window.approveFromModal = function () {
    if (currentImageId) {
        approveImage(currentImageId);
        closeImageModal();
    }
};

// Reject from modal
window.rejectFromModal = function () {
    if (currentImageId) {
        rejectImage(currentImageId);
        closeImageModal();
    }
};

// Move image to different section
function moveImageToSection(card, section) {
    // In a real application, this would update the backend
    // For now, we'll just update the UI
    const sectionElement = document.getElementById(`${section}Section`);
    const grid = sectionElement.querySelector('.review-grid');

    // Remove empty state if exists
    const emptyState = grid.querySelector('.empty-state');
    if (emptyState) {
        emptyState.remove();
    }

    // Clone and move card
    const newCard = card.cloneNode(true);
    newCard.querySelector('.image-actions').innerHTML = `
        <button class="btn-approve" disabled style="opacity: 0.5;">
            <i class="bi bi-check-lg"></i>
            <span>${section === 'approved' ? 'Approved' : 'Rejected'}</span>
        </button>
    `;
    grid.appendChild(newCard);

    // Remove from current section
    card.remove();
}

// Update counts
function updateCounts() {
    const pendingCount = document.querySelectorAll('#pendingSection .image-review-card').length;
    const approvedCount = document.querySelectorAll('#approvedSection .image-review-card').length;
    const rejectedCount = document.querySelectorAll('#rejectedSection .image-review-card').length;

    document.getElementById('pendingCount').textContent = pendingCount;
    document.getElementById('approvedCount').textContent = approvedCount;
    document.getElementById('rejectedCount').textContent = rejectedCount;
}

// Show notification
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `review-notification review-notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        background: ${type === 'success' ? '#10b981' : '#3b82f6'};
        color: #ffffff;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;

    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Close modal on Escape key
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        closeImageModal();
    }
});

