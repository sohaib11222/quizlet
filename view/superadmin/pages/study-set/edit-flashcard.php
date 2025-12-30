<?php 
require_once '../../../../backend/sessions/session.php';
requireAdmin(); // Only admins can access
require_once '../../../../backend/database/conn.php';

// Get set_id from URL
$set_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($set_id <= 0) {
    header('Location: /quizyall/study-set-management');
    exit();
}

// Get user role
$user_role = getUserRole();
$user_id = getUserId();

// Fetch flashcard set
$set_id_escaped = mysqli_real_escape_string($conn, $set_id);
$sql = "SELECT * FROM flashcard_sets WHERE id = '$set_id_escaped'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: /quizyall/study-set-management');
    exit();
}

$set = mysqli_fetch_assoc($result);

// Fetch flashcards
$flashcards = [];
// Check if card_order column exists
$check_order = "SHOW COLUMNS FROM flashcards LIKE 'card_order'";
$result_check = mysqli_query($conn, $check_order);
$has_card_order = ($result_check && mysqli_num_rows($result_check) > 0);

$order_by = $has_card_order ? "ORDER BY card_order ASC, id ASC" : "ORDER BY id ASC";
$sql_cards = "SELECT * FROM flashcards WHERE set_id = '$set_id_escaped' $order_by";
$result_cards = mysqli_query($conn, $sql_cards);
if ($result_cards) {
    while ($card = mysqli_fetch_assoc($result_cards)) {
        $flashcards[] = $card;
    }
}

// Fetch categories for dropdown (only for admin)
$categories = [];
$check_table = "SHOW TABLES LIKE 'categories'";
$table_result = mysqli_query($conn, $check_table);
if ($table_result && mysqli_num_rows($table_result) > 0) {
    $sql_categories = "SELECT * FROM categories ORDER BY name ASC";
    $result_categories = mysqli_query($conn, $sql_categories);
    if ($result_categories) {
        while ($row = mysqli_fetch_assoc($result_categories)) {
            $categories[] = [
                'id' => $row['id'],
                'name' => htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8')
            ];
        }
    }
}

