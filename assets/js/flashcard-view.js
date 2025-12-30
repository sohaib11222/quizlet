// Flashcard View Page JavaScript

// Redirect if URL contains .html
if (window.location.href.includes('flashcard-view.html')) {
    const newUrl = window.location.href.replace('flashcard-view.html', 'flashcard-view.php');
    window.location.replace(newUrl);
}

let i = 0, cards = [], setId = null, hideDefs = false;

// Initialize cards from window.flashcardsData if available (from PHP)
if (typeof window !== 'undefined' && window.flashcardsData && Array.isArray(window.flashcardsData) && window.flashcardsData.length > 0) {
    cards = window.flashcardsData.map(card => ({
        term: card.term || '',
        definition: card.definition || '',
        id: card.id
    }));
    setId = window.currentSetId;
    console.log('Loaded', cards.length, 'flashcards from PHP');
}

// Expose functions to window immediately
window.flip = function () {
    console.log('window.flip() called');
    const flashcardInner = document.getElementById('flashcardInner');
    if (flashcardInner) {
        const isFlipped = flashcardInner.classList.contains('flipped');
        flashcardInner.classList.toggle('flipped');
        console.log('Card flipped! Now flipped:', !isFlipped);
        console.log('Element classes:', flashcardInner.className);
    } else {
        console.error('flashcardInner element not found!');
        // Try alternative selector
        const alt = document.querySelector('.flashcard-inner');
        if (alt) {
            console.log('Found flashcard-inner with querySelector');
            alt.classList.toggle('flipped');
        }
    }
};

window.startLearn = function () {
    try {
        console.log('startLearn function called');
        const currentSetId = getIdFromUrl() || localStorage.getItem('currentFlashcardSetId');
        if (currentSetId) {
            localStorage.setItem('currentFlashcardSetId', currentSetId);
            window.location.href = `learn.php?set_id=${currentSetId}`;
        } else {
            window.location.href = 'learn.php';
        }
    } catch (error) {
        console.error('Error in startLearn:', error);
        window.location.href = 'learn.php';
    }
};

window.startTest = function () {
    try {
        console.log('startTest function called');
        const currentSetId = getIdFromUrl() || localStorage.getItem('currentFlashcardSetId') || window.currentSetId;
        if (currentSetId) {
            localStorage.setItem('currentFlashcardSetId', currentSetId);
            window.location.href = `test.php?set_id=${currentSetId}`;
        } else {
            window.location.href = 'test.php';
        }
    } catch (error) {
        console.error('Error in startTest:', error);
        window.location.href = 'test.php';
    }
};

window.startBlocks = function () {
    try {
        console.log('startBlocks function called');
        const currentSetId = getIdFromUrl() || localStorage.getItem('currentFlashcardSetId') || window.currentSetId;
        if (currentSetId) {
            localStorage.setItem('currentFlashcardSetId', currentSetId);
            window.location.href = `blocks.php?set_id=${currentSetId}`;
    } else {
            window.location.href = 'blocks.php';
        }
    } catch (error) {
        console.error('Error in startBlocks:', error);
        window.location.href = 'blocks.php';
    }
};

// Get set_id from URL parameters
function getIdFromUrl() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('set_id');
}

// Load flashcard set from database
async function load() {
    // Get set_id from URL first, then fall back to localStorage
    setId = getIdFromUrl() || localStorage.getItem('currentFlashcardSetId');

    if (!setId) {
        console.error('No flashcard set ID found');
        showError('No flashcard set selected');
        return;
    }

    try {
        console.log('Loading flashcard set from database, set_id:', setId);
        const response = await fetch(`../../../backend/flashcards/get_sets.php?set_id=${setId}`);

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const data = await response.json();

        if (!data.success || !data.set) {
            throw new Error(data.message || 'Flashcard set not found');
        }

        const set = data.set;

        // Convert flashcards to the format expected by the view
        cards = (set.flashcards || []).map(card => ({
            term: card.term || '',
            definition: card.definition || '',
            id: card.id
        }));

        // Update page title and headers
        const setTitle = set.title || 'Untitled';
        const titleEl = document.getElementById('flashcardSetTitle');
        const setTitleDisplay = document.getElementById('setTitleDisplay');
        const headingEl = document.getElementById('termsHeading');

        if (titleEl) titleEl.textContent = setTitle;
        if (setTitleDisplay) setTitleDisplay.textContent = setTitle;
        if (headingEl) headingEl.textContent = `Terms In this set (${cards.length})`;

        // Update creator info if available
        // You can add user info here if needed

        // Render the flashcards
        render();

        // Show the first card
        if (cards.length > 0) {
            i = 0;
            show();
        } else {
            showError('No flashcards found in this set');
        }

    } catch (error) {
        console.error('Error loading flashcard set:', error);
        showError('Failed to load flashcard set. Please try again.');
    }
}

