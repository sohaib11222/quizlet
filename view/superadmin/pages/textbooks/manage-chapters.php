<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();

$textbook_id = isset($_GET['textbook_id']) ? intval($_GET['textbook_id']) : 0;
if (!$textbook_id) {
    header('Location: /quizyall/textbook-management');
    exit();
}

include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>
<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title" id="textbookTitle">Manage Chapters</h1>
                    <div class="admin-page-actions">
                        <a href="/quizyall/textbook-management" class="admin-btn-secondary d-inline-flex align-items-center gap-2 text-decoration-none">
                            <i class="bi bi-arrow-left"></i>
                            Back to Textbooks
                        </a>
                    </div>
                </div>

                <!-- Textbook Info Card -->
                <div class="card bg-dark border-secondary rounded-3 shadow-sm mb-4" style="background: #2E3856 !important; border-color: #586380 !important;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3" id="textbookInfo">
                            <div style="text-align: center; padding: 2rem; color: #9ca3af;">
                                <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                                <p style="margin-top: 1rem; margin-bottom: 0;">Loading textbook...</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chapters Section -->
                <div class="card bg-dark border-secondary rounded-3 shadow-sm" style="background: #2E3856 !important; border-color: #586380 !important;">
                    <div class="card-header d-flex justify-content-between align-items-center" style="background: #1a1a2e !important; border-color: #586380 !important;">
                        <h5 class="mb-0 text-white">Chapters & Exercises</h5>
                        <button class="btn btn-primary btn-sm" onclick="showAddChapterModal()" style="background: #3b82f6; border: none;">
                            <i class="bi bi-plus-lg"></i> Add Chapter
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <div id="chaptersList">
                            <div style="text-align: center; padding: 2rem; color: #9ca3af;">
                                <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                                <p style="margin-top: 1rem; margin-bottom: 0;">Loading chapters...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    <!-- Add/Edit Chapter Modal -->
    <div class="modal fade" id="chapterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="background: #2E3856; border-color: #586380;">
                <div class="modal-header" style="border-color: #586380;">
                    <h5 class="modal-title text-white" id="chapterModalTitle">Add Chapter</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="chapterForm">
                        <input type="hidden" id="chapterId" name="id">
                        <input type="hidden" id="chapterTextbookId" name="textbook_id" value="<?php echo $textbook_id; ?>">
                        
                        <div class="mb-3">
                            <label for="chapterNumber" class="form-label text-white">Chapter Number <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="chapterNumber" name="chapter_number" required min="1"
                                   style="background: #0A092D; border-color: #586380; color: #fff;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="chapterTitle" class="form-label text-white">Chapter Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="chapterTitle" name="title" required
                                   style="background: #0A092D; border-color: #586380; color: #fff;">
                        </div>
                        
                        <div class="mb-3">
                            <label for="chapterDisplayOrder" class="form-label text-white">Display Order</label>
                            <input type="number" class="form-control" id="chapterDisplayOrder" name="display_order" value="0" min="0"
                                   style="background: #0A092D; border-color: #586380; color: #fff;">
                        </div>
                    </form>
                </div>
                <div class="modal-footer" style="border-color: #586380;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveChapter()" style="background: #3b82f6; border: none;">Save Chapter</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Exercise Modal -->
    <div class="modal fade" id="exerciseModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="background: #2E3856; border-color: #586380;">
                <div class="modal-header" style="border-color: #586380;">
                    <h5 class="modal-title text-white" id="exerciseModalTitle">Add Exercise</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="exerciseForm">
                        <input type="hidden" id="exerciseId" name="id">
                        <input type="hidden" id="exerciseTextbookId" name="textbook_id" value="<?php echo $textbook_id; ?>">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="exerciseChapterSelect" class="form-label text-white">Chapter <span class="text-danger">*</span></label>
                                <select class="form-control" id="exerciseChapterSelect" name="chapter_id" required
                                        style="background: #0A092D; border-color: #586380; color: #fff;">
                                    <option value="">Select Chapter</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="pageNumber" class="form-label text-white">Page Number <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="pageNumber" name="page_number" required min="1"
                                       style="background: #0A092D; border-color: #586380; color: #fff;">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="exerciseName" class="form-label text-white">Exercise Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="exerciseName" name="exercise_name" required
                                       placeholder="e.g., Exercise 1.1"
                                       style="background: #0A092D; border-color: #586380; color: #fff;">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="exerciseNumber" class="form-label text-white">Exercise Number</label>
                                <input type="number" class="form-control" id="exerciseNumber" name="exercise_number" min="1"
                                       style="background: #0A092D; border-color: #586380; color: #fff;">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="question" class="form-label text-white">Question</label>
                            <textarea class="form-control" id="question" name="question" rows="3"
                                      style="background: #0A092D; border-color: #586380; color: #fff;"></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label text-white">Solution Steps</label>
                            <div id="solutionSteps">
                                <div class="solution-step mb-2 d-flex gap-2 align-items-start">
                                    <input type="number" class="form-control" name="step_number[]" value="1" min="1" placeholder="Step #" style="width: 80px; background: #0A092D; border-color: #586380; color: #fff;">
                                    <textarea class="form-control" name="step_content[]" rows="2" placeholder="Step content..." style="flex: 1; background: #0A092D; border-color: #586380; color: #fff;"></textarea>
                                    <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)" style="background: #ef4444; border: none;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="addSolutionStep()" style="background: #586380; border: none; margin-top: 0.5rem;">
                                <i class="bi bi-plus"></i> Add Step
                            </button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer" style="border-color: #586380;">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveExercise()" style="background: #3b82f6; border: none;">Save Exercise</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .chapter-card {
            background: #1a1a2e;
            border: 1px solid #586380;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .chapter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        .chapter-title {
            color: #fff;
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
        }
        .exercise-item {
            background: #0A092D;
            border: 1px solid #586380;
            border-radius: 6px;
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .exercise-info {
            flex: 1;
        }
        .exercise-name {
            color: #fff;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }
        .exercise-meta {
            color: #9ca3af;
            font-size: 0.85rem;
        }
        
        /* Modal input fields - override global styles */
        #chapterModal .form-control,
        #exerciseModal .form-control {
            background-color: #0A092D !important;
            border-color: #586380 !important;
            color: #ffffff !important;
            padding: 0.5rem 0.75rem !important;
            border: 1px solid #586380 !important;
            border-radius: 6px !important;
        }
        
        #chapterModal .form-control:focus,
        #exerciseModal .form-control:focus {
            background-color: #0A092D !important;
            border-color: #3b82f6 !important;
            color: #ffffff !important;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
        }
        
        #chapterModal .form-control::placeholder,
        #exerciseModal .form-control::placeholder {
            color: #9ca3af !important;
        }
        
        #chapterModal select.form-control,
        #exerciseModal select.form-control {
            background-color: #0A092D !important;
            border-color: #586380 !important;
            color: #ffffff !important;
        }
        
        #chapterModal textarea.form-control,
        #exerciseModal textarea.form-control {
            background-color: #0A092D !important;
            border-color: #586380 !important;
            color: #ffffff !important;
        }
    </style>

    <script>
        const textbookId = <?php echo $textbook_id; ?>;
        let textbookData = null;
        let chaptersData = [];

        // Load textbook info
        async function loadTextbook() {
            try {
                const response = await fetch(`/quizyall/backend/textbooks/get_textbook.php?id=${textbookId}`);
                const data = await response.json();
                
                if (data.success && data.textbook) {
                    textbookData = data.textbook;
                    chaptersData = data.textbook.chapters || [];
                    
                    // Update page title
                    document.getElementById('textbookTitle').textContent = `Manage Chapters - ${escapeHtml(data.textbook.title)}`;
                    
                    // Display textbook info
                    const coverImg = data.textbook.cover_image ? 
                        (data.textbook.cover_image.startsWith('http') ? data.textbook.cover_image : '/quizyall/' + data.textbook.cover_image) : 
                        '';
                    
                    document.getElementById('textbookInfo').innerHTML = `
                        ${coverImg ? `
                            <img src="${coverImg}" alt="${escapeHtml(data.textbook.title)}" 
                                 style="width: 80px; height: 100px; object-fit: cover; border-radius: 6px;"
                                 onerror="this.style.display='none';">
                        ` : `
                            <div style="width: 80px; height: 100px; background: #1a1a2e; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-book" style="font-size: 2rem; color: #586380;"></i>
                            </div>
                        `}
                        <div>
                            <h4 class="text-white mb-1">${escapeHtml(data.textbook.title)}</h4>
                            <p class="text-muted mb-1" style="color: #9ca3af !important;">
                                ${data.textbook.edition ? `Edition ${data.textbook.edition}` : ''} 
                                ${data.textbook.isbn ? `· ISBN: ${escapeHtml(data.textbook.isbn)}` : ''}
                            </p>
                            <p class="text-muted mb-0" style="color: #9ca3af !important;">
                                ${data.textbook.subject_name || 'No subject'}
                            </p>
                        </div>
                    `;
                    
                    displayChapters();
                } else {
                    document.getElementById('textbookInfo').innerHTML = `
                        <div class="text-danger">
                            <i class="bi bi-exclamation-triangle"></i> ${escapeHtml(data.message || 'Failed to load textbook')}
                        </div>
                    `;
                }
            } catch (error) {
                console.error('Error loading textbook:', error);
                document.getElementById('textbookInfo').innerHTML = `
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle"></i> Error loading textbook
                    </div>
                `;
            }
        }

        // Display chapters
        function displayChapters() {
            const container = document.getElementById('chaptersList');
            
            if (chaptersData.length === 0) {
                container.innerHTML = `
                    <div style="text-align: center; padding: 2rem; color: #9ca3af;">
                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                        <p style="margin-top: 1rem; margin-bottom: 0;">No chapters yet. Click "Add Chapter" to get started.</p>
                    </div>
                `;
                return;
            }
            
            container.innerHTML = chaptersData.map((chapter, chapterIndex) => {
                const exercises = chapter.exercises || [];
                return `
                    <div class="chapter-card">
                        <div class="chapter-header">
                            <h6 class="chapter-title">
                                Chapter ${chapter.chapter_number}: ${escapeHtml(chapter.title)}
                            </h6>
                            <div>
                                <button class="btn btn-sm btn-info me-2" onclick="showAddExerciseModal(${chapter.id})" style="background: #0dcaf0; border: none;">
                                    <i class="bi bi-plus"></i> Add Exercise
                                </button>
                                <button class="btn btn-sm btn-primary me-2" onclick="editChapter(${chapterIndex})" style="background: #3b82f6; border: none;">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteChapter(${chapter.id}, '${escapeHtml(chapter.title)}')" style="background: #ef4444; border: none;">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                        <div class="exercises-list">
                            ${exercises.length > 0 ? exercises.map((exercise, exerciseIndex) => `
                                <div class="exercise-item">
                                    <div class="exercise-info">
                                        <div class="exercise-name">${escapeHtml(exercise.exercise_name)}</div>
                                        <div class="exercise-meta">
                                            Page ${exercise.page_number}
                                            ${exercise.exercise_number ? `· Exercise #${exercise.exercise_number}` : ''}
                                            ${exercise.question ? `· Has question` : ''}
                                            ${exercise.rating ? `· ⭐ ${exercise.rating}` : ''}
                                        </div>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-primary me-2" onclick="editExercise(${chapterIndex}, ${exerciseIndex})" style="background: #3b82f6; border: none;">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteExercise(${exercise.id}, '${escapeHtml(exercise.exercise_name)}')" style="background: #ef4444; border: none;">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            `).join('') : `
                                <div style="text-align: center; padding: 1rem; color: #586380;">
                                    <i class="bi bi-inbox"></i> No exercises yet
                                </div>
                            `}
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Chapter Management
        function showAddChapterModal() {
            document.getElementById('chapterModalTitle').textContent = 'Add Chapter';
            document.getElementById('chapterForm').reset();
            document.getElementById('chapterId').value = '';
            document.getElementById('chapterTextbookId').value = textbookId;
            document.getElementById('chapterDisplayOrder').value = 0;
            new bootstrap.Modal(document.getElementById('chapterModal')).show();
        }

        function editChapter(chapterIndex) {
            const chapter = chaptersData[chapterIndex];
            document.getElementById('chapterModalTitle').textContent = 'Edit Chapter';
            document.getElementById('chapterId').value = chapter.id;
            document.getElementById('chapterTextbookId').value = textbookId;
            document.getElementById('chapterNumber').value = chapter.chapter_number;
            document.getElementById('chapterTitle').value = chapter.title;
            document.getElementById('chapterDisplayOrder').value = chapter.display_order || 0;
            new bootstrap.Modal(document.getElementById('chapterModal')).show();
        }

        async function saveChapter() {
            const form = document.getElementById('chapterForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const formData = new FormData(form);

            try {
                const response = await fetch('/quizyall/backend/textbooks/save_chapter.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('chapterModal')).hide();
                    alert('Chapter saved successfully');
                    loadTextbook();
                } else {
                    alert('Error: ' + (data.message || 'Failed to save chapter'));
                }
            } catch (error) {
                console.error('Error saving chapter:', error);
                alert('Error saving chapter. Please try again.');
            }
        }

        async function deleteChapter(id, title) {
            if (!confirm(`Are you sure you want to delete "Chapter ${title}"? This will also delete all exercises in this chapter. This action cannot be undone.`)) {
                return;
            }

            try {
                const formData = new FormData();
                formData.append('id', id);

                const response = await fetch('/quizyall/backend/textbooks/delete_chapter.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alert('Chapter deleted successfully');
                    loadTextbook();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete chapter'));
                }
            } catch (error) {
                console.error('Error deleting chapter:', error);
                alert('Error deleting chapter. Please try again.');
            }
        }

        // Exercise Management
        function showAddExerciseModal(chapterId) {
            document.getElementById('exerciseModalTitle').textContent = 'Add Exercise';
            document.getElementById('exerciseForm').reset();
            document.getElementById('exerciseId').value = '';
            document.getElementById('exerciseTextbookId').value = textbookId;
            
            // Populate chapter select
            const chapterSelect = document.getElementById('exerciseChapterSelect');
            chapterSelect.innerHTML = '<option value="">Select Chapter</option>';
            chaptersData.forEach(chapter => {
                const option = document.createElement('option');
                option.value = chapter.id;
                option.textContent = `Chapter ${chapter.chapter_number}: ${chapter.title}`;
                option.selected = chapter.id == chapterId;
                chapterSelect.appendChild(option);
            });
            
            // Reset solution steps
            document.getElementById('solutionSteps').innerHTML = `
                <div class="solution-step mb-2 d-flex gap-2 align-items-start">
                    <input type="number" class="form-control" name="step_number[]" value="1" min="1" placeholder="Step #" style="width: 80px; background: #0A092D; border-color: #586380; color: #fff;">
                    <textarea class="form-control" name="step_content[]" rows="2" placeholder="Step content..." style="flex: 1; background: #0A092D; border-color: #586380; color: #fff;"></textarea>
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)" style="background: #ef4444; border: none;">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
            
            new bootstrap.Modal(document.getElementById('exerciseModal')).show();
        }

        function editExercise(chapterIndex, exerciseIndex) {
            const exercise = chaptersData[chapterIndex].exercises[exerciseIndex];
            document.getElementById('exerciseModalTitle').textContent = 'Edit Exercise';
            document.getElementById('exerciseId').value = exercise.id;
            document.getElementById('exerciseTextbookId').value = textbookId;
            
            // Populate chapter select
            const chapterSelect = document.getElementById('exerciseChapterSelect');
            chapterSelect.innerHTML = '<option value="">Select Chapter</option>';
            chaptersData.forEach(chapter => {
                const option = document.createElement('option');
                option.value = chapter.id;
                option.textContent = `Chapter ${chapter.chapter_number}: ${chapter.title}`;
                option.selected = chapter.id == exercise.chapter_id;
                chapterSelect.appendChild(option);
            });
            
            document.getElementById('pageNumber').value = exercise.page_number;
            document.getElementById('exerciseName').value = exercise.exercise_name || '';
            document.getElementById('exerciseNumber').value = exercise.exercise_number || '';
            document.getElementById('question').value = exercise.question || '';
            
            // Load solution steps
            loadExerciseSteps(exercise.id);
            
            new bootstrap.Modal(document.getElementById('exerciseModal')).show();
        }

        async function loadExerciseSteps(exerciseId) {
            try {
                const response = await fetch(`/quizyall/backend/textbooks/get_exercise.php?id=${exerciseId}`);
                const data = await response.json();
                
                const stepsContainer = document.getElementById('solutionSteps');
                if (data.success && data.exercise && data.exercise.steps && data.exercise.steps.length > 0) {
                    stepsContainer.innerHTML = data.exercise.steps.map((step, index) => `
                        <div class="solution-step mb-2 d-flex gap-2 align-items-start">
                            <input type="number" class="form-control" name="step_number[]" value="${step.step_number}" min="1" placeholder="Step #" style="width: 80px; background: #0A092D; border-color: #586380; color: #fff;">
                            <textarea class="form-control" name="step_content[]" rows="2" placeholder="Step content..." style="flex: 1; background: #0A092D; border-color: #586380; color: #fff;">${escapeHtml(step.content)}</textarea>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)" style="background: #ef4444; border: none;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    `).join('');
                } else {
                    stepsContainer.innerHTML = `
                        <div class="solution-step mb-2 d-flex gap-2 align-items-start">
                            <input type="number" class="form-control" name="step_number[]" value="1" min="1" placeholder="Step #" style="width: 80px; background: #0A092D; border-color: #586380; color: #fff;">
                            <textarea class="form-control" name="step_content[]" rows="2" placeholder="Step content..." style="flex: 1; background: #0A092D; border-color: #586380; color: #fff;"></textarea>
                            <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)" style="background: #ef4444; border: none;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    `;
                }
            } catch (error) {
                console.error('Error loading exercise steps:', error);
            }
        }

        function addSolutionStep() {
            const container = document.getElementById('solutionSteps');
            const stepCount = container.children.length + 1;
            const stepDiv = document.createElement('div');
            stepDiv.className = 'solution-step mb-2 d-flex gap-2 align-items-start';
            stepDiv.innerHTML = `
                <input type="number" class="form-control" name="step_number[]" value="${stepCount}" min="1" placeholder="Step #" style="width: 80px; background: #0A092D; border-color: #586380; color: #fff;">
                <textarea class="form-control" name="step_content[]" rows="2" placeholder="Step content..." style="flex: 1; background: #0A092D; border-color: #586380; color: #fff;"></textarea>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)" style="background: #ef4444; border: none;">
                    <i class="bi bi-trash"></i>
                </button>
            `;
            container.appendChild(stepDiv);
        }

        function removeStep(button) {
            const container = document.getElementById('solutionSteps');
            if (container.children.length > 1) {
                button.closest('.solution-step').remove();
            } else {
                alert('At least one step is required');
            }
        }

        async function saveExercise() {
            const form = document.getElementById('exerciseForm');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const formData = new FormData(form);
            
            // Collect solution steps
            const steps = [];
            const stepNumbers = formData.getAll('step_number[]');
            const stepContents = formData.getAll('step_content[]');
            
            formData.delete('step_number[]');
            formData.delete('step_content[]');
            
            stepNumbers.forEach((stepNumber, index) => {
                const content = stepContents[index] ? stepContents[index].trim() : '';
                if (content) {
                    steps.push({
                        step_number: parseInt(stepNumber) || (index + 1),
                        content: content,
                        display_order: index
                    });
                }
            });
            
            formData.append('steps', JSON.stringify(steps));

            try {
                const response = await fetch('/quizyall/backend/textbooks/save_exercise.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('Response is not JSON:', text);
                    throw new Error('Server returned invalid response. Check console for details.');
                }

                console.log('Save exercise response:', data);

                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById('exerciseModal')).hide();
                    alert('Exercise saved successfully');
                    loadTextbook();
                } else {
                    alert('Error: ' + (data.message || 'Failed to save exercise'));
                }
            } catch (error) {
                console.error('Error saving exercise:', error);
                alert('Error saving exercise: ' + error.message + '\n\nCheck browser console for details.');
            }
        }

        async function deleteExercise(id, name) {
            if (!confirm(`Are you sure you want to delete "${name}"? This will also delete all solution steps. This action cannot be undone.`)) {
                return;
            }

            try {
                const formData = new FormData();
                formData.append('id', id);

                const response = await fetch('/quizyall/backend/textbooks/delete_exercise.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alert('Exercise deleted successfully');
                    loadTextbook();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete exercise'));
                }
            } catch (error) {
                console.error('Error deleting exercise:', error);
                alert('Error deleting exercise. Please try again.');
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadTextbook();
        });
    </script>

<?php include "../../layouts/script.php"; ?>

