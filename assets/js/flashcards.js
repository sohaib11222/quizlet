// Flashcards Page JavaScript

document.addEventListener('DOMContentLoaded', function () {
    let cardCounter = 1;
    const flashcardsList = document.getElementById('flashcardsList');
    const addCardBtn = document.getElementById('addCardBtn');

    // Create flashcard HTML
    function createFlashcardHTML(number) {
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
                        <textarea class="form-control bg-dark border-secondary text-white" rows="5" placeholder="Enter term" data-i18n-placeholder="enterTerm"></textarea>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <small class="text-secondary text-uppercase fw-semibold" data-i18n="definition">DEFINITION</small>
                            <a href="#" class="text-decoration-none small" style="color: #7c3aed;" data-i18n="chooseLanguage">CHOOSE LANGUAGE</a>
                        </div>
                        <div class="d-flex gap-2">
                            <textarea class="form-control bg-dark border-secondary text-white flex-grow-1" rows="5" placeholder="Enter definition" data-i18n-placeholder="enterDefinition"></textarea>
                            <button type="button" class="btn btn-outline-secondary d-flex flex-column align-items-center justify-content-center image-upload-btn" style="min-width: 100px; height: auto;" onclick="uploadImage(this)">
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

    // Add new card
    function addCard() {
        const cardHTML = createFlashcardHTML(cardCounter);
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = cardHTML;
        const cardElement = tempDiv.firstElementChild;

        flashcardsList.appendChild(cardElement);
        cardCounter++;

        // Apply translations to new card
        if (typeof applyLanguage !== 'undefined') {
            const savedLanguage = localStorage.getItem('language') || 'en-uk';
            applyLanguage(savedLanguage);
        }
    }

    // Delete card
    window.deleteCard = function (btn) {
        const cardItem = btn.closest('[data-card-number]');
        if (cardItem) {
            cardItem.remove();
            // Renumber cards
            renumberCards();
        }
    };

    // Move card (placeholder)
    window.moveCard = function (btn) {
        // Drag and drop functionality can be added here
        console.log('Move card');
    };

    // Renumber cards
    function renumberCards() {
        const cards = flashcardsList.querySelectorAll('[data-card-number]');
        cards.forEach((card, index) => {
            const number = index + 1;
            card.setAttribute('data-card-number', number);
            const numberElement = card.querySelector('.bg-primary');
            if (numberElement) {
                numberElement.textContent = number;
            }
        });
        cardCounter = cards.length + 1;
    }

    // Add initial cards
    for (let i = 0; i < 3; i++) {
        addCard();
    }

    // Add card button event
    if (addCardBtn) {
        addCardBtn.addEventListener('click', addCard);
    }

    // Suggestions toggle
    const suggestionsToggle = document.querySelector('.suggestions-toggle .toggle-switch');
    if (suggestionsToggle) {
        suggestionsToggle.addEventListener('click', function () {
            this.classList.toggle('active');
        });
    }

    // Load theme
    function loadTheme() {
        const savedTheme = localStorage.getItem('theme') || 'dark';
        if (savedTheme === 'light') {
            document.body.classList.add('light-theme');
            document.documentElement.classList.add('light-theme');
            document.querySelector('.dashboard-header')?.classList.add('light-theme');
            document.querySelector('.dashboard-sidebar')?.classList.add('light-theme');
            document.querySelector('.dashboard-main')?.classList.add('light-theme');
        }
    }

    // Load language
    function loadLanguage() {
        if (typeof applyLanguage !== 'undefined') {
            const savedLanguage = localStorage.getItem('language') || 'en-uk';
            applyLanguage(savedLanguage);
        }
    }

    // Initialize theme and language
    loadTheme();
    loadLanguage();

    // Manage Access Modal
    const openAccessModal = document.getElementById('openAccessModal');
    const manageAccessModal = document.getElementById('manageAccessModal');
    const saveAccessBtn = document.getElementById('saveAccessBtn');
    const visibleToDropdown = document.getElementById('visibleToDropdown');
    const editableByDropdown = document.getElementById('editableByDropdown');

    if (openAccessModal && manageAccessModal) {
        openAccessModal.addEventListener('click', function (e) {
            e.preventDefault();
            manageAccessModal.classList.add('show');
        });
    }

    function closeAccessModal() {
        if (manageAccessModal) {
            manageAccessModal.classList.remove('show');
        }
    }

    if (saveAccessBtn) {
        saveAccessBtn.addEventListener('click', function (e) {
            e.preventDefault();
            closeAccessModal();
        });
    }

    // Close modal when clicking outside
    if (manageAccessModal) {
        manageAccessModal.addEventListener('click', function (e) {
            if (e.target === manageAccessModal) {
                closeAccessModal();
            }
        });
    }

    // Update dropdown button text when option is selected
    const accessOptions = document.querySelectorAll('.access-option');
    accessOptions.forEach(option => {
        option.addEventListener('click', function (e) {
            e.preventDefault();
            const value = this.getAttribute('data-value');
            const text = this.textContent.trim();
            const dropdown = this.closest('.dropdown');
            const button = dropdown.querySelector('.access-dropdown-btn');
            const span = button.querySelector('span');

            if (span) {
                span.textContent = text;
                // Store value in span for later retrieval
                span.setAttribute('data-value', value);
            }

            // Update help text for editable by
            if (dropdown.id === 'editableByDropdown') {
                const helpText = dropdown.parentElement.querySelector('.access-help-text');
                if (helpText && value === 'justme') {
                    helpText.textContent = 'Only you can edit this set';
                } else if (helpText) {
                    helpText.textContent = '';
                }
            }
        });
    });

    // Image upload functionality
    window.uploadImage = function (btn) {
        const fileInput = document.getElementById('imageUploadInput');
        if (fileInput) {
            fileInput.onchange = function (e) {
                const file = e.target.files[0];
                if (file && file.type.startsWith('image/')) {
                    // Show loading state
                    const originalContent = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-hourglass-split"></i><small>Uploading...</small>';
                    btn.disabled = true;

                    // Upload to server
                    const formData = new FormData();
                    formData.append('image', file);

                    fetch('/quizyall/backend/flashcards/upload_image.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Store image path in button data attribute (do this BEFORE replacing innerHTML)
                                btn.setAttribute('data-image-path', data.image_path);

                                // Update button to show image
                                const existingImg = btn.querySelector('.uploaded-image');
                                const imageUrl = data.image_url || '/' + data.image_path;

                                if (existingImg) {
                                    existingImg.src = imageUrl;
                                    // Ensure data attribute is still set
                                    btn.setAttribute('data-image-path', data.image_path);
                                } else {
                                    // Create image element
                                    const img = document.createElement('img');
                                    img.src = imageUrl;
                                    img.className = 'uploaded-image';
                                    img.style.cssText = 'width: 100%; height: 100%; object-fit: cover; border-radius: 4px;';

                                    // Store image path BEFORE replacing innerHTML
                                    const imagePath = data.image_path;

                                    // Replace button content with image
                                    btn.innerHTML = '';
                                    btn.appendChild(img);
                                    btn.style.padding = '0';
                                    btn.style.minWidth = '100px';
                                    btn.style.height = '120px';

                                    // Ensure data attribute is set after innerHTML replacement
                                    btn.setAttribute('data-image-path', imagePath);
                                }
                            } else {
                                alert('Failed to upload image: ' + (data.message || 'Unknown error'));
                                btn.innerHTML = originalContent;
                            }
                            btn.disabled = false;
                        })
                        .catch(error => {
                            console.error('Upload error:', error);
                            alert('Failed to upload image. Please try again.');
                            btn.innerHTML = originalContent;
                            btn.disabled = false;
                        });

                    // Reset file input
                    fileInput.value = '';
                } else {
                    alert('Please select a valid image file.');
                    fileInput.value = '';
                }
            };
            fileInput.click();
        }
    };

    // Get visibility and editable_by from modal
    function getAccessSettings() {
        const visibleToDropdown = document.getElementById('visibleToDropdown');
        const editableByDropdown = document.getElementById('editableByDropdown');

        let visibility = 'everyone';
        let editable_by = 'justme';

        if (visibleToDropdown) {
            const visibleToSpan = visibleToDropdown.querySelector('span');
            if (visibleToSpan) {
                // Try to get from data-value attribute first
                visibility = visibleToSpan.getAttribute('data-value') || 'everyone';
            }
        }

        if (editableByDropdown) {
            const editableBySpan = editableByDropdown.querySelector('span');
            if (editableBySpan) {
                // Try to get from data-value attribute first
                editable_by = editableBySpan.getAttribute('data-value') || 'justme';
            }
        }

        return { visibility, editable_by };
    }

    // Save flashcard set function
    window.saveFlashcardSet = function () {
        // Find title input
        const titleInput = document.querySelector('input[data-i18n-placeholder="enterTitle"]') ||
            document.querySelector('input[placeholder*="title" i]') ||
            document.querySelector('input[placeholder*="Title" i]') ||
            document.getElementById('setTitle');

        // Find description input
        const descriptionInput = document.querySelector('textarea[data-i18n-placeholder="addDescription"]') ||
            document.querySelector('textarea[placeholder*="description" i]') ||
            document.getElementById('setDescription');

        const flashcardsList = document.getElementById('flashcardsList');

        // Check if title exists and has value
        if (!titleInput) {
            console.error('Title input not found');
            alert('Title input field not found. Please check the form.');
            return;
        }

        const titleValue = titleInput.value ? titleInput.value.trim() : '';
        if (!titleValue) {
            alert('Please enter a title for your flashcard set');
            titleInput.focus();
            return;
        }

        const title = titleValue;
        const description = descriptionInput ? (descriptionInput.value ? descriptionInput.value.trim() : '') : '';

        // Get access settings
        const { visibility, editable_by } = getAccessSettings();

        // Collect all flashcard data
        const flashcardItems = flashcardsList.querySelectorAll('[data-card-number]');
        const flashcards = [];

        flashcardItems.forEach((item) => {
            const termField = item.querySelector('textarea[data-i18n-placeholder="enterTerm"]');
            const definitionField = item.querySelector('textarea[data-i18n-placeholder="enterDefinition"]');
            const imageBtn = item.querySelector('.image-upload-btn');

            // Get image path from data attribute (stored during upload)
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

        // Prepare form data
        const formData = new FormData();
        formData.append('title', title);
        formData.append('description', description);
        formData.append('visibility', visibility);
        formData.append('editable_by', editable_by);
        formData.append('flashcards', JSON.stringify(flashcards));

        // Debug: Log what we're sending
        console.log('Saving flashcard set:', {
            title: title,
            description: description,
            visibility: visibility,
            editable_by: editable_by,
            flashcards_count: flashcards.length,
            flashcards: flashcards
        });

        // Show loading state
        const createBtns = document.querySelectorAll('.btn-create-set, .btn-create-practice, #createAndPracticeBtn, #createAndPracticeBtnHeader');
        createBtns.forEach(btn => {
            btn.disabled = true;
            const originalText = btn.textContent;
            btn.setAttribute('data-original-text', originalText);
            btn.textContent = 'Saving...';
        });

        // Send to PHP backend
        fetch('/quizyall/backend/flashcards/create_set.php', {
            method: 'POST',
            body: formData
        })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.text();
            })
            .then(text => {
                console.log('Response text:', text);
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('JSON parse error:', e, 'Response:', text);
                    throw new Error('Invalid JSON response from server');
                }

                if (data.success) {
                    console.log('Success! Set ID:', data.set_id);
                    // Redirect to dashboard
                    window.location.href = '/quizyall/dashboard';
                } else {
                    console.error('Save failed:', data);
                    alert('Failed to save flashcard set: ' + (data.message || 'Unknown error'));
                    // Restore button states
                    createBtns.forEach(btn => {
                        btn.disabled = false;
                        const originalText = btn.getAttribute('data-original-text');
                        if (originalText) {
                            btn.textContent = originalText;
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Save error:', error);
                alert('Failed to save flashcard set: ' + error.message + '\n\nCheck browser console for details.');
                // Restore button states
                createBtns.forEach(btn => {
                    btn.disabled = false;
                    const originalText = btn.getAttribute('data-original-text');
                    if (originalText) {
                        btn.textContent = originalText;
                    }
                });
            });
    };

    // Save flashcard set with optional redirect
    function saveFlashcardSetAndRedirect(redirectUrl = null) {
        // Find title input
        const titleInput = document.querySelector('input[data-i18n-placeholder="enterTitle"]') ||
            document.querySelector('input[placeholder*="title" i]') ||
            document.getElementById('setTitle');

        // Find description input
        const descriptionInput = document.querySelector('textarea[data-i18n-placeholder="addDescription"]') ||
            document.querySelector('textarea[placeholder*="description" i]') ||
            document.getElementById('setDescription');

        const flashcardsList = document.getElementById('flashcardsList');

        // Check if title exists and has value
        if (!titleInput) {
            console.error('Title input not found');
            alert('Title input field not found. Please check the form.');
            return;
        }

        const titleValue = titleInput.value ? titleInput.value.trim() : '';
        if (!titleValue) {
            alert('Please enter a title for your flashcard set');
            titleInput.focus();
            return;
        }

        const title = titleValue;
        const description = descriptionInput ? (descriptionInput.value ? descriptionInput.value.trim() : '') : '';

        // Get access settings
        const { visibility, editable_by } = getAccessSettings();

        // Collect all flashcard data
        const flashcardItems = flashcardsList.querySelectorAll('[data-card-number]');
        const flashcards = [];

        flashcardItems.forEach((item) => {
            const termField = item.querySelector('textarea[data-i18n-placeholder="enterTerm"]');
            const definitionField = item.querySelector('textarea[data-i18n-placeholder="enterDefinition"]');
            const imageBtn = item.querySelector('.image-upload-btn');

            // Get image path from data attribute (stored during upload)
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
        formData.append('title', title);
        formData.append('description', description);
        formData.append('visibility', visibility);
        formData.append('editable_by', editable_by);
        if (categoryId) {
            formData.append('category_id', categoryId);
        }
        formData.append('flashcards', JSON.stringify(flashcards));

        // Show loading state
        const createBtns = document.querySelectorAll('.btn-create-set, .btn-create-practice, #createAndPracticeBtn, #createAndPracticeBtnHeader');
        createBtns.forEach(btn => {
            btn.disabled = true;
            const originalText = btn.textContent;
            btn.setAttribute('data-original-text', originalText);
            btn.textContent = 'Saving...';
        });

        // Send to PHP backend
        const apiUrl = '/quizyall/backend/flashcards/create_set.php';
        console.log('Sending request to:', apiUrl);

        fetch(apiUrl, {
            method: 'POST',
            body: formData
        })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error('HTTP error! status: ' + response.status);
                }
                return response.text();
            })
            .then(text => {
                console.log('Response text:', text);
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error('JSON parse error:', e, 'Response:', text);
                    throw new Error('Invalid JSON response from server');
                }

                if (data.success) {
                    console.log('Success! Set ID:', data.set_id);
                    // If redirecting to learn page, pass the set_id
                    if (redirectUrl && redirectUrl.includes('learn')) {
                        window.location.href = redirectUrl + '?set_id=' + data.set_id;
                    } else {
                        // Redirect to specified URL or dashboard
                        window.location.href = redirectUrl || '/quizyall/dashboard';
                    }
                } else {
                    console.error('Save failed:', data);
                    alert('Failed to save flashcard set: ' + (data.message || 'Unknown error'));
                    // Restore button states
                    createBtns.forEach(btn => {
                        btn.disabled = false;
                        const originalText = btn.getAttribute('data-original-text');
                        if (originalText) {
                            btn.textContent = originalText;
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Save error:', error);
                alert('Failed to save flashcard set: ' + error.message + '\n\nCheck browser console for details.');
                // Restore button states
                createBtns.forEach(btn => {
                    btn.disabled = false;
                    const originalText = btn.getAttribute('data-original-text');
                    if (originalText) {
                        btn.textContent = originalText;
                    }
                });
            });
    }

    // Save flashcard set function (for regular create button)
    window.saveFlashcardSet = function () {
        saveFlashcardSetAndRedirect('/quizyall/dashboard');
    };

    // Add event listeners to Create buttons
    setTimeout(() => {
        const createBtns = document.querySelectorAll('.btn-create-set');
        createBtns.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                window.saveFlashcardSet();
            });
        });

        // Handle "Create and practice" buttons
        const createAndPracticeBtns = document.querySelectorAll('.btn-create-practice, #createAndPracticeBtn, #createAndPracticeBtnHeader');
        createAndPracticeBtns.forEach(btn => {
            // Remove any existing onclick handlers
            btn.onclick = null;
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                saveFlashcardSetAndRedirect('/quizyall/learn');
            });
        });
    }, 100);

    // Hide "Create and practice" button if account type is Teacher (check from session if available)
    // Note: This would need to be set from PHP if needed
    const createAndPracticeBtn = document.getElementById('createAndPracticeBtn');
    // This check can be removed or updated based on your requirements
});







