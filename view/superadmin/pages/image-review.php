<?php
require_once '../../../backend/sessions/session.php';
requireAdmin();
include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="admin-content">
                <h1 class="admin-page-title">Image Review</h1>
                <p class="admin-page-description">Review and approve or reject uploaded images before they are published.</p>

                <!-- Review Tabs -->
                <div class="review-tabs">
                    <button class="review-tab active" data-filter="pending" onclick="filterImages('pending')">
                        <i class="bi bi-clock-history"></i>
                        <span>Pending</span>
                        <span class="tab-badge" id="pendingCount">3</span>
                    </button>
                    <button class="review-tab" data-filter="approved" onclick="filterImages('approved')">
                        <i class="bi bi-check-circle"></i>
                        <span>Approved</span>
                        <span class="tab-badge" id="approvedCount">12</span>
                    </button>
                    <button class="review-tab" data-filter="rejected" onclick="filterImages('rejected')">
                        <i class="bi bi-x-circle"></i>
                        <span>Rejected</span>
                        <span class="tab-badge" id="rejectedCount">2</span>
                    </button>
                </div>

                <!-- Pending Images Section -->
                <div class="review-section" id="pendingSection">
                    <div class="review-grid">
                        <!-- Image Review Card 1 -->
                        <div class="image-review-card pending">
                            <div class="image-preview">
                                <img src="/quizyall/assets/admin/images/sample-image-1.jpg" alt="Uploaded Image" class="review-image" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22%3E%3Crect fill=%22%233d4a6b%22 width=%22200%22 height=%22200%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23ffffff%22 font-family=%22Arial%22 font-size=%2214%22%3EImage Preview%3C/text%3E%3C/svg%3E'">
                                <div class="image-overlay">
                                    <button class="btn-image-view" onclick="viewImageFull('/quizyall/assets/admin/images/sample-image-1.jpg', 'img-1')">
                                        <i class="bi bi-zoom-in"></i>
                                        <span>View Full Size</span>
                                    </button>
                                </div>
                            </div>
                            <div class="image-info">
                                <div class="image-meta">
                                    <div class="image-user">
                                        <i class="bi bi-person"></i>
                                        <span>john_doe</span>
                                    </div>
                                    <div class="image-date">
                                        <i class="bi bi-calendar"></i>
                                        <span>2 hours ago</span>
                                    </div>
                                </div>
                                <div class="image-details">
                                    <div class="image-description">Flashcard set cover image</div>
                                    <div class="image-stats">
                                        <span><i class="bi bi-file-image"></i> 2.4 MB</span>
                                        <span><i class="bi bi-rulers"></i> 1920 x 1080</span>
                                    </div>
                                </div>
                            </div>
                            <div class="image-actions">
                                <button class="btn-approve" onclick="approveImage('img-1')">
                                    <i class="bi bi-check-lg"></i>
                                    <span>Approve</span>
                                </button>
                                <button class="btn-reject" onclick="rejectImage('img-1')">
                                    <i class="bi bi-x-lg"></i>
                                    <span>Reject</span>
                                </button>
                            </div>
                        </div>

                        <!-- Image Review Card 2 -->
                        <div class="image-review-card pending">
                            <div class="image-preview">
                                <img src="/quizyall/assets/admin/images/sample-image-2.jpg" alt="Uploaded Image" class="review-image" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22%3E%3Crect fill=%22%233d4a6b%22 width=%22200%22 height=%22200%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23ffffff%22 font-family=%22Arial%22 font-size=%2214%22%3EImage Preview%3C/text%3E%3C/svg%3E'">
                                <div class="image-overlay">
                                    <button class="btn-image-view" onclick="viewImageFull('/quizyall/assets/admin/images/sample-image-2.jpg', 'img-2')">
                                        <i class="bi bi-zoom-in"></i>
                                        <span>View Full Size</span>
                                    </button>
                                </div>
                            </div>
                            <div class="image-info">
                                <div class="image-meta">
                                    <div class="image-user">
                                        <i class="bi bi-person"></i>
                                        <span>jane_smith</span>
                                    </div>
                                    <div class="image-date">
                                        <i class="bi bi-calendar"></i>
                                        <span>5 hours ago</span>
                                    </div>
                                </div>
                                <div class="image-details">
                                    <div class="image-description">Profile picture update</div>
                                    <div class="image-stats">
                                        <span><i class="bi bi-file-image"></i> 1.8 MB</span>
                                        <span><i class="bi bi-rulers"></i> 800 x 800</span>
                                    </div>
                                </div>
                            </div>
                            <div class="image-actions">
                                <button class="btn-approve" onclick="approveImage('img-2')">
                                    <i class="bi bi-check-lg"></i>
                                    <span>Approve</span>
                                </button>
                                <button class="btn-reject" onclick="rejectImage('img-2')">
                                    <i class="bi bi-x-lg"></i>
                                    <span>Reject</span>
                                </button>
                            </div>
                        </div>

                        <!-- Image Review Card 3 -->
                        <div class="image-review-card pending">
                            <div class="image-preview">
                                <img src="/quizyall/assets/admin/images/sample-image-3.jpg" alt="Uploaded Image" class="review-image" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22%3E%3Crect fill=%22%233d4a6b%22 width=%22200%22 height=%22200%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23ffffff%22 font-family=%22Arial%22 font-size=%2214%22%3EImage Preview%3C/text%3E%3C/svg%3E'">
                                <div class="image-overlay">
                                    <button class="btn-image-view" onclick="viewImageFull('/quizyall/assets/admin/images/sample-image-3.jpg', 'img-3')">
                                        <i class="bi bi-zoom-in"></i>
                                        <span>View Full Size</span>
                                    </button>
                                </div>
                            </div>
                            <div class="image-info">
                                <div class="image-meta">
                                    <div class="image-user">
                                        <i class="bi bi-person"></i>
                                        <span>alex_wilson</span>
                                    </div>
                                    <div class="image-date">
                                        <i class="bi bi-calendar"></i>
                                        <span>1 day ago</span>
                                    </div>
                                </div>
                                <div class="image-details">
                                    <div class="image-description">Study material illustration</div>
                                    <div class="image-stats">
                                        <span><i class="bi bi-file-image"></i> 3.2 MB</span>
                                        <span><i class="bi bi-rulers"></i> 1600 x 900</span>
                                    </div>
                                </div>
                            </div>
                            <div class="image-actions">
                                <button class="btn-approve" onclick="approveImage('img-3')">
                                    <i class="bi bi-check-lg"></i>
                                    <span>Approve</span>
                                </button>
                                <button class="btn-reject" onclick="rejectImage('img-3')">
                                    <i class="bi bi-x-lg"></i>
                                    <span>Reject</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approved Images Section -->
                <div class="review-section" id="approvedSection" style="display: none;">
                    <div class="review-grid">
                        <div class="empty-state">
                            <i class="bi bi-check-circle"></i>
                            <p>No approved images to display</p>
                        </div>
                    </div>
                </div>

                <!-- Rejected Images Section -->
                <div class="review-section" id="rejectedSection" style="display: none;">
                    <div class="review-grid">
                        <div class="empty-state">
                            <i class="bi bi-x-circle"></i>
                            <p>No rejected images to display</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Image View Modal -->
    <div class="image-view-modal" id="imageViewModal" style="display: none;">
        <div class="image-modal-overlay" onclick="closeImageModal()"></div>
        <div class="image-modal-content">
            <button class="image-modal-close" onclick="closeImageModal()">
                <i class="bi bi-x-lg"></i>
            </button>
            <img src="" alt="Full Size Image" class="full-size-image" id="fullSizeImage">
            <div class="image-modal-actions">
                <button class="btn-approve" onclick="approveFromModal()">
                    <i class="bi bi-check-lg"></i>
                    <span>Approve</span>
                </button>
                <button class="btn-reject" onclick="rejectFromModal()">
                    <i class="bi bi-x-lg"></i>
                    <span>Reject</span>
                </button>
            </div>
        </div>
    </div>

<?php include "../layouts/script.php"; ?>
</body>

</html>

