<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>
<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Create Textbook</h1>
                    <div class="admin-page-actions">
                        <a href="/quizyall/textbook-management" class="admin-btn-secondary d-inline-flex align-items-center gap-2 text-decoration-none">
                            <i class="bi bi-arrow-left"></i>
                            Back to Textbooks
                        </a>
                    </div>
                </div>

                <div class="card bg-dark border-secondary rounded-3 shadow-sm mx-auto" style="max-width: 900px; background: #2E3856 !important; border-color: #586380 !important;">
                    <div class="card-body p-4">
                        <form id="createTextbookForm">
                            <div class="mb-4">
                                <label for="subject_id" class="form-label text-white fw-semibold">
                                    Subject <span class="text-danger">*</span>
                                </label>
                                <select class="form-control bg-dark text-white border-secondary" id="subject_id" name="subject_id" required
                                        style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                    <option value="">Select a subject</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="title" class="form-label text-white fw-semibold">
                                    Title <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control bg-dark text-white border-secondary" id="title" name="title" required 
                                       placeholder="e.g., Chemistry: The Central Science"
                                       style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="edition" class="form-label text-white fw-semibold">Edition</label>
                                    <input type="text" class="form-control bg-dark text-white border-secondary" id="edition" name="edition" 
                                           placeholder="e.g., 14 or 14th"
                                           style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="isbn" class="form-label text-white fw-semibold">
                                        ISBN <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control bg-dark text-white border-secondary" id="isbn" name="isbn" required 
                                           placeholder="e.g., 9780134414232"
                                           style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="authors" class="form-label text-white fw-semibold">Authors (JSON array or comma-separated)</label>
                                <textarea class="form-control bg-dark text-white border-secondary" id="authors" name="authors" rows="3"
                                          placeholder='["Author 1", "Author 2"] or Author 1, Author 2'
                                          style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;"></textarea>
                                <small class="text-muted" style="color: #9ca3af !important;">Enter authors as JSON array or comma-separated list</small>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label text-white fw-semibold">Description</label>
                                <textarea class="form-control bg-dark text-white border-secondary" id="description" name="description" rows="4"
                                          placeholder="Brief description of the textbook"
                                          style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;"></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="cover_image" class="form-label text-white fw-semibold">Cover Image</label>
                                <input type="file" class="form-control bg-dark text-white border-secondary" id="cover_image" name="cover_image" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif,image/webp"
                                       style="background: #0A092D !important; border-color: #586380 !important; color: #ffffff !important;">
                                <small class="text-muted" style="color: #9ca3af !important;">JPG, PNG, GIF, or WEBP (max 5MB)</small>
                                <div id="coverPreview" class="mt-2" style="display: none;">
                                    <img id="previewImg" src="" alt="Preview" style="max-width: 200px; max-height: 260px; border-radius: 8px;">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-white fw-semibold">Status</label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked
                                           style="width: 3rem; height: 1.5rem; background-color: #586380; border: none;">
                                    <label class="form-check-label text-white" for="is_active">
                                        Active
                                    </label>
                                </div>
                            </div>

                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary" style="background: #3b82f6; border: none;">
                                    <i class="bi bi-check-lg"></i> Create Textbook
                                </button>
                                <a href="/quizyall/textbook-management" class="btn btn-secondary" style="background: #586380; border: none;">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

    <script>
        // Load subjects
        async function loadSubjects() {
            try {
                const response = await fetch('/quizyall/backend/subjects/get_subjects.php');
                const data = await response.json();
                
                if (data.success && data.subjects) {
                    const select = document.getElementById('subject_id');
                    data.subjects.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject.id;
                        option.textContent = subject.name;
                        select.appendChild(option);
                    });
                }
            } catch (error) {
                console.error('Error loading subjects:', error);
            }
        }

        // Preview cover image
        document.getElementById('cover_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('coverPreview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });

        // Handle form submission
        document.getElementById('createTextbookForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData();
            formData.append('subject_id', document.getElementById('subject_id').value);
            formData.append('title', document.getElementById('title').value);
            formData.append('edition', document.getElementById('edition').value);
            formData.append('isbn', document.getElementById('isbn').value);
            
            // Handle authors - try to parse as JSON, otherwise treat as comma-separated
            let authors = document.getElementById('authors').value.trim();
            if (authors) {
                try {
                    JSON.parse(authors); // Validate JSON
                    formData.append('authors', authors);
                } catch (e) {
                    // Convert comma-separated to JSON array
                    const authorsArray = authors.split(',').map(a => a.trim()).filter(a => a);
                    formData.append('authors', JSON.stringify(authorsArray));
                }
            }
            
            formData.append('description', document.getElementById('description').value);
            formData.append('is_active', document.getElementById('is_active').checked ? 1 : 0);

            // Upload cover image if provided
            const coverFile = document.getElementById('cover_image').files[0];
            if (coverFile) {
                const uploadFormData = new FormData();
                uploadFormData.append('cover_image', coverFile);
                
                try {
                    const uploadResponse = await fetch('/quizyall/backend/textbooks/upload_cover.php', {
                        method: 'POST',
                        body: uploadFormData
                    });
                    const uploadData = await uploadResponse.json();
                    
                    if (uploadData.success) {
                        formData.append('cover_image', uploadData.path);
                    } else {
                        alert('Error uploading cover image: ' + uploadData.message);
                        return;
                    }
                } catch (error) {
                    console.error('Error uploading cover:', error);
                    alert('Error uploading cover image');
                    return;
                }
            }

            try {
                const response = await fetch('/quizyall/backend/textbooks/create_textbook.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alert('Textbook created successfully!');
                    window.location.href = '/quizyall/textbook-management';
                } else {
                    alert('Error: ' + (data.message || 'Failed to create textbook'));
                }
            } catch (error) {
                console.error('Error creating textbook:', error);
                alert('Error creating textbook. Please try again.');
            }
        });

        document.addEventListener('DOMContentLoaded', loadSubjects);
    </script>

<?php include "../../layouts/script.php"; ?>


