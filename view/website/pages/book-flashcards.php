<?php 
// Get book/subject name from URL parameter
$book_name = isset($_GET['book']) ? urldecode($_GET['book']) : 'Philosophy';
$category_name = isset($_GET['category']) ? urldecode($_GET['category']) : '';

// Determine parent category based on book name
$parent_category = 'Arts and Humanities'; // Default
$category_map = [
    'Philosophy' => 'Arts and Humanities',
    'History' => 'Arts and Humanities',
    'English' => 'Arts and Humanities',
    'Film and TV' => 'Arts and Humanities',
    'Music' => 'Arts and Humanities',
    'Dance' => 'Arts and Humanities',
    'Theater' => 'Arts and Humanities',
    'French' => 'Languages',
    'Spanish' => 'Languages',
    'German' => 'Languages',
    'Latin' => 'Languages',
    'English Language' => 'Languages',
    'Arithmetic' => 'Math',
    'Geometry' => 'Math',
    'Algebra' => 'Math',
    'Statistics' => 'Math',
    'Calculus' => 'Math',
    'Math Foundations' => 'Math',
    'Probability' => 'Math',
    'Biology' => 'Science',
    'Chemistry' => 'Science',
    'Physics' => 'Science',
    'Medicine' => 'Science',
    'Computer Science' => 'Science',
    'Engineering' => 'Science',
    'Earth Science' => 'Science',
    'Psychology' => 'Social Science',
    'Business' => 'Social Science',
    'Sociology' => 'Social Science',
    'Economics' => 'Social Science',
    'Law' => 'Social Science',
    'Human Geography' => 'Social Science',
    'Political Science' => 'Social Science',
];

if (isset($category_map[$book_name])) {
    $parent_category = $category_map[$book_name];
}

// Escape for HTML output
$book_name_escaped = htmlspecialchars($book_name, ENT_QUOTES, 'UTF-8');
$parent_category_escaped = htmlspecialchars($parent_category, ENT_QUOTES, 'UTF-8');
$category_name_escaped = htmlspecialchars($category_name, ENT_QUOTES, 'UTF-8');
?>

<?php include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php";?>

