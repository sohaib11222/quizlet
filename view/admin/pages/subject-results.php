<?php
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
requireStudent();

// Get category_id and subject from URL
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;
$subject = isset($_GET['subject']) ? urldecode($_GET['subject']) : '';

// Initialize variables
$category = null;
$flashcards = [];

// Fetch category information if category_id is provided
if ($category_id) {
    $check_table = "SHOW TABLES LIKE 'categories'";
    $table_result = mysqli_query($conn, $check_table);
    
    if ($table_result && mysqli_num_rows($table_result) > 0) {
        $sql_category = "SELECT * FROM categories WHERE id = '$category_id'";
        $result_category = mysqli_query($conn, $sql_category);
        
        if ($result_category && mysqli_num_rows($result_category) > 0) {
            $category = mysqli_fetch_assoc($result_category);
            $subject = $category['name'];
        }
    }
}

// Fetch flashcards created by admins
// Check if category_id column exists in flashcard_sets
$check_column = "SHOW COLUMNS FROM flashcard_sets LIKE 'category_id'";
$column_result = mysqli_query($conn, $check_column);
$has_category_id = ($column_result && mysqli_num_rows($column_result) > 0);

// Check if status column exists
$check_status = "SHOW COLUMNS FROM flashcard_sets LIKE 'status'";
$status_result = mysqli_query($conn, $check_status);
$has_status = ($status_result && mysqli_num_rows($status_result) > 0);

// Build query to get flashcard sets created by admins
// Join with users table to filter by role = 'admin'
$sql = "SELECT fs.*, 
        u.username as creator_username,
        u.role as creator_role,
        (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
        FROM flashcard_sets fs
        INNER JOIN users u ON fs.user_id = u.id
        WHERE u.role = 'admin'";

// Add category filter if category_id is provided and column exists
if ($category_id && $has_category_id) {
    $sql .= " AND fs.category_id = '$category_id'";
}

// Add status filter for students (only show approved sets)
if ($has_status) {
    $sql .= " AND fs.status = 'approved'";
}

$sql .= " ORDER BY fs.created_at DESC LIMIT 100";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $flashcards[] = [
            'id' => $row['id'],
            'title' => htmlspecialchars($row['title'], ENT_QUOTES, 'UTF-8'),
            'description' => htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8'),
            'terms' => intval($row['card_count']),
            'creator' => htmlspecialchars($row['creator_username'], ENT_QUOTES, 'UTF-8'),
            'avatar' => strtoupper(substr($row['creator_username'], 0, 1)),
            'created_at' => $row['created_at']
        ];
    }
}

