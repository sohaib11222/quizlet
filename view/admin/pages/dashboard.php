<?php 
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
requireStudent(); // Only students can access admin dashboard

// Fetch approved flashcard sets for Staff Picks section
$staff_picks = [];
$blast_flashcard_set = null; // For Blast game section
$blocks_flashcard_set = null; // For Blocks game section

// Check if status column exists
$check_status = "SHOW COLUMNS FROM flashcard_sets LIKE 'status'";
$status_result = mysqli_query($conn, $check_status);
$has_status = ($status_result && mysqli_num_rows($status_result) > 0);

if ($has_status) {
    // Get approved flashcard sets (created by both admins and students)
    // Join with users table to get creator username
    $sql_staff_picks = "SELECT fs.*, 
                        u.username as creator_username,
                        (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                        FROM flashcard_sets fs
                        INNER JOIN users u ON fs.user_id = u.id
                        WHERE fs.status = 'approved'
                        ORDER BY fs.created_at DESC
                        LIMIT 10";
    
    $result_staff_picks = mysqli_query($conn, $sql_staff_picks);
    
    if ($result_staff_picks) {
        while ($row = mysqli_fetch_assoc($result_staff_picks)) {
            $staff_picks[] = [
                'id' => $row['id'],
                'title' => htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'),
                'card_count' => intval($row['card_count']),
                'creator' => htmlspecialchars($row['creator_username'], ENT_QUOTES, 'UTF-8')
            ];
        }
    }
    
    // Get a flashcard set for Blast game section (prefer one with "Hello" or "language" in title, or just first approved)
    $sql_blast = "SELECT fs.*, 
                  (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                  FROM flashcard_sets fs
                  WHERE fs.status = 'approved'
                  AND (fs.title LIKE '%Hello%' OR fs.title LIKE '%language%' OR fs.title LIKE '%Language%')
                  ORDER BY fs.created_at DESC
                  LIMIT 1";
    
    $result_blast = mysqli_query($conn, $sql_blast);
    if ($result_blast && mysqli_num_rows($result_blast) > 0) {
        $blast_flashcard_set = mysqli_fetch_assoc($result_blast);
    } else {
        // Fallback to any approved flashcard set
        $sql_blast_fallback = "SELECT fs.*, 
                              (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                              FROM flashcard_sets fs
                              WHERE fs.status = 'approved'
                              ORDER BY fs.created_at DESC
                              LIMIT 1";
        $result_blast_fallback = mysqli_query($conn, $sql_blast_fallback);
        if ($result_blast_fallback && mysqli_num_rows($result_blast_fallback) > 0) {
            $blast_flashcard_set = mysqli_fetch_assoc($result_blast_fallback);
        }
    }
    
    // Get a flashcard set for Blocks game section (prefer one with "Communication", "Vocabulary", "SAT" in title, or just any approved)
    $sql_blocks = "SELECT fs.*, 
                   (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                   FROM flashcard_sets fs
                   WHERE fs.status = 'approved'
                   AND (fs.title LIKE '%Communication%' OR fs.title LIKE '%Vocabulary%' OR fs.title LIKE '%SAT%' OR fs.title LIKE '%Reading%')
                   ORDER BY fs.created_at DESC
                   LIMIT 1";
    
    $result_blocks = mysqli_query($conn, $sql_blocks);
    if ($result_blocks && mysqli_num_rows($result_blocks) > 0) {
        $blocks_flashcard_set = mysqli_fetch_assoc($result_blocks);
    } else {
        // Fallback to any approved flashcard set (different from blast if available)
        $exclude_id = $blast_flashcard_set ? $blast_flashcard_set['id'] : 0;
        $sql_blocks_fallback = "SELECT fs.*, 
                               (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
                               FROM flashcard_sets fs
                               WHERE fs.status = 'approved'";
        if ($exclude_id > 0) {
            $sql_blocks_fallback .= " AND fs.id != $exclude_id";
        }
        $sql_blocks_fallback .= " ORDER BY fs.created_at DESC LIMIT 1";
        
        $result_blocks_fallback = mysqli_query($conn, $sql_blocks_fallback);
        if ($result_blocks_fallback && mysqli_num_rows($result_blocks_fallback) > 0) {
            $blocks_flashcard_set = mysqli_fetch_assoc($result_blocks_fallback);
        } else if (!$blocks_flashcard_set && $blast_flashcard_set) {
            // If no other set found, use the blast one
            $blocks_flashcard_set = $blast_flashcard_set;
        }
    }
}

include "../layouts/head.php"; 
?>


<?php include "../layouts/navbar.php"; ?>


<?php include "../layouts/sidebar.php"; ?>
<!-- Main Content -->
<main class="dashboard-main">
    <!-- Favorites Section -->
    <section class="favorites-section" id="favoritesSection" style="display: none;">
        <h2 class="section-title">Your Favorites</h2>
        <div class="favorites-list" id="favoritesList">
            <!-- Favorites will be loaded here -->
        </div>
    </section>

    <!-- Teacher Action Buttons Section -->
    <section class="teacher-actions-section" id="teacherActionsSection" style="display: none;">
        <div class="teacher-action-buttons">
            <div class="teacher-dropdown-wrapper">
                <button class="teacher-action-btn" id="createContentBtn">
                    <i class="bi bi-file-earmark-plus"></i>
                    <span>Create content</span>
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="teacher-dropdown-menu">
                    <a href="/quizyall/flashcards" class="teacher-dropdown-item">
                        <div class="dropdown-icon dropdown-icon-blue">
                            <i class="bi bi-card-text"></i>
                        </div>
                        <span>Flashcard set</span>
                    </a>
                    <a href="#" class="teacher-dropdown-item" id="studyGuideLink"
                        onclick="event.preventDefault(); showStudyGuideModal();">
                        <div class="dropdown-icon dropdown-icon-purple">
                            <i class="bi bi-file-text"></i>
                        </div>
                        <span>Study guide</span>
                    </a>
                    <a href="#" class="teacher-dropdown-item" id="practiceTestLink"
                        onclick="event.preventDefault(); showPracticeTestModal();">
                        <div class="dropdown-icon dropdown-icon-orange">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                        <span>Practice test</span>
                    </a>
                </div>
            </div>
            <div class="teacher-dropdown-wrapper">
                <button class="teacher-action-btn" onclick="window.location.href='/quizyall/assign-activity'">
                    <i class="bi bi-clock"></i>
                    <span>Assign an activity</span>
                </button>
            </div>
            <div class="teacher-dropdown-wrapper">
                <button class="teacher-action-btn" id="playClassGamesBtn">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <span>Play class games</span>
                    <i class="bi bi-chevron-down"></i>
                </button>
                <div class="teacher-dropdown-menu" id="playClassGamesDropdown">
                    <a href="#" class="teacher-dropdown-item" id="liveLink"
                        onclick="event.preventDefault(); showLiveModal();">
                        <div class="dropdown-icon dropdown-icon-live">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M4 10h16M4 14h16M4 18h16" stroke="currentColor" stroke-width="2.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <span>Live</span>
                    </a>
                    <a href="#" class="teacher-dropdown-item" id="blastLiveLink"
                        onclick="event.preventDefault(); showBlastLiveModal();">
                        <div class="dropdown-icon dropdown-icon-blast">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 3L9 9L12 12L15 9L12 3Z" fill="currentColor" />
                                <path d="M9 9L9 15L12 18L15 15L15 9L12 12L9 9Z" fill="currentColor" />
                                <path d="M12 18L12 21L15 19.5L15 18L12 18Z" fill="currentColor" />
                                <circle cx="12" cy="12" r="1.5" fill="#3b82f6" />
                            </svg>
                        </div>
                        <span>Blast Live</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Jump back in Section -->
    <section class="jump-back-section">
        <h2 class="section-title" data-i18n="jumpBackIn">Jump back in</h2>
        <div class="jump-back-slider-wrapper">
            <div class="jump-back-cards" id="jumpBackCards">
                <!-- Flashcard sets will be loaded here dynamically from database -->
                <div style="text-align: center; padding: 3rem; color: #8b8b9f;">
                    <p>Loading flashcard sets...</p>
                </div>
            </div>
        </div>
        <div class="jump-back-pagination" id="jumpBackPagination">
            <!-- Pagination dots will be generated dynamically -->
        </div>
    </section>

    <!-- Advertisement Section 1 -->
    <?php
    if (!function_exists('displayAdvertisement')) {
        require_once '../includes/get_advertisement.php';
    }
    displayAdvertisement('dashboard_banner_1');
    ?>

    <!-- Recents Section -->
    <section class="recents-section">
        <h2 class="section-title" data-i18n="recents">Recents</h2>
        <div class="recents-list">
            <!-- Recent items (folders and flashcard sets) will be loaded here dynamically from database -->
            <div style="text-align: center; padding: 2rem; color: #8b8b9f;">
                <p>Loading recent items...</p>
                </div>
        </div>
    </section>

    <!-- Game Section -->
    <section class="game-section">
        <h2 class="section-title">Switch it up with a game</h2>
        <div class="game-card" <?php if ($blocks_flashcard_set): ?>style="cursor: pointer;" onclick="window.location.href='/quizyall/flashcard-view?set_id=<?php echo $blocks_flashcard_set['id']; ?>'"<?php endif; ?>>
            <button class="card-menu-btn" onclick="event.stopPropagation();">
                <i class="bi bi-three-dots-vertical"></i>
            </button>
            <div class="game-icon">
                <div class="icon-grid">
                    <div class="grid-square blue"></div>
                    <div class="grid-square white"></div>
                    <div class="grid-square blue"></div>
                    <div class="grid-square white"></div>
                    <div class="grid-square blue"></div>
                    <div class="grid-square white"></div>
                    <div class="grid-square blue"></div>
                    <div class="grid-square white"></div>
                    <div class="grid-square blue"></div>
                </div>
            </div>
            <div class="card-content">
                <h3 class="card-title">
                    <?php if ($blocks_flashcard_set): ?>
                        <a href="/quizyall/flashcard-view?set_id=<?php echo $blocks_flashcard_set['id']; ?>" style="color: inherit; text-decoration: none;" onclick="event.stopPropagation();">
                            <?php echo htmlspecialchars($blocks_flashcard_set['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php else: ?>
                        Communication & Language Vocabulary, 1. Reading: Craft and Structure, SAT Reading and Writing
                    <?php endif; ?>
                </h3>
                <p class="card-subtitle">Get more moves by answering correctly</p>
                <button class="btn-play-blocks" onclick="event.stopPropagation(); window.location.href='/quizyall/blocks<?php echo $blocks_flashcard_set ? '?set_id=' . $blocks_flashcard_set['id'] : ''; ?>'">Play Blocks</button>
            </div>
            <div class="game-blocks">
                <img src="/quizyall/assets/admin/images/blocks_new.png" alt="Game Blocks" class="blocks-image">
            </div>
        </div>
    </section>

    <!-- Staff Picks Section -->
    <section class="staff-picks-section">
        <div class="staff-picks-header">
            <div class="staff-picks-title-group">
                <span class="staff-picks-label">Staff picks</span>
                <h2 class="staff-picks-title">Try out these flashcard sets</h2>
            </div>
            <button class="section-options-btn">
                <i class="bi bi-three-dots-vertical"></i>
            </button>
        </div>
        <div class="staff-picks-container">
            <div class="staff-picks-scroll">
                <?php if (count($staff_picks) > 0): ?>
                    <?php foreach ($staff_picks as $pick): ?>
                        <a href="/quizyall/flashcard-view?set_id=<?php echo $pick['id']; ?>" class="staff-pick-card-link">
                            <div class="staff-pick-card">
                                <i class="bi bi-card-text staff-pick-icon"></i>
                                <div class="staff-pick-content">
                                    <h3 class="staff-pick-title"><?php echo $pick['title']; ?></h3>
                                    <div class="staff-pick-meta"><?php echo $pick['card_count']; ?> <?php echo $pick['card_count'] == 1 ? 'card' : 'cards'; ?> • by <?php echo $pick['creator']; ?></div>
                                </div>
                                <button class="card-options-btn" onclick="event.preventDefault(); event.stopPropagation();">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem; color: #8b8b9f; width: 100%;">
                        <p>No approved flashcard sets available yet.</p>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (count($staff_picks) > 4): ?>
            <button class="staff-picks-next-btn">
                <i class="bi bi-chevron-right"></i>
            </button>
            <?php endif; ?>
        </div>
    </section>

    <!-- Advertisement Section 2 -->
    <?php
    if (!function_exists('displayAdvertisement')) {
        require_once '../includes/get_advertisement.php';
    }
    displayAdvertisement('dashboard_banner_2');
    ?>

    <!-- Advertisement Section 1 -->
    <!-- <section class="advertisement-section">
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
    </section> -->

    <!-- Advertisement Section 1 -->
    <!-- <section class="advertisement-section">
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
    </section> -->

    <!-- Blast Game Section -->
    <section class="game-section">
        <h2 class="section-title">Switch it up with a game</h2>
        <div class="game-card" <?php if ($blast_flashcard_set): ?>style="cursor: pointer;" onclick="window.location.href='/quizyall/flashcard-view?set_id=<?php echo $blast_flashcard_set['id']; ?>'"<?php endif; ?>>
            <button class="card-menu-btn" onclick="event.stopPropagation();">
                <i class="bi bi-three-dots-vertical"></i>
            </button>
            <div class="game-icon">
                <i class="bi bi-rocket-takeoff" style="font-size: 1.5rem; color: #60a5fa;"></i>
            </div>
            <div class="card-content">
                <h3 class="card-title">
                    <?php if ($blast_flashcard_set): ?>
                        <a href="/quizyall/flashcard-view?set_id=<?php echo $blast_flashcard_set['id']; ?>" style="color: inherit; text-decoration: none;" onclick="event.stopPropagation();">
                            <?php echo htmlspecialchars($blast_flashcard_set['title'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                    <?php else: ?>
                        Hello In different languages
                    <?php endif; ?>
                </h3>
                <p class="card-subtitle">Blast correct answers before time's up</p>
                <button class="btn-play-blocks" onclick="event.stopPropagation(); window.location.href='/quizyall/blast<?php echo $blast_flashcard_set ? '?set_id=' . $blast_flashcard_set['id'] : ''; ?>'">Play Blast</button>
            </div>
            <div class="game-blocks">
                <img src="/quizyall/assets/admin/images/blast_new.png" alt="Blast Game" class="blocks-image">
            </div>
        </div>
    </section>

    <!-- Advertisement Section 3 -->
    <?php
    if (!function_exists('displayAdvertisement')) {
        require_once '../includes/get_advertisement.php';
    }
    displayAdvertisement('dashboard_banner_3');
    ?>

    <!-- Personalize Content Section -->
    <section class="personalize-section">
        <h2 class="section-title">Personalize your content</h2>
        <div class="personalize-card">
            <button class="card-menu-btn">
                <i class="bi bi-three-dots-vertical"></i>
            </button>
            <div class="personalize-content">
                <div class="personalize-icon">
                    <span class="logo-q-large">Q</span>
                </div>
                <div class="personalize-text">
                    <p class="personalize-placeholder">Add your exams to get recommended content</p>
                    <button class="btn-add-exams" onclick="showExamSelectionModal()">Add standardized
                        exams</button>
                </div>
            </div>
        </div>
    </section>
</main>
</div>

<!-- Footer -->
<footer class="dashboard-footer">
    <div class="footer-links">
       
    </div>
    <div class="footer-language">
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle language-btn" type="button"
                id="footerLanguageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                English (USA)
            </button>
            <ul class="dropdown-menu" aria-labelledby="footerLanguageDropdown">
                <li><a class="dropdown-item" href="#">English (UK)</a></li>
                <li><a class="dropdown-item" href="#">Español</a></li>
                <li><a class="dropdown-item" href="#">Français</a></li>
            </ul>
        </div>
    </div>
</footer>

<!-- Exam Selection Modal -->
<div class="exam-selection-modal" id="examSelectionModal" style="display: none;">
    <div class="exam-selection-modal-overlay" onclick="hideExamSelectionModal()"></div>
    <div class="exam-selection-modal-content">
        <div class="exam-selection-header">
            <div class="exam-selection-icon">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="8" y="6" width="32" height="40" rx="4" fill="#A855F7" />
                    <rect x="12" y="12" width="24" height="4" rx="2" fill="white" />
                    <rect x="12" y="20" width="20" height="4" rx="2" fill="white" />
                    <rect x="12" y="28" width="16" height="4" rx="2" fill="white" />
                    <circle cx="36" cy="18" r="6" fill="#FBBF24" />
                    <path d="M33 18 L35 20 L39 16" stroke="white" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" fill="none" />
                </svg>
            </div>
            <h2 class="exam-selection-title">Select your categories to view flashcards</h2>
        </div>
        <div class="exam-selection-body">
            <div class="exam-search-container">
                <i class="bi bi-search exam-search-icon"></i>
                <input type="text" class="exam-search-input" placeholder="Search categories..." id="examSearchInput">
            </div>
            <div class="popular-exams-section">
                <div class="popular-exams-header">
                    <i class="bi bi-grid-3x3-gap"></i>
                    <span class="popular-exams-title">All Categories</span>
                </div>
                <div class="popular-exams-list" id="categoriesList">
                    <div style="text-align: center; padding: 2rem; color: #8b8b9f;">
                        <p>Loading categories...</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="exam-selection-footer">
            <button class="exam-continue-btn" onclick="hideExamSelectionModal()">Close</button>
        </div>
    </div>
</div>

<!-- New Folder Modal -->
<div class="new-folder-modal" id="newFolderModal" style="display: none;">
    <div class="new-folder-modal-overlay" onclick="hideNewFolderModal()"></div>
    <div class="new-folder-modal-content" onclick="event.stopPropagation();">
        <div class="new-folder-icon">
            <i class="bi bi-folder"></i>
        </div>
        <input type="text" class="new-folder-input" id="newFolderInput" placeholder="Name your folder"
            autocomplete="off">
        <div class="new-folder-buttons">
            <button class="new-folder-btn new-folder-btn-cancel" onclick="hideNewFolderModal()">Cancel</button>
            <button class="new-folder-btn new-folder-btn-create" id="newFolderCreateBtn" onclick="createNewFolder()"
                disabled>Create</button>
        </div>
    </div>
</div>

<?php include "../layouts/script.php"; ?>

<script>
// Exam Selection Modal Functions
function showExamSelectionModal() {
    const modal = document.getElementById('examSelectionModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        // Load categories from database (will restore saved selections after loading)
        loadCategories();
    }
}

function hideExamSelectionModal() {
    const modal = document.getElementById('examSelectionModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }
}

// Removed addExam, continueWithExam, and loadSavedExams functions
// Categories now open directly when clicked

// Removed updatePersonalizeCard - no longer needed

function loadCategories() {
    const categoriesList = document.getElementById('categoriesList');
    if (!categoriesList) return;
    
    // Show loading state
    categoriesList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>Loading categories...</p></div>';
    
    fetch('/quizyall/backend/categories/get_categories_public.php')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.categories && data.categories.length > 0) {
                categoriesList.innerHTML = '';
                data.categories.forEach(category => {
                    const categoryItem = document.createElement('div');
                    categoryItem.className = 'exam-item';
                    categoryItem.setAttribute('data-exam', category.name);
                    categoryItem.setAttribute('data-category-id', category.id);
                    
                    // Store original category name (not escaped) for use in functions
                    const originalCategoryName = category.name;
                    const categoryColor = category.color || '#3b82f6';
                    
                    // Create icon element based on category icon
                    let iconHtml = '';
                    if (category.icon && category.icon.startsWith('bi-')) {
                        iconHtml = `<i class="bi ${category.icon}"></i>`;
                    } else if (category.icon) {
                        iconHtml = `<i class="${category.icon}"></i>`;
                    } else {
                        iconHtml = '<i class="bi bi-folder"></i>';
                    }
                    
                    // Create info div
                    const infoDiv = document.createElement('div');
                    infoDiv.className = 'exam-item-info';
                    infoDiv.style.cssText = 'display: flex; align-items: center; gap: 0.75rem;';
                    
                    // Create icon div
                    const iconDiv = document.createElement('div');
                    iconDiv.className = 'category-icon';
                    iconDiv.style.cssText = 'width: 32px; height: 32px; border-radius: 8px; background: ' + categoryColor + '; display: flex; align-items: center; justify-content: center; color: white; font-size: 1rem; flex-shrink: 0;';
                    iconDiv.innerHTML = iconHtml;
                    
                    // Create text container
                    const textContainer = document.createElement('div');
                    textContainer.style.cssText = 'flex: 1;';
                    
                    const nameDiv = document.createElement('div');
                    nameDiv.className = 'exam-acronym';
                    nameDiv.textContent = originalCategoryName;
                    
                    textContainer.appendChild(nameDiv);
                    
                    if (category.description) {
                        const descDiv = document.createElement('div');
                        descDiv.className = 'exam-full-name';
                        descDiv.textContent = category.description;
                        textContainer.appendChild(descDiv);
                    }
                    
                    infoDiv.appendChild(iconDiv);
                    infoDiv.appendChild(textContainer);
                    
                    // Make entire category item clickable to open subject-results
                    categoryItem.style.cursor = 'pointer';
                    categoryItem.onclick = function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        // Open subject-results.php with category_id
                        window.location.href = `/quizyall/subject-results?category_id=${category.id}&name=${encodeURIComponent(category.name)}`;
                    };
                    
                    categoryItem.appendChild(infoDiv);
                    
                    categoriesList.appendChild(categoryItem);
                });
            } else {
                categoriesList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>No categories available.</p></div>';
            }
        })
        .catch(error => {
            console.error('Error loading categories:', error);
            categoriesList.innerHTML = '<div style="text-align: center; padding: 2rem; color: #8b8b9f;"><p>Error loading categories. Please try again.</p></div>';
        });
}

// Removed loadSelectedCategoriesInSidebar - categories no longer added to sidebar

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Exam search functionality
    const examSearchInput = document.getElementById('examSearchInput');
    if (examSearchInput) {
        examSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const examItems = document.querySelectorAll('.exam-item');
            
            examItems.forEach(item => {
                const examName = item.getAttribute('data-exam').toLowerCase();
                const examFullNameEl = item.querySelector('.exam-full-name');
                const examFullName = examFullNameEl ? examFullNameEl.textContent.toLowerCase() : '';
                
                if (examName.includes(searchTerm) || examFullName.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
});
</script>

<!-- Study Guide Modal -->
<div class="study-guide-modal" id="studyGuideModal">
    <div class="study-guide-modal-content">
        <div class="study-guide-icon">
            <div class="study-guide-document">
                <div class="document-lines">
                    <div class="document-line"></div>
                    <div class="document-line"></div>
                    <div class="document-line"></div>
                </div>
            </div>
            <div class="study-guide-star">
                <i class="bi bi-star-fill"></i>
            </div>
        </div>
        <h2 class="study-guide-title">Thanks for your interest in Study Guides!</h2>
        <p class="study-guide-message">We are working to expand access and hope to get you in soon.</p>
        <button class="study-guide-close-btn" onclick="closeStudyGuideModal()">Close</button>
    </div>
</div>


<!-- Practice Test Modal -->
<div class="practice-test-modal" id="practiceTestModal">
    <div class="practice-test-modal-content">
        <div class="practice-test-icon">
            <div class="practice-test-error-box">
                <i class="bi bi-x-lg"></i>
            </div>
        </div>
        <h2 class="practice-test-title">Sorry. Practice tests are not available<br>at this time.</h2>
        <button class="practice-test-home-btn" onclick="window.location.href='/quizyall/dashboard'">Back to Quizyall
            home</button>
    </div>
</div>

<!-- Blast Modal -->
<div class="blast-modal" id="blastModal">
    <div class="blast-modal-content">
        <button class="blast-modal-close" onclick="closeBlastModal()">
            <i class="bi bi-x-lg"></i>
        </button>
        <h2 class="blast-modal-title">Choose a flashcard set for your activity</h2>
        <div class="blast-modal-body">
            <div class="blast-sets-dropdown-wrapper">
                <button class="blast-sets-dropdown-btn" id="blastSetsDropdownBtn">
                    Recent sets
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <div class="blast-sets-list">
                <label class="blast-set-item">
                    <span class="blast-set-name">AECL 366 Exam 3</span>
                    <input type="radio" name="flashcardSet" value="aecl-366-exam-3">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology chapter 2</span>
                    <input type="radio" name="flashcardSet" value="biology-chapter-2">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology chapter 1</span>
                    <input type="radio" name="flashcardSet" value="biology-chapter-1">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">Et quia perferendis doloremque dolores</span>
                    <input type="radio" name="flashcardSet" value="et-quia">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology</span>
                    <input type="radio" name="flashcardSet" value="biology">
                </label>
            </div>
        </div>
        <div class="blast-modal-footer">
            <button class="blast-btn-cancel" onclick="closeBlastModal()">Cancel</button>
            <button class="blast-btn-start" onclick="startBlastGame()">
                <i class="bi bi-play-fill"></i> Start
            </button>
        </div>
    </div>
</div>

<!-- Live Modal -->
<div class="blast-modal" id="liveModal">
    <div class="blast-modal-content">
        <button class="blast-modal-close" onclick="closeLiveModal()">
            <i class="bi bi-x-lg"></i>
        </button>
        <h2 class="blast-modal-title">Choose a flashcard set for your activity</h2>
        <div class="blast-modal-body">
            <div class="blast-sets-dropdown-wrapper">
                <button class="blast-sets-dropdown-btn" id="liveSetsDropdownBtn">
                    Recent sets
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <div class="blast-sets-list">
                <label class="blast-set-item">
                    <span class="blast-set-name">AECL 366 Exam 3</span>
                    <input type="radio" name="liveFlashcardSet" value="aecl-366-exam-3">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology chapter 2</span>
                    <input type="radio" name="liveFlashcardSet" value="biology-chapter-2">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology chapter 1</span>
                    <input type="radio" name="liveFlashcardSet" value="biology-chapter-1">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">Et quia perferendis doloremque dolores</span>
                    <input type="radio" name="liveFlashcardSet" value="et-quia">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology</span>
                    <input type="radio" name="liveFlashcardSet" value="biology">
                </label>
            </div>
        </div>
        <div class="blast-modal-footer">
            <button class="blast-btn-cancel" onclick="closeLiveModal()">Cancel</button>
            <button class="blast-btn-start" onclick="startLiveGame()">
                <i class="bi bi-play-fill"></i> Start
            </button>
        </div>
    </div>
</div>

<!-- Blast Live Modal -->
<div class="blast-modal" id="blastLiveModal">
    <div class="blast-modal-content">
        <button class="blast-modal-close" onclick="closeBlastLiveModal()">
            <i class="bi bi-x-lg"></i>
        </button>
        <h2 class="blast-modal-title">Choose a flashcard set for your activity</h2>
        <div class="blast-modal-body">
            <div class="blast-sets-dropdown-wrapper">
                <button class="blast-sets-dropdown-btn" id="blastLiveSetsDropdownBtn">
                    Recent sets
                    <i class="bi bi-chevron-down"></i>
                </button>
            </div>
            <div class="blast-sets-list">
                <label class="blast-set-item">
                    <span class="blast-set-name">AECL 366 Exam 3</span>
                    <input type="radio" name="blastLiveFlashcardSet" value="aecl-366-exam-3">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology chapter 2</span>
                    <input type="radio" name="blastLiveFlashcardSet" value="biology-chapter-2">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology chapter 1</span>
                    <input type="radio" name="blastLiveFlashcardSet" value="biology-chapter-1">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">Et quia perferendis doloremque dolores</span>
                    <input type="radio" name="blastLiveFlashcardSet" value="et-quia">
                </label>
                <label class="blast-set-item">
                    <span class="blast-set-name">biology</span>
                    <input type="radio" name="blastLiveFlashcardSet" value="biology">
                </label>
            </div>
        </div>
        <div class="blast-modal-footer">
            <button class="blast-btn-cancel" onclick="closeBlastLiveModal()">Cancel</button>
            <button class="blast-btn-start" onclick="startBlastLiveGame()">
                <i class="bi bi-play-fill"></i> Start
            </button>
        </div>
    </div>
</div>