function showError(message) {
    const list = document.getElementById('termsList');
    if (list) {
        list.innerHTML = `<div class="alert alert-danger" style="background: #2E3856; border-color: #dc3545; color: #fff;">${message}</div>`;
    }

    // Show error in flashcard display area too
    const content = document.getElementById('flashcardContent');
    const answer = document.getElementById('flashcardAnswer');
    if (content) content.textContent = message;
    if (answer) answer.textContent = '';
}

function render() {
    const list = document.getElementById('termsList');
    if (!list) return;

    if (cards.length === 0) {
        list.innerHTML = '<p style="color: #9ca3af; text-align: center; padding: 2rem;">No flashcards in this set.</p>';
        return;
    }

    list.innerHTML = cards.map((c, index) => {
        const term = escapeHtml(c.term || 'No term');
        const definition = escapeHtml(c.definition || 'No definition');
        return `
        <div class="term-card card mb-3" style="background: #2E3856; border: none; border-radius: 8px;">
            <div class="card-body position-relative" style="padding: 1.25rem 1.5rem;">
                <div class="d-flex align-items-center" style="padding-right: 110px; min-height: 50px;">
                    <div class="term-answer text-white" style="flex: 1; font-size: 1rem; text-align: left;">${definition}</div>
                    <div style="width: 1px; height: 40px; background: #586380; flex-shrink: 0; margin: 0 1rem;"></div>
                    <div class="term-question text-white" style="flex: 1; font-size: 1rem; text-align: left;">${term}</div>
                </div>
                <div class="d-flex gap-2 position-absolute" style="top: 1.25rem; right: 1.5rem;">
                    <button class="btn btn-link text-white p-0" style="font-size: 1.1rem; line-height: 1; opacity: 0.9;"><i class="bi bi-star"></i></button>
                    <button class="btn btn-link text-white p-0" style="font-size: 1.1rem; line-height: 1; opacity: 0.9;"><i class="bi bi-volume-up"></i></button>
                    <button class="btn btn-link text-white p-0" style="font-size: 1.1rem; line-height: 1; opacity: 0.9;"><i class="bi bi-pencil"></i></button>
                </div>
            </div>
        </div>
    `;
    }).join('');
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function show() {
    if (i < 0 || i >= cards.length) return;
    const c = cards[i];
    // Front side shows definition, back side shows term
    const contentEl = document.getElementById('flashcardContent');
    const answerEl = document.getElementById('flashcardAnswer');
    const flashcardInner = document.getElementById('flashcardInner');

    if (contentEl) contentEl.textContent = c.definition || 'No definition';
    if (answerEl) answerEl.textContent = c.term || 'No term';
    if (flashcardInner) flashcardInner.classList.remove('flipped');

    document.getElementById('cardCounter').textContent = `${i + 1} / ${cards.length}`;
    document.getElementById('prevCardBtn').disabled = i === 0;
    document.getElementById('nextCardBtn').disabled = i === cards.length - 1;
}

// flip is now defined as window.flip above

document.addEventListener('DOMContentLoaded', () => {
    load();
    show();
    // Ensure terms list is rendered even if no setId
    if (document.getElementById('termsList') && !document.getElementById('termsList').innerHTML) {
        render();
    }

    // Add event listener to Learn button as backup
    const learnBtn = document.getElementById('learnBtn');
    if (learnBtn) {
        learnBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Learn button clicked via event listener');
            window.startLearn();
        });
    }
    // Flashcard click handler
    const flashcardWrapper = document.getElementById('flashcardWrapper');
    if (flashcardWrapper) {
        console.log('Flashcard wrapper found, adding click listener');
        flashcardWrapper.addEventListener('click', e => {
            // Only flip if not clicking on buttons or links
            if (!e.target.closest('button') && !e.target.closest('.btn-link') && !e.target.closest('a')) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Click detected on flashcard, calling flip()');
                window.flip();
            } else {
                console.log('Click on button/link, not flipping');
            }
        });
    } else {
        console.error('Flashcard wrapper not found!');
    }
    document.getElementById('prevCardBtn')?.addEventListener('click', () => { if (i > 0) { i--; show(); } });
    document.getElementById('nextCardBtn')?.addEventListener('click', () => { if (i < cards.length - 1) { i++; show(); } });
    const edit = e => {
        e.stopPropagation();
        if (setId) {
            localStorage.setItem('currentFlashcardSetId', setId);
            window.location.href = `flashcards.php?set_id=${setId}`;
        }
    };
    document.getElementById('editBtn')?.addEventListener('click', edit);
    document.getElementById('editBtnBack')?.addEventListener('click', edit);
    document.getElementById('hideDefinitionsBtn')?.addEventListener('click', () => {
        hideDefs = !hideDefs;
        document.querySelectorAll('.term-question').forEach(el => el.style.display = hideDefs ? 'none' : 'block');
        document.getElementById('hideDefinitionsBtn').textContent = hideDefs ? 'Show definitions' : 'Hide definitions';
    });
    // startLearn is now defined as window.startLearn above
});