// Function to map icon name to Bootstrap icon class
function getIconClass($iconName) {
    $iconMap = [
        'flask' => 'bi-flask',
        'calculator' => 'bi-calculator',
        'chat-dots' => 'bi-chat-dots',
        'globe' => 'bi-globe',
        'building' => 'bi-building',
        'grid' => 'bi-grid'
    ];
    return $iconMap[$iconName] ?? 'bi-grid';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject Flashcards - Quizyall</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/quizyall/assets/css/dashboard.css">
    <style>
        .subject-results-main {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .subject-header {
            margin-bottom: 2rem;
        }

        .subject-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 2rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 1.5rem;
        }

        .subject-title-icon {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .subject-categories {
            display: flex;
            gap: 2rem;
            border-bottom: 1px solid #586380;
            padding-bottom: 0.75rem;
            margin-bottom: 1.5rem;
            overflow-x: auto;
        }

        .subject-category {
            background: none;
            border: none;
            color: #9ca3af;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0.5rem 0;
            white-space: nowrap;
            position: relative;
            transition: color 0.2s ease;
        }

        .subject-category:hover {
            color: #ffffff;
        }

        .subject-category.active {
            color: #60A5FA;
        }

        .subject-category.active::after {
            content: '';
            position: absolute;
            bottom: -0.75rem;
            left: 0;
            right: 0;
            height: 2px;
            background: #60A5FA;
        }

        .results-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .results-tabs {
            display: flex;
            gap: 2rem;
            border-bottom: 1px solid #586380;
        }

        .results-tab {
            background: none;
            border: none;
            color: #9ca3af;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            padding: 0.75rem 0;
            position: relative;
            transition: color 0.2s ease;
        }

        .results-tab:hover {
            color: #ffffff;
        }

        .results-tab.active {
            color: #60A5FA;
        }

        .results-tab.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background: #60A5FA;
        }

        .results-count {
            font-size: 0.875rem;
            color: #9ca3af;
        }

        .results-filters {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .filter-dropdown {
            position: relative;
        }

        .filter-btn {
            background: #2E3856;
            border: 1px solid #586380;
            color: #ffffff;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
        }

        .filter-btn:hover {
            background: #586380;
            border-color: #3b82f6;
        }

        .flashcards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
        }

        .flashcard-card {
            background: #2E3856;
            border: 1px solid #586380;
            border-radius: 12px;
            padding: 1.25rem;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .flashcard-card:hover {
            background: #586380;
            border-color: #3b82f6;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }

        .flashcard-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .flashcard-title {
            font-size: 1rem;
            font-weight: 600;
            color: #ffffff;
            margin: 0;
            flex: 1;
            line-height: 1.4;
        }

        .flashcard-badge {
            background: #0A092D;
            border: 1px solid #586380;
            color: #9ca3af;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
            margin-left: 0.5rem;
        }

        .flashcard-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .flashcard-terms {
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .flashcard-creator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .flashcard-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .flashcard-username {
            font-size: 0.75rem;
            color: #9ca3af;
        }

        .flashcard-actions {
            display: flex;
            justify-content: flex-end;
        }

        .preview-btn {
            background: #3b82f6;
            border: none;
            color: #ffffff;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .preview-btn:hover {
            background: #2563eb;
        }
    </style>
</head>

<?php include "../layouts/navbar.php"; ?>

    <div class="dashboard-container">
        <aside class="dashboard-sidebar">
            <nav class="sidebar-nav">
                <a href="/quizyall/dashboard" class="nav-item">
                    <i class="bi bi-house-door"></i>
                    <span>Home</span>
                </a>
                <a href="/quizyall/library" class="nav-item">
                    <i class="bi bi-folder"></i>
                    <span>Your library</span>
                </a>
            </nav>
        </aside>

        <main class="dashboard-main">
            <div class="subject-results-main">
                <div class="subject-header">
                    <h1 class="subject-title" id="subjectTitle">
                        <?php if ($category): ?>
                            <span class="subject-title-icon" style="background: <?php echo $category['color']; ?>20; color: <?php echo $category['color']; ?>;">
                                <i class="bi <?php echo getIconClass($category['icon']); ?>"></i>
                            </span>
                        <?php else: ?>
                            <span class="subject-title-icon" style="background: #60A5FA20; color: #60A5FA;">
                                <i class="bi bi-grid"></i>
                            </span>
                        <?php endif; ?>
                        <span id="subjectName"><?php echo htmlspecialchars($subject ?: 'All Admin Flashcards', ENT_QUOTES, 'UTF-8'); ?></span>
                    </h1>
                    <?php if ($category): ?>
                    <div class="subject-categories" id="subjectCategories">
                        <button class="subject-category active" onclick="window.location.href='/quizyall/subject-results?category_id=<?php echo $category_id; ?>&subject=<?php echo urlencode($subject); ?>'">
                            <?php echo htmlspecialchars($subject, ENT_QUOTES, 'UTF-8'); ?>
                        </button>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="results-nav">
                    <div class="results-tabs">
                        <button class="results-tab">All results</button>
                        <button class="results-tab active">Flashcard sets</button>
                        <button class="results-tab">Textbook solutions</button>
                        <button class="results-tab">Expert Q&A</button>
                    </div>
                    <div class="results-count" id="resultsCount">
                        <?php 
                        $total = count($flashcards);
                        echo $total > 0 ? "1-{$total} of {$total} results" : "0 results";
                        ?>
                    </div>
                </div>

                <div class="results-filters">
                    <div class="filter-dropdown">
                        <button class="filter-btn">
                            <span>School: All</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    </div>
                    <div class="filter-dropdown">
                        <button class="filter-btn">
                            <span>Level: All</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                    </div>
                </div>

                <!-- Advertisement Section -->
                <?php
                if (!function_exists('displayAdvertisement')) {
                    require_once '../includes/get_advertisement.php';
                }
                displayAdvertisement('subject_results_banner');
                ?>

                <div class="flashcards-grid" id="flashcardsGrid">
                    <?php if (count($flashcards) > 0): ?>
                        <?php foreach ($flashcards as $card): ?>
                            <div class="flashcard-card" onclick="window.previewFlashcard(<?php echo intval($card['id']); ?>); return false;" style="cursor: pointer;">
                                <div class="flashcard-header">
                                    <h3 class="flashcard-title"><?php echo $card['title']; ?></h3>
                                </div>
                                <div class="flashcard-meta">
                                    <span class="flashcard-terms"><?php echo $card['terms']; ?> <?php echo $card['terms'] == 1 ? 'term' : 'terms'; ?></span>
                                    <div class="flashcard-creator">
                                        <div class="flashcard-avatar"><?php echo $card['avatar']; ?></div>
                                        <span class="flashcard-username"><?php echo $card['creator']; ?></span>
                                    </div>
                                </div>
                                <div class="flashcard-actions">
                                    <button class="preview-btn" onclick="event.stopPropagation(); window.previewFlashcard(<?php echo intval($card['id']); ?>); return false;">Preview</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 3rem; color: #9ca3af;">
                            <p>No flashcards found created by admins<?php echo $category ? ' in this category' : ''; ?>.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/quizyall/assets/js/translations.js"></script>
    <script src="/quizyall/assets/js/theme.js"></script>
    <script src="/quizyall/assets/js/dashboard.js"></script>
    <script>
        // Make function available globally
        window.previewFlashcard = function(setId) {
            console.log('previewFlashcard called with setId:', setId);
            if (!setId || setId === 0) {
                console.error('Invalid set ID:', setId);
                alert('Invalid flashcard set ID');
                return;
            }
            // Navigate to flashcard preview page with set_id
            const url = '/quizyall/flashcard-view?set_id=' + encodeURIComponent(setId);
            console.log('Navigating to:', url);
            window.location.href = url;
        };

        function filterByCategory(category) {
            // Update active category
            document.querySelectorAll('.subject-category').forEach(btn => {
                btn.classList.remove('active');
                if (btn.textContent.trim() === category) {
                    btn.classList.add('active');
                }
            });
            // In a real implementation, you could filter by subcategory here
            console.log('Filtering by:', category);
        }

        // Tab filtering functionality
        let allFlashcards = [];
        let allTextbooks = [];
        let allExpertQA = [];

        // Store all content on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Page loaded');
            
            // Store flashcard sets
            const flashcardCards = document.querySelectorAll('.flashcard-card');
            allFlashcards = Array.from(flashcardCards).map(card => {
                const onclick = card.getAttribute('onclick');
                const setId = onclick ? onclick.match(/\d+/)?.[0] : null;
                return {
                    element: card,
                    setId: setId,
                    type: 'flashcard'
                };
            });

            // Initialize tab functionality
            const tabs = document.querySelectorAll('.results-tab');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    // Remove active class from all tabs
                    tabs.forEach(t => t.classList.remove('active'));
                    // Add active class to clicked tab
                    this.classList.add('active');
                    
                    // Get tab text
                    const tabText = this.textContent.trim();
                    filterByTab(tabText);
                });
            });

            // Add event listeners to flashcard cards
            allFlashcards.forEach(item => {
                if (item.setId) {
                    item.element.removeAttribute('onclick');
                    item.element.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        window.previewFlashcard(parseInt(item.setId));
                    });
                }
            });
            
            // Add listeners to preview buttons
            const previewBtns = document.querySelectorAll('.preview-btn');
            previewBtns.forEach((btn) => {
                const onclick = btn.getAttribute('onclick');
                const setId = onclick ? onclick.match(/\d+/)?.[0] : null;
                if (setId) {
                    btn.removeAttribute('onclick');
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        window.previewFlashcard(parseInt(setId));
                    });
                }
            });
        });

        function filterByTab(tabText) {
            const grid = document.getElementById('flashcardsGrid');
            const resultsCount = document.getElementById('resultsCount');
            
            if (!grid) return;

            let visibleItems = [];
            let displayText = '';

            if (tabText === 'All results' || tabText === 'Flashcard sets') {
                // Show all flashcard sets
                visibleItems = allFlashcards;
                if (tabText === 'All results') {
                    displayText = visibleItems.length > 0 ? `1-${visibleItems.length} of ${visibleItems.length} results` : '0 results';
                } else {
                    displayText = visibleItems.length > 0 ? `1-${visibleItems.length} of ${visibleItems.length} flashcard sets` : '0 flashcard sets';
                }
            } else if (tabText === 'Textbook solutions') {
                // Show textbook solutions (if any)
                visibleItems = allTextbooks;
                displayText = visibleItems.length > 0 ? `1-${visibleItems.length} of ${visibleItems.length} textbook solutions` : '0 textbook solutions';
            } else if (tabText === 'Expert Q&A') {
                // Show expert Q&A (if any)
                visibleItems = allExpertQA;
                displayText = visibleItems.length > 0 ? `1-${visibleItems.length} of ${visibleItems.length} expert Q&A` : '0 expert Q&A';
            }

            // Update results count
            if (resultsCount) {
                resultsCount.textContent = displayText;
            }

            // Show/hide flashcard items
            allFlashcards.forEach(item => {
                if (tabText === 'All results' || tabText === 'Flashcard sets') {
                    item.element.style.display = '';
                } else {
                    item.element.style.display = 'none';
                }
            });

            // If no items for the selected tab, show empty state
            if (visibleItems.length === 0 && (tabText === 'Textbook solutions' || tabText === 'Expert Q&A')) {
                // Check if empty state already exists
                let emptyState = grid.querySelector('.empty-state-message');
                if (!emptyState) {
                    emptyState = document.createElement('div');
                    emptyState.className = 'empty-state-message';
                    emptyState.style.cssText = 'grid-column: 1 / -1; text-align: center; padding: 3rem; color: #9ca3af;';
                    grid.appendChild(emptyState);
                }
                emptyState.innerHTML = `<p>No ${tabText.toLowerCase()} found.</p>`;
                emptyState.style.display = 'block';
            } else {
                // Hide empty state if items are visible
                const emptyState = grid.querySelector('.empty-state-message');
                if (emptyState) {
                    emptyState.style.display = 'none';
                }
            }
        }
    </script>
</body>

</html>