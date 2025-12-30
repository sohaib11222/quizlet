<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Create Subject</h1>
                    <div class="admin-page-actions">
                        <a href="/quizyall/subject-management" class="admin-btn-secondary d-inline-flex align-items-center gap-2 text-decoration-none">
                            <i class="bi bi-arrow-left"></i>
                            Back to Subjects
                        </a>
                    </div>
                </div>

                <div class="card bg-dark border-secondary rounded-3 shadow-sm mx-auto" style="max-width: 900px; background: #2E3856 !important; border-color: #586380 !important;">
                    <div class="card-body p-4">
                        <form id="createSubjectForm" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-4">
                                        <label for="name" class="form-label text-white fw-semibold">
                                            Subject Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" class="form-control bg-dark text-white border-secondary" id="name" name="name" required 
                                               placeholder="e.g., Chemistry" style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                    </div>

                                    <div class="mb-4">
                                        <label for="slug" class="form-label text-white fw-semibold">Slug</label>
                                        <input type="text" class="form-control bg-dark text-white border-secondary" id="slug" name="slug" 
                                               placeholder="Auto-generated from name (e.g., chemistry)" style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                    </div>

                                    <div class="mb-4">
                                        <label for="description" class="form-label text-white fw-semibold">Description</label>
                                        <textarea class="form-control bg-dark text-white border-secondary" id="description" name="description" rows="4"
                                                  placeholder="Brief description of the subject" style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;"></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label for="icon" class="form-label text-white fw-semibold">Icon</label>
                                            <input type="text" class="form-control bg-dark text-white border-secondary" id="icon" name="icon" 
                                                   value="bi-grid"
                                                   placeholder="bi-flask" style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                           
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label for="color" class="form-label text-white fw-semibold">Color</label>
                                            <div class="d-flex align-items-center gap-2">
                                                <input type="color" class="form-control form-control-color" id="color" name="color" 
                                                       value="#3b82f6" style="width: 60px; height: 38px; border: 1px solid #586380; border-radius: 8px; cursor: pointer;">
                                                <input type="text" class="form-control bg-dark text-white border-secondary" id="colorHex" 
                                                       value="#3b82f6" style="max-width: 120px; background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-4">
                                            <label for="display_order" class="form-label text-white fw-semibold">Display Order</label>
                                            <input type="number" class="form-control bg-dark text-white border-secondary" id="display_order" name="display_order" 
                                                   value="0" style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                        </div>

                                        <div class="col-md-6 mb-4">
                                            <label class="form-label text-white fw-semibold">Status</label>
                                            <div class="form-check form-switch mt-2">
                                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked
                                                       style="width: 3rem; height: 1.5rem; background-color: #586380; border: none;">
                                                <label class="form-check-label text-white" for="is_active">
                                                    Active
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="mb-4">
                                        <label for="image" class="form-label text-white fw-semibold">Subject Image</label>
                                        <div class="border border-secondary border-2 rounded-3 p-4 text-center bg-dark position-relative" 
                                             style="border-style: dashed !important; border-color: #586380 !important; background: #0A092D !important; min-height: 250px; cursor: pointer;"
                                             id="imageUploadWrapper">
                                            <div id="imagePreview" class="d-none w-100">
                                                <img id="previewImg" src="" alt="Preview" class="w-100 rounded" style="height: 200px; object-fit: cover;">
                                                <button type="button" class="btn btn-sm btn-danger mt-2 w-100" id="removeImage">
                                                    <i class="bi bi-trash"></i> Remove Image
                                                </button>
                                            </div>
                                            <div id="imagePlaceholder">
                                                <i class="bi bi-image text-secondary" style="font-size: 3rem;"></i>
                                                <p class="text-white mt-2 mb-2">Click to upload image</p>
                                                <small class="text-white">JPG, PNG, GIF, WEBP (Max 5MB)</small>
                                            </div>
                                            <input type="file" class="d-none" id="image" name="image" 
                                                   accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 justify-content-end mt-4 pt-4 border-top border-secondary">
                                <a href="/quizyall/subject-management" class="btn btn-secondary px-4 py-2 fw-semibold rounded">Cancel</a>
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold rounded">
                                    <i class="bi bi-check-lg"></i> Create Subject
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        <script>
        // Image preview functionality
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const imagePlaceholder = document.getElementById('imagePlaceholder');
        const previewImg = document.getElementById('previewImg');
        const removeImageBtn = document.getElementById('removeImage');
        const imageUploadWrapper = document.getElementById('imageUploadWrapper');

        // Click on wrapper to trigger file input
        imageUploadWrapper.addEventListener('click', function(e) {
            if (removeImageBtn && e.target !== removeImageBtn && !removeImageBtn.contains(e.target)) {
                imageInput.click();
            }
        });

        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file size (5MB max)
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size exceeds 5MB limit');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePlaceholder.classList.add('d-none');
                    imagePreview.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            }
        });

        removeImageBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            imageInput.value = '';
            imagePreview.classList.add('d-none');
            imagePlaceholder.classList.remove('d-none');
        });

        // Color picker sync
        document.getElementById('color').addEventListener('input', function() {
            document.getElementById('colorHex').value = this.value;
        });

        document.getElementById('colorHex').addEventListener('input', function() {
            if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                document.getElementById('color').value = this.value;
            }
        });

        // Form submission
        document.getElementById('createSubjectForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const isActive = document.getElementById('is_active').checked ? 1 : 0;
            formData.set('is_active', isActive);

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Creating...';

            try {
                const response = await fetch('/quizyall/backend/subjects/create_subject.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    window.location.href = '/quizyall/subject-management';
                } else {
                    alert(data.message || 'Failed to create subject');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            } catch (error) {
                alert('An error occurred. Please try again.');
                console.error('Error:', error);
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }
        });

        // Auto-generate slug from name
        document.getElementById('name').addEventListener('input', function() {
            const slugInput = document.getElementById('slug');
            if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
                const slug = this.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-');
                slugInput.value = slug;
                slugInput.dataset.autoGenerated = 'true';
            }
        });

        document.getElementById('slug').addEventListener('input', function() {
            this.dataset.autoGenerated = 'false';
        });
        </script>
    </div>

  <?php include "../../layouts/script.php"; ?>