// Check if account type is Teacher and show teacher buttons
document.addEventListener('DOMContentLoaded', function () {
    const accountType = localStorage.getItem('accountType');
    const teacherActions = document.getElementById('teacherFlashcardActions');

    if (accountType === 'Teacher' && teacherActions) {
        teacherActions.style.display = 'block';
    }

    // Show/hide Teacher tools in sidebar
    const teacherToolsDivider = document.getElementById('teacherToolsDivider');
    const teacherToolsTitle = document.getElementById('teacherToolsTitle');
    const assignActivityNavItem = document.getElementById('assignActivityNavItem');
    const startHereDivider = document.getElementById('startHereDivider');
    const startHereTitle = document.getElementById('startHereTitle');
    const flashcardsNavItem = document.getElementById('flashcardsNavItem');

    if (accountType === 'Teacher') {
        if (teacherToolsDivider) teacherToolsDivider.style.display = 'block';
        if (teacherToolsTitle) teacherToolsTitle.style.display = 'block';
        if (assignActivityNavItem) assignActivityNavItem.style.display = 'flex';
        // Hide "Start here" section for teachers
        if (startHereDivider) startHereDivider.style.display = 'none';
        if (startHereTitle) startHereTitle.style.display = 'none';
        if (flashcardsNavItem) flashcardsNavItem.style.display = 'none';
    } else {
        if (teacherToolsDivider) teacherToolsDivider.style.display = 'none';
        if (teacherToolsTitle) teacherToolsTitle.style.display = 'none';
        if (assignActivityNavItem) assignActivityNavItem.style.display = 'none';
        // Show "Start here" section for students
        if (startHereDivider) startHereDivider.style.display = 'block';
        if (startHereTitle) startHereTitle.style.display = 'block';
        if (flashcardsNavItem) flashcardsNavItem.style.display = 'flex';
    }
});

// Student Pass Modal Functions
function showStudentPassModal() {
    const modal = document.getElementById('studentPassModal');
    if (modal) {
        modal.style.display = 'flex';
        // Generate random code
        generateStudentPassCode();
    }
}

function closeStudentPassModal() {
    const modal = document.getElementById('studentPassModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

function generateStudentPassCode() {
    const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    const code = letters.charAt(Math.floor(Math.random() * letters.length)) +
        letters.charAt(Math.floor(Math.random() * letters.length)) +
        ' - ' +
        Math.floor(Math.random() * 10) +
        letters.charAt(Math.floor(Math.random() * letters.length)).toLowerCase() +
        letters.charAt(Math.floor(Math.random() * letters.length)).toLowerCase();
    document.getElementById('studentPassCode').querySelector('span').textContent = code;
}

function activateStudentPass() {
    // Add activation logic here
    alert('Student pass activated! Share the code with your students.');
    closeStudentPassModal();
}

function goToAssignActivity() {
    const contentName = document.getElementById('flashcardSetTitle').textContent;
    window.location.href = `assign-activity.php?content=${encodeURIComponent(contentName)}`;
}