<div class="book-flashcards-page">
    <div class="book-flashcards-content">
        <!-- Breadcrumb -->
        <div class="book-flashcards-breadcrumb"><?php echo $parent_category_escaped; ?></div>

        <!-- Header Top -->
        <div class="book-flashcards-header-top">
            <div class="book-flashcards-header-top-left"><?php echo $parent_category_escaped; ?></div>
            <button class="book-flashcards-header-top-right">Flashcard sets</button>
        </div>

        <!-- Title Section -->
        <div class="book-flashcards-title-section">
            <svg class="book-flashcards-icon" viewBox="0 0 32 32" fill="none">
                <path d="M16 4L20 12L28 14L20 16L16 24L12 16L4 14L12 12L16 4Z" fill="#ec4899" />
                <path d="M16 14L18 18L22 19L18 20L16 24L14 20L10 19L14 18L16 14Z" fill="#ef4444" />
            </svg>
            <h1 class="book-flashcards-title"><?php echo $book_name_escaped; ?> Flashcards</h1>
        </div>

        <!-- Navigation Links -->
        <?php if ($book_name === 'Philosophy'): ?>
        <div class="book-flashcards-nav-links">
            <a href="book-flashcards.php?book=<?php echo urlencode($book_name); ?>&category=Ethics" class="book-flashcards-nav-link">Ethics</a>
            <a href="book-flashcards.php?book=<?php echo urlencode($book_name); ?>&category=Theology"
                class="book-flashcards-nav-link">Theology</a>
            <a href="book-flashcards.php?book=<?php echo urlencode($book_name); ?>&category=Logic" class="book-flashcards-nav-link">Logic</a>
        </div>
        <?php endif; ?>

        <!-- Tabs -->
        <div class="book-flashcards-tabs">
            <button class="book-flashcards-tab" data-tab="all" onclick="switchTab('all')">All results</button>
            <button class="book-flashcards-tab active" data-tab="sets" onclick="switchTab('sets')">Flashcard sets</button>
            <button class="book-flashcards-tab" data-tab="qa" onclick="switchTab('qa')">Expert Q&A</button>
        </div>

        <!-- Filters and Results Count -->
        <div class="book-flashcards-filters">
            <div class="book-flashcards-filter-group">
                <div class="book-flashcards-filter-dropdown">
                    <button class="book-flashcards-filter-btn">
                        School: All
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
                <div class="book-flashcards-filter-dropdown">
                    <button class="book-flashcards-filter-btn">
                        Grade: All
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
            </div>
            <div class="book-flashcards-results-count">1 - 45 of 10K+ results</div>
        </div>

        <!-- Flashcard Sets Grid -->
        <div class="book-flashcards-grid" id="flashcardSetsGrid">
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge">Teacher</span>
                    <span class="book-flashcard-badge terms">37 terms</span>
                </div>
                <h3 class="book-flashcard-title">Foundations Right Relationship with God Exam Study (Dr. Diller)
                </h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">DK</div>
                        <span class="book-flashcard-username">Dr_Kevin_Diller</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge terms">63 terms</span>
                </div>
                <h3 class="book-flashcard-title">Comm 104 Exam 3 Flashcards</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">MW</div>
                        <span class="book-flashcard-username">mw00034</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge terms">24 terms</span>
                </div>
                <h3 class="book-flashcard-title">PS Chap 17 Study Questions</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">KT</div>
                        <span class="book-flashcard-username">kira_trexler</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge terms">22 terms</span>
                </div>
                <h3 class="book-flashcard-title">Week4 Module 4 Chapter 17</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">JB</div>
                        <span class="book-flashcard-username">jose_b_jimenezl</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge">Teacher</span>
                    <span class="book-flashcard-badge terms">47 terms</span>
                </div>
                <h3 class="book-flashcard-title">Trimester 3 Review Quizyall</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">MY</div>
                        <span class="book-flashcard-username">MrsYorkKMHS</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge">Teacher</span>
                    <span class="book-flashcard-badge terms">43 terms</span>
                </div>
                <h3 class="book-flashcard-title">Paschal Mystery Final Study Set 1 (of 3)</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">PS</div>
                        <span class="book-flashcard-username">pstuligross8</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge">Teacher</span>
                    <span class="book-flashcard-badge terms">32 terms</span>
                </div>
                <h3 class="book-flashcard-title">8th Bible Intro. Unit Practice</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">TJ</div>
                        <span class="book-flashcard-username">tjernigan22</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge terms">85 terms</span>
                </div>
                <h3 class="book-flashcard-title">D265 Critical Thinking: Reasoning and Evidence</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">JN</div>
                        <span class="book-flashcard-username">jnimitz</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
            <div class="book-flashcard-card">
                <div class="book-flashcard-badges">
                    <span class="book-flashcard-badge">Teacher</span>
                    <span class="book-flashcard-badge terms">62 terms</span>
                </div>
                <h3 class="book-flashcard-title">Paschal Mystery, Final Study Guide, 2 of 3</h3>
                <div class="book-flashcard-meta">
                    <div class="book-flashcard-user">
                        <div class="book-flashcard-avatar">PS</div>
                        <span class="book-flashcard-username">pstuligross8</span>
                    </div>
                    <button class="book-flashcard-preview-btn">Preview</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->

<?php include "../layouts/script.php";?>

<script>
// Tab switching functionality
function switchTab(tabType) {
    // Remove active class from all tabs
    document.querySelectorAll('.book-flashcards-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    
    // Add active class to clicked tab
    const clickedTab = document.querySelector(`.book-flashcards-tab[data-tab="${tabType}"]`);
    if (clickedTab) {
        clickedTab.classList.add('active');
    }
    
    // Get the flashcard grid
    const flashcardGrid = document.getElementById('flashcardSetsGrid');
    
    if (!flashcardGrid) return;
    
    // Show/hide content based on tab
    if (tabType === 'all') {
        // Show all results (flashcard sets + expert Q&A)
        flashcardGrid.style.display = 'grid';
        // You can add expert Q&A section here if needed
    } else if (tabType === 'sets') {
        // Show only flashcard sets
        flashcardGrid.style.display = 'grid';
    } else if (tabType === 'qa') {
        // Hide flashcard sets, show expert Q&A (if you have that section)
        flashcardGrid.style.display = 'none';
        // You can add expert Q&A section display here
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set default tab based on URL parameter or default to 'sets'
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab') || 'sets';
    switchTab(tab);
});
</script>