include "../../layouts/head.php"; 
?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <!-- Main Content -->
        <main class="dashboard-main p-4">
            <div class="container-fluid px-0">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap">
                    <div class="flex-grow-1">
                        <a href="/quizyall/study-set-management" class="back-link" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                            <i class="bi bi-arrow-left"></i>
                            Back to Study Set Management
                        </a>
                        <h1 class="text-white fw-bold mb-3">Edit Flashcard Set</h1>
                        <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2"
                            id="openAccessModal">
                            <i class="bi bi-globe"></i>
                            <span data-i18n="public">Public</span>
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm btn-update-set" data-i18n="update">Update</button>
                        <button class="btn btn-primary btn-sm btn-update-practice" id="updateAndPracticeBtnHeader" data-i18n="updateAndPractice">Update and practice</button>
                    </div>
                </div>

                <!-- Set Details -->
                <div class="mb-4">
                    <input type="hidden" id="setId" value="<?php echo $set_id; ?>">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold" data-i18n="title">Title</label>
                        <input type="text" id="setTitle" class="form-control bg-dark border-secondary text-white"
                            placeholder="Enter title" value="<?php echo htmlspecialchars($set['title'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold"
                            data-i18n="description">Description</label>
                        <textarea id="setDescription" class="form-control bg-dark border-secondary text-white" rows="3"
                            placeholder="Add a description..."><?php echo htmlspecialchars($set['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold">Category</label>
                        <select id="setCategory" class="form-control bg-dark border-secondary text-white">
                            <option value="">Select a category (optional)</option>
                            <?php 
                            $current_category_id = $set['category_id'] ?? null;
                            foreach ($categories as $category): 
                            ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo ($current_category_id == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo $category['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-secondary">Only superadmin can assign categories to flashcard sets</small>
                    </div>
                </div>

                <!-- Tools Section -->
                <div
                    class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary flex-wrap">
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span data-i18n="import">Import</span>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span data-i18n="addDiagram">Add diagram</span>
                            <i class="bi bi-lock-fill text-warning"></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <label class="text-white small mb-0" data-i18n="suggestions">Suggestions</label>
                            <div class="toggle-switch active">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-grid-3x3"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>

                <!-- Advertisement Section -->
                <section class="advertisement-section" style="margin-bottom: 2rem;">
                    <div class="advertisement-container">
                        <div class="advertisement-banner advertisement-horizontal">
                            <div class="ad-content">
                                <span class="ad-label">Advertisement</span>
                                <div class="ad-placeholder">
                                    <i class="bi bi-image"></i>
                                    <p>728 x 90</p>
                                    <span class="ad-size">Banner Ad</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Flashcards List -->
                <div class="flashcards-list" id="flashcardsList">
                    <!-- Flashcard items will be added here dynamically -->
                </div>

                <!-- Add Card Button -->
                <div class="add-card-section">
                    <button class="btn-add-card" id="addCardBtn">
                        <i class="bi bi-plus-lg"></i>
                        <span data-i18n="addCard">Add a card</span>
                    </button>
                </div>

                <!-- Advertisement Section -->
                <section class="advertisement-section" style="margin-top: 2rem; margin-bottom: 2rem;">
                    <div class="advertisement-container">
                        <div class="advertisement-banner advertisement-horizontal">
                            <div class="ad-content">
                                <span class="ad-label">Advertisement</span>
                                <div class="ad-placeholder">
                                    <i class="bi bi-image"></i>
                                    <p>728 x 90</p>
                                    <span class="ad-size">Banner Ad</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Bottom Actions -->
                <div class="flashcards-bottom-actions">
                    <button class="btn-update-set" data-i18n="update">Update</button>
                    <button class="btn-update-practice" id="updateAndPracticeBtn" onclick="window.location.href='/quizyall/admin/learn.php?set_id=<?php echo $set_id; ?>'"
                        data-i18n="updateAndPractice">Update and practice</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Manage Access Modal -->
    <div class="modal-overlay" id="manageAccessModal">
        <div class="modal-container access-modal">
            <h2 class="modal-title" data-i18n="manageAccess">Manage access</h2>
            <div class="access-form">
                <!-- Visible to Section -->
                <div class="access-section">
                    <label class="access-label" data-i18n="visibleTo">Visible to</label>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle access-dropdown-btn" type="button"
                            id="visibleToDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span data-i18n="everyone" data-value="<?php echo htmlspecialchars($set['visibility'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php 
                                $visibility_labels = [
                                    'everyone' => 'Everyone',
                                    'classes' => 'Certain Classes',
                                    'password' => 'Users with a password',
                                    'justme' => 'Just me'
                                ];
                                echo $visibility_labels[$set['visibility']] ?? 'Everyone';
                                ?>
                            </span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="visibleToDropdown">
                            <li><a class="dropdown-item access-option" href="#" data-value="everyone"
                                    data-i18n="everyone">Everyone</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="classes"
                                    data-i18n="certainClasses">Certain Classes</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="password"
                                    data-i18n="usersWithPassword">Users with a password</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="justme"
                                    data-i18n="justMe">Just me</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Editable by Section -->
                <div class="access-section">
                    <label class="access-label" data-i18n="editableBy">Editable by</label>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle access-dropdown-btn" type="button"
                            id="editableByDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span data-i18n="justMe" data-value="<?php echo htmlspecialchars($set['editable_by'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php 
                                $editable_labels = [
                                    'justme' => 'Just me',
                                    'everyone' => 'Everyone',
                                    'classes' => 'Certain Classes'
                                ];
                                echo $editable_labels[$set['editable_by']] ?? 'Just me';
                                ?>
                            </span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="editableByDropdown">
                            <li><a class="dropdown-item access-option" href="#" data-value="justme"
                                    data-i18n="justMe">Just me</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="everyone"
                                    data-i18n="everyone">Everyone</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="classes"
                                    data-i18n="certainClasses">Certain Classes</a></li>
                        </ul>
                    </div>
                    <p class="access-help-text" data-i18n="onlyYouCanEdit">Only you can edit this set</p>
                </div>
            </div>
            <div class="modal-actions">
                <button class="btn-modal-save" id="saveAccessBtn" data-i18n="save">Save</button>
            </div>
        </div>
    </div>

    <!-- Hidden file input for image upload -->
    <input type="file" id="imageUploadInput" accept="image/*" style="display: none;">

    <!-- New Folder Modal -->
    <div class="new-folder-modal" id="newFolderModal" style="display: none;">
        <div class="new-folder-modal-overlay" onclick="hideNewFolderModal()"></div>
        <div class="new-folder-modal-content">
            <div class="new-folder-icon">
                <i class="bi bi-folder"></i>
            </div>
            <input type="text" class="new-folder-input" id="newFolderInput" placeholder="Name your folder" autocomplete="off">
            <div class="new-folder-buttons">
                <button class="new-folder-btn new-folder-btn-cancel" onclick="hideNewFolderModal()">Cancel</button>
                <button class="new-folder-btn new-folder-btn-create" id="newFolderCreateBtn" onclick="createNewFolder()" disabled>Create</button>
            </div>
        </div>
    </div>

<?php include "../../layouts/script.php"; ?>
    <!-- Flashcards JS -->
    <script src="../../../../assets/js/flashcards.js"></script>
    <script>
    // Load existing flashcards into the form
    const existingFlashcards = <?php echo json_encode($flashcards, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    
    // Override the createFlashcardHTML function from flashcards.js to include existing data
    let cardCounter = 1;
    
    document.addEventListener('DOMContentLoaded', function() {
        const flashcardsList = document.getElementById('flashcardsList');
        const addCardBtn = document.getElementById('addCardBtn');
        
        // Use the same structure as flashcards.js
        function createFlashcardHTML(number, term = '', definition = '', imagePath = null) {
            return `
                <div class="position-relative mb-3 p-3 rounded border border-secondary bg-dark flashcard-item" data-card-number="${number}">
                    <div class="position-absolute start-0 top-0 translate-middle bg-primary rounded-circle d-flex align-items-center justify-content-center text-white fw-semibold" style="width: 30px; height: 30px; left: -15px; top: 1.5rem;">${number}</div>
                    <div class="d-flex gap-2 mb-2 ms-4">
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-type"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-mic"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-volume-up"></i>
                        </button>
                        <button class="btn btn-outline-warning btn-sm" style="width: 32px; height: 32px; padding: 0; border-color: #fbbf24;">
                            <i class="bi bi-lock-fill text-warning"></i>
                        </button>
                    </div>
                    <div class="row g-3 ms-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <small class="text-secondary text-uppercase fw-semibold" data-i18n="term">TERM</small>
                                <a href="#" class="text-decoration-none small" style="color: #7c3aed;" data-i18n="chooseLanguage">CHOOSE LANGUAGE</a>
                            </div>
                            <textarea class="form-control bg-dark border-secondary text-white flashcard-input" rows="5" placeholder="Enter term" data-i18n-placeholder="enterTerm">${term}</textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <small class="text-secondary text-uppercase fw-semibold" data-i18n="definition">DEFINITION</small>
                                <a href="#" class="text-decoration-none small" style="color: #7c3aed;" data-i18n="chooseLanguage">CHOOSE LANGUAGE</a>
                            </div>
                            <div class="d-flex gap-2">
                                <textarea class="form-control bg-dark border-secondary text-white flashcard-input flex-grow-1" rows="5" placeholder="Enter definition" data-i18n-placeholder="enterDefinition">${definition}</textarea>
                                <button type="button" class="btn btn-outline-secondary d-flex flex-column align-items-center justify-content-center image-upload-btn" style="min-width: 100px; height: auto;" data-image-path="${imagePath || ''}" onclick="uploadImage(this)">
                                    <i class="bi bi-image fs-5 mb-1"></i>
                                    <small data-i18n="image">Image</small>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="position-absolute top-0 end-0 d-flex gap-1 p-2">
                        <button class="btn btn-link text-secondary p-1" onclick="moveCard(this)" style="text-decoration: none;">
                            <i class="bi bi-arrows-move"></i>
                        </button>
                        <button class="btn btn-link text-secondary p-1" onclick="deleteCard(this)" style="text-decoration: none;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }
        
        // Function to add a card to the list
        function addCard(term = '', definition = '', imagePath = null) {
            const cardHTML = createFlashcardHTML(cardCounter, term, definition, imagePath);
            flashcardsList.insertAdjacentHTML('beforeend', cardHTML);
            cardCounter++;
            updateCardNumbers();
        }
        
        // Function to update card numbers
        function updateCardNumbers() {
            const cards = flashcardsList.querySelectorAll('.flashcard-item');
            cards.forEach((card, index) => {
                card.setAttribute('data-card-number', index + 1);
                const numberEl = card.querySelector('.position-absolute.start-0');
                if (numberEl) numberEl.textContent = index + 1;
            });
        }
        
        // Function to delete a card
        window.deleteCard = function(btn) {
            if (confirm('Are you sure you want to delete this card?')) {
                btn.closest('.flashcard-item').remove();
                updateCardNumbers();
            }
        };
        
        // Function to move card (placeholder)
        window.moveCard = function(btn) {
            // Card movement functionality can be added here
        };
        
        // Function to upload image (placeholder)
        window.uploadImage = function(btn) {
            const input = document.getElementById('imageUploadInput');
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Here you would upload the image and get the path
                    // For now, just store a placeholder
                    btn.setAttribute('data-image-path', 'uploads/' + file.name);
                    const icon = btn.querySelector('i');
                    if (icon) icon.className = 'bi bi-check fs-5 mb-1';
                }
            };
            input.click();
        };
        
        // Load existing flashcards
        existingFlashcards.forEach(card => {
            addCard(
                card.term || '',
                card.definition || '',
                card.image_path || null
            );
        });
        
        // Add new card button
        if (addCardBtn) {
            addCardBtn.addEventListener('click', function() {
                addCard();
            });
        }
        
        // Override save function to use update endpoint
        window.saveFlashcardSet = function() {
            const setId = document.getElementById('setId').value;
            const title = document.getElementById('setTitle').value.trim();
            const description = document.getElementById('setDescription').value.trim();
            
            if (!title) {
                alert('Please enter a title for your flashcard set');
                return;
            }
            
            // Get access settings
            const visibilityDropdown = document.getElementById('visibleToDropdown');
            const editableDropdown = document.getElementById('editableByDropdown');
            const visibility = visibilityDropdown ? visibilityDropdown.querySelector('span').getAttribute('data-value') : 'everyone';
            const editable_by = editableDropdown ? editableDropdown.querySelector('span').getAttribute('data-value') : 'justme';
            
            // Collect all flashcard data
            const flashcardItems = flashcardsList.querySelectorAll('.flashcard-item');
            const flashcards = [];
            
            flashcardItems.forEach((item) => {
                // Find term textarea (first textarea in first column)
                const termField = item.querySelector('.col-md-6:first-child textarea.flashcard-input');
                // Find definition textarea (first textarea in second column)
                const definitionField = item.querySelector('.col-md-6:last-child textarea.flashcard-input');
                const imageBtn = item.querySelector('.image-upload-btn');
                
                const imagePath = imageBtn ? imageBtn.getAttribute('data-image-path') : null;
                const term = termField ? termField.value.trim() : '';
                const definition = definitionField ? definitionField.value.trim() : '';
                
                if (term || definition) {
                    flashcards.push({
                        term: term,
                        definition: definition,
                        image_path: imagePath
                    });
                }
            });
            
            if (flashcards.length === 0) {
                alert('Please add at least one flashcard');
                return;
            }
            
            // Get category ID if available (for admins)
            const categorySelect = document.getElementById('setCategory');
            const categoryId = categorySelect ? categorySelect.value : null;
            
            // Prepare form data
            const formData = new FormData();
            formData.append('set_id', setId);
            formData.append('title', title);
            formData.append('description', description);
            formData.append('visibility', visibility);
            formData.append('editable_by', editable_by);
            if (categoryId) {
                formData.append('category_id', categoryId);
            }
            formData.append('flashcards', JSON.stringify(flashcards));
            
            // Show loading state
            const updateBtns = document.querySelectorAll('.btn-update-set, .btn-update-practice, #updateAndPracticeBtn, #updateAndPracticeBtnHeader');
            updateBtns.forEach(btn => {
                btn.disabled = true;
                const originalText = btn.textContent;
                btn.setAttribute('data-original-text', originalText);
                btn.textContent = 'Updating...';
            });
            
            // Send to PHP backend
            fetch('/quizyall/backend/flashcards/update_set.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Flashcard set updated successfully!');
                    window.location.href = '/quizyall/study-set-management';
                } else {
                    alert('Failed to update flashcard set: ' + (data.message || 'Unknown error'));
                    updateBtns.forEach(btn => {
                        btn.disabled = false;
                        const originalText = btn.getAttribute('data-original-text');
                        if (originalText) {
                            btn.textContent = originalText;
                        }
                    });
                }
            })
            .catch(error => {
                alert('Failed to update flashcard set: ' + error.message);
                updateBtns.forEach(btn => {
                    btn.disabled = false;
                    const originalText = btn.getAttribute('data-original-text');
                    if (originalText) {
                        btn.textContent = originalText;
                    }
                });
            });
        };
        
        // Add event listeners to Update buttons
        const updateBtns = document.querySelectorAll('.btn-update-set');
        updateBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                window.saveFlashcardSet();
            });
        });
        
        // Handle "Update and practice" buttons
        const updateAndPracticeBtns = document.querySelectorAll('.btn-update-practice, #updateAndPracticeBtn, #updateAndPracticeBtnHeader');
        updateAndPracticeBtns.forEach(btn => {
            btn.onclick = null;
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                // Save first, then redirect
                const setId = document.getElementById('setId').value;
                window.saveFlashcardSet();
                // Redirect will happen after successful update
            });
        });
    });
    </script>

