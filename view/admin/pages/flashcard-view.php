<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
require_once '../../../backend/database/conn.php';

// Redirect .html requests to .php
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
if (strpos($requestUri, 'flashcard-view.html') !== false) {
    $queryString = $_SERVER['QUERY_STRING'] ?? '';
    $redirectUrl = str_replace('flashcard-view.html', 'flashcard-view.php', $requestUri);
    if ($queryString && strpos($redirectUrl, '?') === false) {
        $redirectUrl .= '?' . $queryString;
    }
    header('Location: ' . $redirectUrl, true, 301);
    exit;
}

// Get set_id from URL
$set_id = isset($_GET['set_id']) ? intval($_GET['set_id']) : null;
$user_id = getUserId();

// Initialize variables
$set_title = 'Untitled';
$set_description = '';
$card_count = 0;
$flashcards = [];
$first_card_term = '';
$first_card_definition = '';

// Load flashcard set from database
if ($set_id) {
    $user_role = getUserRole();
    
    // Check if status column exists
    $check_status = "SHOW COLUMNS FROM flashcard_sets LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = ($status_result && mysqli_num_rows($status_result) > 0);
    
    // Build query based on user role
    // Students can see: their own sets OR approved sets created by others (especially admins)
    // Admins can see: any set
    if ($user_role === 'admin') {
        // Admins can see any set
    $sql = "SELECT fs.*, 
            (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
            FROM flashcard_sets fs 
                WHERE fs.id = '$set_id'";
    } else {
        // Students can see their own sets OR approved sets created by admins
        // Join with users table to check if creator is admin
        if ($has_status) {
            // For students: show their own sets OR approved sets (especially from admins)
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count,
                    u.role as creator_role
                    FROM flashcard_sets fs
                    INNER JOIN users u ON fs.user_id = u.id
                    WHERE fs.id = '$set_id' 
                    AND (fs.user_id = '$user_id' 
                         OR (fs.status = 'approved' AND u.role = 'admin')
                         OR (fs.status = 'approved' AND (fs.visibility = 'everyone' OR fs.visibility IS NULL)))";
        } else {
            // If status column doesn't exist, check visibility and admin role
            // Allow viewing sets created by admins or with public visibility
            $sql = "SELECT fs.*, 
                    (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count,
                    u.role as creator_role
                    FROM flashcard_sets fs
                    INNER JOIN users u ON fs.user_id = u.id
                    WHERE fs.id = '$set_id' 
                    AND (fs.user_id = '$user_id' 
                         OR u.role = 'admin' 
                         OR fs.visibility = 'everyone' 
                         OR fs.visibility IS NULL)";
        }
    }
    
    $result = mysqli_query($conn, $sql);
    
    // Debug: Log query result
    if (!$result) {
        error_log("Flashcard view query error: " . mysqli_error($conn));
        error_log("Query: " . $sql);
    }
    
    if ($result && mysqli_num_rows($result) > 0) {
        $set = mysqli_fetch_assoc($result);
        $set_title = htmlspecialchars($set['title'] ?? 'Untitled');
        $set_description = htmlspecialchars($set['description'] ?? '');
        $card_count = intval($set['card_count'] ?? 0);
        
        // Get flashcards for this set
        // Check which columns exist
        $check_columns = mysqli_query($conn, "SHOW COLUMNS FROM flashcards");
        $existing_columns = [];
        while ($col = mysqli_fetch_assoc($check_columns)) {
            $existing_columns[] = $col['Field'];
        }
        
        $has_image = in_array('image', $existing_columns);
        $has_image_path = in_array('image_path', $existing_columns);
        $has_card_order = in_array('card_order', $existing_columns);
        $has_order_index = in_array('order_index', $existing_columns);
        
        // Build SELECT query
        if ($has_card_order) {
            $sql_cards = "SELECT * FROM flashcards WHERE set_id = '$set_id' ORDER BY card_order ASC, id ASC";
        } elseif ($has_order_index) {
            $sql_cards = "SELECT * FROM flashcards WHERE set_id = '$set_id' ORDER BY order_index ASC, id ASC";
        } else {
            $sql_cards = "SELECT * FROM flashcards WHERE set_id = '$set_id' ORDER BY id ASC";
        }
        
        $result_cards = mysqli_query($conn, $sql_cards);
        
        if ($result_cards) {
            while ($card = mysqli_fetch_assoc($result_cards)) {
                // Get image path from either column
                $image_path = null;
                if ($has_image && isset($card['image']) && !empty($card['image'])) {
                    $image_path = $card['image'];
                } elseif ($has_image_path && isset($card['image_path']) && !empty($card['image_path'])) {
                    $image_path = $card['image_path'];
                }
                
                $flashcards[] = [
                    'id' => $card['id'],
                    'term' => $card['term'],
                    'definition' => $card['definition'],
                    'image' => $image_path
                ];
            }
            
            // Get first card data for display
            if (count($flashcards) > 0) {
                $first_card_term = htmlspecialchars($flashcards[0]['term'] ?? '');
                $first_card_definition = htmlspecialchars($flashcards[0]['definition'] ?? '');
            } else {
                // No flashcards found - set defaults
                $first_card_term = 'No term';
                $first_card_definition = 'No definition';
            }
        } else {
            // Query failed or no flashcards
            error_log("No flashcards found for set_id: $set_id");
            }
    } else {
        // Set not found or access denied
        error_log("Flashcard set not found or access denied. set_id: $set_id, user_id: $user_id, user_role: $user_role");
        $set_title = 'Flashcard Set Not Found';
        $first_card_term = 'No term';
        $first_card_definition = 'No definition';
    }
}
?>
<?php include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

<!-- Main Content -->
<main class="dashboard-main">
    <!-- Page Header -->
    <div class="container-fluid px-0"
        style="max-width: 65%; margin: 0 auto; padding-left: 2rem; padding-top: 2rem; margin-left: 4.5rem;">
        <header class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-white fw-bold mb-0 fs-3" id="flashcardSetTitle"><?php echo $set_title; ?></h1>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2" id="saveFavoriteBtn"
                    onclick="toggleFavorite()">
                    <i class="bi bi-bookmark" id="saveFavoriteIcon"></i>
                    <span id="saveFavoriteText">Save</span>
                </button>
                <button class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-upload"></i>
                </button>
                <button class="btn btn-outline-secondary btn-sm" onclick="showReportModal()">
                    <i class="bi bi-flag"></i>
                    <span>Report</span>
                </button>
                <button class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>
            </div>
        </header>

        <!-- Teacher Action Buttons -->
        <div class="teacher-flashcard-actions mb-4" id="teacherFlashcardActions" style="display: none;">
            <div class="d-flex gap-3">
                <button class="btn teacher-action-primary-btn" onclick="showStudentPassModal()">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" style="margin-right: 0.5rem;">
                        <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="1.5" fill="none" />
                        <circle cx="10" cy="10" r="3" fill="currentColor" />
                    </svg>
                    <span>Start a student pass</span>
                </button>
                <button class="btn teacher-action-primary-btn" onclick="goToAssignActivity()">
                    <i class="bi bi-clock" style="margin-right: 0.5rem;"></i>
                    <span>Assign an activity</span>
                </button>
            </div>
        </div>

        <!-- Study Mode Buttons -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <button class="study-mode-card w-100 p-3 d-flex align-items-center justify-content-center gap-3"
                    onclick="window.location.href='flashcards.php'">
                    <div class="study-mode-icon">
                        <svg width="32" height="32" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="8" y="12" width="24" height="32" rx="4" fill="#1a56db" />
                            <rect x="16" y="8" width="24" height="32" rx="4" fill="#3b82f6" />
                        </svg>
                    </div>
                    <span class="text-white">Flashcards</span>
                </button>
            </div>
            <div class="col-md-4">
                <button class="study-mode-card w-100 p-3 d-flex align-items-center justify-content-center gap-3"
                    type="button" id="learnBtn"
                    onclick="window.location.href='learn.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'">
                    <div class="study-mode-icon">
                        <svg width="32" height="32" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="24" cy="24" r="18" stroke="#3b82f6" stroke-width="2" stroke-dasharray="4 4"
                                fill="none" />
                            <circle cx="18" cy="20" r="3" fill="#1a56db" />
                            <circle cx="30" cy="20" r="3" fill="#1a56db" />
                            <line x1="18" y1="20" x2="30" y2="20" stroke="#1a56db" stroke-width="2" />
                        </svg>
                    </div>
                    <span class="text-white">Learn</span>
                </button>
            </div>
            <div class="col-md-4">
                <button class="study-mode-card w-100 p-3 d-flex align-items-center justify-content-center gap-3"
                    type="button" id="testBtn"
                    onclick="if(typeof window.startTest === 'function') { window.startTest(); } else { window.location.href='test.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'; }">
                    <div class="study-mode-icon">
                        <svg width="32" height="32" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="8" y="10" width="24" height="32" rx="2" fill="#1a56db" />
                            <rect x="16" y="6" width="24" height="32" rx="2" fill="#3b82f6" />
                            <line x1="12" y1="18" x2="24" y2="18" stroke="white" stroke-width="1.5" />
                            <line x1="12" y1="22" x2="24" y2="22" stroke="white" stroke-width="1.5" />
                            <line x1="12" y1="26" x2="20" y2="26" stroke="white" stroke-width="1.5" />
                        </svg>
                    </div>
                    <span class="text-white">Test</span>
                </button>
            </div>
            <div class="col-md-4">
                <button class="study-mode-card w-100 p-3 d-flex align-items-center justify-content-center gap-3"
                    type="button"
                    onclick="if(typeof window.startBlocks === 'function') { window.startBlocks(); } else { window.location.href='blocks.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'; }">
                    <div class="study-mode-icon">
                        <svg width="32" height="32" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="6" y="6" width="12" height="12" rx="2" fill="#1a56db" />
                            <rect x="20" y="6" width="12" height="12" rx="2" fill="#3b82f6" />
                            <rect x="34" y="6" width="12" height="12" rx="2" fill="white" />
                            <rect x="6" y="20" width="12" height="12" rx="2" fill="#3b82f6" />
                            <rect x="20" y="20" width="12" height="12" rx="2" fill="#1a56db" />
                            <rect x="34" y="20" width="12" height="12" rx="2" fill="#3b82f6" />
                            <rect x="6" y="34" width="12" height="12" rx="2" fill="#1a56db" />
                            <rect x="20" y="34" width="12" height="12" rx="2" fill="#3b82f6" />
                            <rect x="34" y="34" width="12" height="12" rx="2" fill="#1a56db" />
                        </svg>
                    </div>
                    <span class="text-white">Blocks</span>
                </button>
            </div>
            <div class="col-md-4">
                <button class="study-mode-card w-100 p-3 d-flex align-items-center justify-content-center gap-3"
                    onclick="window.location.href='blast.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'">
                    <div class="study-mode-icon">
                        <svg width="32" height="32" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M24 8L16 16L24 20L32 16L24 8Z" fill="#3b82f6" />
                            <path d="M16 16L16 28L24 32L32 28L32 16L24 20L16 16Z" fill="#1a56db" />
                            <path d="M24 32L24 40L32 36L32 28L24 32Z" fill="#3b82f6" />
                            <circle cx="24" cy="24" r="3" fill="white" />
                        </svg>
                    </div>
                    <span class="text-white">Blast</span>
                </button>
            </div>
            <div class="col-md-4">
                <button class="study-mode-card w-100 p-3 d-flex align-items-center justify-content-center gap-3"
                    onclick="window.location.href='match.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'">
                    <div class="study-mode-icon">
                        <svg width="32" height="32" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="8" y="12" width="20" height="24" rx="3" fill="#1a56db" />
                            <rect x="20" y="8" width="20" height="24" rx="3" fill="#3b82f6" />
                            <line x1="12" y1="20" x2="20" y2="20" stroke="white" stroke-width="1.5" />
                        </svg>
                    </div>
                    <span class="text-white">Match</span>
                </button>
            </div>
        </div>

        <!-- Advertisement Section -->
        <?php
                if (!function_exists('displayAdvertisement')) {
                    require_once '../includes/get_advertisement.php';
                }
                displayAdvertisement('flashcard_view_banner');
                ?>

        <!-- Flashcard Display Area -->
        <div class="flashcard-wrapper" id="flashcardWrapper" style="margin-bottom: 1rem;">
            <div class="flashcard-inner" id="flashcardInner">
                <!-- Front Side (Question) -->
                <div class="flashcard-front card"
                    style="background: #2E3856; border: none; border-radius: 12px; min-height: 400px;">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <button class="btn btn-link text-white text-decoration-none p-0">
                                <i class="bi bi-lightbulb"></i>
                                <span class="ms-2">Get a hint</span>
                            </button>
                            <div class="d-flex gap-2">
                                <button class="btn btn-link text-white p-1" id="editBtn">
                                    <i class="bi bi-pencil fs-5"></i>
                                </button>
                                <button class="btn btn-link text-white p-1">
                                    <i class="bi bi-volume-up fs-5"></i>
                                </button>
                                <button class="btn btn-link text-white p-1">
                                    <i class="bi bi-star fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center text-center">
                            <p class="text-white fs-1 fw-semibold mb-0" id="flashcardContent">
                                <?php echo $first_card_definition ?: 'No definition'; ?></p>
                        </div>
                    </div>
                </div>
                <!-- Back Side (Answer) -->
                <div class="flashcard-back card"
                    style="background: #2E3856; border: none; border-radius: 12px; min-height: 400px;">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <button class="btn btn-link text-white text-decoration-none p-0">
                                <i class="bi bi-lightbulb"></i>
                                <span class="ms-2">Get a hint</span>
                            </button>
                            <div class="d-flex gap-2">
                                <button class="btn btn-link text-white p-1" id="editBtnBack">
                                    <i class="bi bi-pencil fs-5"></i>
                                </button>
                                <button class="btn btn-link text-white p-1">
                                    <i class="bi bi-volume-up fs-5"></i>
                                </button>
                                <button class="btn btn-link text-white p-1">
                                    <i class="bi bi-star fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex-grow-1 d-flex align-items-center justify-content-center text-center">
                            <p class="text-white fs-1 fw-semibold mb-0" id="flashcardAnswer">
                                <?php echo $first_card_term ?: 'No term'; ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Control Bar -->
        <div class="card" style="background: #2E3856; border: none; border-radius: 12px;">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-white">Track progress</span>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="trackProgress" checked
                                style="background-color: #586380; border-color: #586380;">
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn rounded-circle" id="prevCardBtn"
                            style="width: 40px; height: 40px; background: #586380; border: none; color: white;">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <span class="text-white"
                            id="cardCounter"><?php echo count($flashcards) > 0 ? '1 / ' . count($flashcards) : '0 / 0'; ?></span>
                        <button class="btn rounded-circle" id="nextCardBtn"
                            style="width: 40px; height: 40px; background: #586380; border: none; color: white;">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-play-fill fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-shuffle fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-gear fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-fullscreen fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Terms List Section -->
        <div class="terms-list-section mb-4" style="padding-top: 2rem;">
            <!-- Creator Info -->
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="creator-avatar">
                    <img src="/quizyall/assets/website/image/111.f9dd73353feb908.jpg" alt="Profile"
                        style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                </div>
                <div>
                    <div class="text-secondary small mb-1" style="font-size: 0.875rem;">Created by</div>
                    <div class="text-white fw-bold mb-1" style="font-size: 1rem;">M_Hamza80</div>
                    <div class="text-secondary small" style="font-size: 0.875rem;">Created under 1 min ago</div>
                </div>
            </div>

            <!-- Set Title -->
            <h2 class="text-white fw-bold mb-4" id="setTitleDisplay" style="font-size: 1.5rem;">
                <?php echo $set_title; ?></h2>

            <!-- Terms Heading -->
            <h3 class="text-white fw-bold mb-4" id="termsHeading" style="font-size: 1.25rem;">Terms In this set
                (<?php echo $card_count; ?>)</h3>

            <!-- Terms List -->
            <div id="termsList" class="terms-list mb-4">
                <?php if (count($flashcards) > 0): ?>
                <?php foreach ($flashcards as $index => $card): ?>
                <div class="term-card card mb-3" data-card-id="<?php echo $card['id']; ?>"
                    style="background: #2E3856; border: none; border-radius: 8px;">
                    <div class="card-body position-relative" style="padding: 1.25rem 1.5rem;">
                        <div class="d-flex align-items-center" style="padding-right: 110px; min-height: 50px;">
                            <div class="term-answer text-white term-display" data-field="definition"
                                style="flex: 1; font-size: 1rem; text-align: left;">
                                <?php echo htmlspecialchars($card['definition'] ?? 'No definition'); ?></div>
                            <div style="width: 1px; height: 40px; background: #586380; flex-shrink: 0; margin: 0 1rem;">
                            </div>
                            <div class="term-question text-white term-display" data-field="term"
                                style="flex: 1; font-size: 1rem; text-align: left;">
                                <?php echo htmlspecialchars($card['term'] ?? 'No term'); ?></div>
                        </div>

                        <?php if (!empty($card['image'])): ?>
                        <?php 
                                    $image_url = $card['image'];
                                    // If path doesn't start with http or /, prepend the project path
                                    if (!preg_match('/^(https?:\/\/|\/)/', $image_url)) {
                                        $image_url = '/quizyall/' . ltrim($image_url, '/');
                                    }
                                    ?>
                        <div class="term-image-section"
                            style="margin-top: 1rem; border-top: 1px solid #586380; padding-top: 1rem;">
                            <button class="btn btn-link text-white p-0 toggle-image-btn"
                                data-card-id="<?php echo $card['id']; ?>"
                                style="font-size: 0.875rem; text-decoration: none; color: #9ca3af !important; display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.75rem;"
                                onclick="toggleImage(this, event)">
                                <i class="bi bi-chevron-down" id="chevron-<?php echo $card['id']; ?>"></i>
                                <span>Show Image</span>
                            </button>
                            <div class="term-image-container" id="image-container-<?php echo $card['id']; ?>"
                                style="display: none; max-width: 400px; border-radius: 8px; overflow: hidden;">
                                <img src="<?php echo htmlspecialchars($image_url, ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="Flashcard image"
                                    style="width: 100%; height: auto; display: block; border-radius: 8px;"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <div
                                    style="display: none; padding: 1rem; background: #1a1a2e; border: 1px solid #586380; border-radius: 8px; color: #9ca3af; text-align: center; font-size: 0.875rem;">
                                    <i class="bi bi-image"></i> Image not found
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="d-flex gap-2 position-absolute" style="top: 1.25rem; right: 1.5rem;">
                            <button class="btn btn-link text-white p-0"
                                style="font-size: 1.1rem; line-height: 1; opacity: 0.9;"><i
                                    class="bi bi-star"></i></button>
                            <button class="btn btn-link text-white p-0"
                                style="font-size: 1.1rem; line-height: 1; opacity: 0.9;"><i
                                    class="bi bi-volume-up"></i></button>
                            <button class="btn btn-link text-white p-0 edit-flashcard-btn"
                                data-card-id="<?php echo $card['id']; ?>"
                                data-term="<?php echo htmlspecialchars($card['term'] ?? ''); ?>"
                                data-definition="<?php echo htmlspecialchars($card['definition'] ?? ''); ?>"
                                style="font-size: 1.1rem; line-height: 1; opacity: 0.9; color: #3b82f6 !important;"><i
                                    class="bi bi-pencil"></i></button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p style="color: #9ca3af; text-align: center; padding: 2rem;">No flashcards in this set.</p>
                <?php endif; ?>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex gap-2 flex-wrap justify-content-start" style="margin-top: 1.5rem;">
                <button class="btn btn-outline-secondary d-flex align-items-center gap-2" id="addRemoveTermsBtn"
                    style="background: #2E3856; border-color: #586380; color: white;">
                    <i class="bi bi-pencil"></i>
                    <span>Add or remove terms</span>
                </button>
                <button class="btn btn-outline-light" id="hideDefinitionsBtn"
                    style="background: #2E3856; border-color: #586380; color: white;">
                    <span>Hide definitions</span>
                </button>
                <div class="dropdown">
                    <button class="btn btn-primary d-flex align-items-center gap-2 dropdown-toggle"
                        id="reviewActivityBtn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        style="background: #3b82f6; border: none;">
                        <span>Review with an activity</span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="reviewActivityBtn"
                        style="background: #2E3856; border: 1px solid #586380;">
                        <li><a class="dropdown-item text-white"
                                href="learn.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>"
                                style="color: white;">Learn</a></li>
                        <li><a class="dropdown-item text-white"
                                href="test.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>"
                                style="color: white;">Test</a></li>
                        <li><a class="dropdown-item text-white"
                                href="match.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>"
                                style="color: white;">Match</a></li>
                        <li><a class="dropdown-item text-white"
                                href="blocks.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>"
                                style="color: white;">Blocks</a></li>
                    </ul>
                </div>
            </div>

            <!-- Advertisement Section -->
            <?php
                    if (!function_exists('displayAdvertisement')) {
                        require_once '../includes/get_advertisement.php';
                    }
                    displayAdvertisement('flashcard_view_banner_2');
                    ?>
        </div>
    </div>
</main>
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


<!-- Student Pass Modal -->
<div class="student-pass-modal" id="studentPassModal" style="display: none;">
    <div class="student-pass-modal-overlay" onclick="closeStudentPassModal()"></div>
    <div class="student-pass-modal-content">
        <button class="student-pass-modal-close" onclick="closeStudentPassModal()">
            <i class="bi bi-x-lg"></i>
        </button>
        <div class="student-pass-header">
            <div class="d-flex align-items-center gap-2">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" fill="none" />
                    <circle cx="12" cy="12" r="4" fill="currentColor" />
                </svg>
                <h2 class="student-pass-title mb-0">Start a student pass</h2>
                <span class="student-pass-timer">90:00</span>
            </div>
        </div>
        <div class="student-pass-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="student-pass-features mb-4">
                        <div class="student-pass-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>No account required</span>
                        </div>
                        <div class="student-pass-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>No ads</span>
                        </div>
                        <div class="student-pass-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Uninterrupted use of Learn and Test modes</span>
                        </div>
                    </div>
                    <div class="student-pass-instructions">
                        <div class="student-pass-instruction-item">
                            <span class="student-pass-instruction-number">1.</span>
                            <span>Click Activate and share your code with students</span>
                        </div>
                        <div class="student-pass-instruction-item">
                            <span class="student-pass-instruction-number">2.</span>
                            <span>Students go to quizyall.com/join and enter your code</span>
                        </div>
                        <div class="student-pass-instruction-item">
                            <span class="student-pass-instruction-number">3.</span>
                            <span>Students get pass access for 90 minutes</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="student-pass-join-info">
                        <div class="student-pass-join-section mb-4">
                            <div class="student-pass-join-label">Students go to</div>
                            <div class="student-pass-code-box student-pass-url-box">
                                <span>quizyall.com/join</span>
                            </div>
                        </div>
                        <div class="student-pass-join-section">
                            <div class="student-pass-join-label">Students, enter the following code to join</div>
                            <div class="student-pass-code-box" id="studentPassCode">
                                <span>AM - 1ab</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="student-pass-footer">
            <div class="student-pass-beta">
                <span class="student-pass-beta-tag">Beta</span>
                <span class="student-pass-beta-text">The student pass is in the early development stage and is
                    subject to change.</span>
            </div>
            <div class="student-pass-actions">
                <button class="student-pass-btn-cancel" onclick="closeStudentPassModal()">Cancel</button>
                <button class="student-pass-btn-activate" onclick="activateStudentPass()">Activate</button>
            </div>
        </div>
    </div>
</div>

<!-- Pass flashcards data to JavaScript -->
<script>
window.flashcardsData =
    <?php echo json_encode($flashcards, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
window.currentSetId = <?php echo $set_id ? "'$set_id'" : 'null'; ?>;
console.log('PHP passed flashcards:', window.flashcardsData);
console.log('Number of flashcards:', window.flashcardsData ? window.flashcardsData.length : 0);
</script>

<!-- Edit Flashcard Modal -->
<div class="modal fade" id="editFlashcardModal" tabindex="-1" aria-labelledby="editFlashcardModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #2E3856; border: 1px solid #586380; border-radius: 12px;">
            <div class="modal-header" style="border-bottom: 1px solid #586380;">
                <h5 class="modal-title text-white" id="editFlashcardModalLabel">Edit Flashcard</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <form id="editFlashcardForm">
                    <input type="hidden" id="editFlashcardId" name="flashcard_id">
                    <div class="mb-3">
                        <label for="editTerm" class="form-label text-white"
                            style="font-size: 0.875rem; margin-bottom: 0.5rem;">Term</label>
                        <input type="text" class="form-control" id="editTerm" name="term"
                            style="background: #1a1a2e; border: 1px solid #586380; color: white; border-radius: 8px; padding: 0.75rem;"
                            placeholder="Enter term" required>
                    </div>
                    <div class="mb-3">
                        <label for="editDefinition" class="form-label text-white"
                            style="font-size: 0.875rem; margin-bottom: 0.5rem;">Definition</label>
                        <textarea class="form-control" id="editDefinition" name="definition" rows="4"
                            style="background: #1a1a2e; border: 1px solid #586380; color: white; border-radius: 8px; padding: 0.75rem; resize: vertical;"
                            placeholder="Enter definition" required></textarea>
                    </div>
                    <div id="editFlashcardMessage"
                        style="display: none; margin-top: 1rem; padding: 0.75rem; border-radius: 8px;"></div>
                </form>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #586380;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                    style="background: #586380; border: none; color: white;">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveFlashcardBtn"
                    style="background: #3b82f6; border: none; color: white;">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<?php include "../layouts/script.php"; ?>

<!-- Report Content Modal -->
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #2E3856; border: 1px solid #586380; border-radius: 12px;">
            <div class="modal-header" style="border-bottom: 1px solid #586380;">
                <h5 class="modal-title text-white" id="reportModalLabel">Report Content</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem;">
                <form id="reportForm">
                    <input type="hidden" id="reportContentType" name="content_type" value="flashcard_set">
                    <input type="hidden" id="reportContentId" name="content_id"
                        value="<?php echo $set_id ? $set_id : ''; ?>">

                    <div class="mb-3">
                        <label class="form-label text-white mb-2" style="font-size: 0.875rem; font-weight: 600;">What's
                            the issue?</label>
                        <select class="form-select" id="reportReason" name="reason" required
                            style="background: #1a1a2e; border: 1px solid #586380; color: white; border-radius: 8px; padding: 0.75rem;">
                            <option value="">Select a reason</option>
                            <option value="Inappropriate content">Inappropriate content</option>
                            <option value="Copyright violation">Copyright violation</option>
                            <option value="Spam">Spam</option>
                            <option value="Misinformation">Misinformation</option>
                            <option value="Harassment">Harassment</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white mb-2"
                            style="font-size: 0.875rem; font-weight: 600;">Additional details (optional)</label>
                        <textarea class="form-control" id="reportDescription" name="description" rows="4"
                            style="background: #1a1a2e; border: 1px solid #586380; color: white; border-radius: 8px; padding: 0.75rem; resize: vertical;"
                            placeholder="Please provide any additional information that might help us understand the issue..."></textarea>
                    </div>

                    <div id="reportMessage"
                        style="display: none; margin-top: 1rem; padding: 0.75rem; border-radius: 8px;"></div>
                </form>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #586380;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                    style="background: #586380; border: none; color: white;">Cancel</button>
                <button type="button" class="btn btn-primary" id="submitReportBtn"
                    style="background: #ef4444; border: none; color: white;" onclick="submitReport()">
                    <i class="bi bi-flag"></i> Submit Report
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Show report modal
function showReportModal() {
    const modal = new bootstrap.Modal(document.getElementById('reportModal'));
    modal.show();

    // Reset form
    document.getElementById('reportForm').reset();
    document.getElementById('reportMessage').style.display = 'none';
    document.getElementById('reportContentId').value = <?php echo $set_id ? $set_id : 'null'; ?>;
    document.getElementById('reportContentType').value = 'flashcard_set';
}

// Submit report
async function submitReport() {
    const form = document.getElementById('reportForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('submitReportBtn');
    const messageDiv = document.getElementById('reportMessage');
    const originalText = submitBtn.innerHTML;

    // Validate
    const reason = formData.get('reason');
    if (!reason) {
        messageDiv.className = 'alert alert-warning';
        messageDiv.textContent = 'Please select a reason for reporting.';
        messageDiv.style.display = 'block';
        return;
    }

    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...';
    messageDiv.style.display = 'none';

    try {
        const response = await fetch('/quizyall/backend/reports/create_report.php', {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            messageDiv.className = 'alert alert-success';
            messageDiv.textContent = data.message;
            messageDiv.style.display = 'block';

            // Close modal after short delay
            setTimeout(() => {
                const modalInstance = bootstrap.Modal.getInstance(document.getElementById('reportModal'));
                if (modalInstance) {
                    modalInstance.hide();
                }
            }, 2000);
        } else {
            messageDiv.className = 'alert alert-danger';
            messageDiv.textContent = data.message || 'Failed to submit report. Please try again.';
            messageDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Error submitting report:', error);
        messageDiv.className = 'alert alert-danger';
        messageDiv.textContent = 'An error occurred. Please try again.';
        messageDiv.style.display = 'block';
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

// Reset form when modal is hidden
document.getElementById('reportModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('reportForm').reset();
    document.getElementById('reportMessage').style.display = 'none';
    const submitBtn = document.getElementById('submitReportBtn');
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="bi bi-flag"></i> Submit Report';
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = new bootstrap.Modal(document.getElementById('editFlashcardModal'));
    const editForm = document.getElementById('editFlashcardForm');
    const saveBtn = document.getElementById('saveFlashcardBtn');
    const messageDiv = document.getElementById('editFlashcardMessage');

    // Handle edit button clicks
    document.querySelectorAll('.edit-flashcard-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const cardId = this.getAttribute('data-card-id');
            const term = this.getAttribute('data-term');
            const definition = this.getAttribute('data-definition');

            // Populate form
            document.getElementById('editFlashcardId').value = cardId;
            document.getElementById('editTerm').value = term;
            document.getElementById('editDefinition').value = definition;
            messageDiv.style.display = 'none';

            // Show modal
            editModal.show();
        });
    });

    // Handle form submission
    saveBtn.addEventListener('click', async function() {
        const formData = new FormData(editForm);
        const originalText = saveBtn.innerHTML;

        // Disable button and show loading
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Saving...';
        messageDiv.style.display = 'none';

        try {
            const response = await fetch('/quizyall/backend/flashcards/update_flashcard.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                messageDiv.className = 'alert alert-success';
                messageDiv.textContent = data.message;
                messageDiv.style.display = 'block';

                // Update the card in the DOM
                const cardId = formData.get('flashcard_id');
                const termCard = document.querySelector(`.term-card[data-card-id="${cardId}"]`);
                if (termCard) {
                    const termDisplay = termCard.querySelector('.term-question.term-display');
                    const definitionDisplay = termCard.querySelector('.term-answer.term-display');
                    const editBtn = termCard.querySelector('.edit-flashcard-btn');

                    if (termDisplay) {
                        termDisplay.textContent = formData.get('term') || 'No term';
                    }
                    if (definitionDisplay) {
                        definitionDisplay.textContent = formData.get('definition') ||
                            'No definition';
                    }
                    if (editBtn) {
                        editBtn.setAttribute('data-term', formData.get('term'));
                        editBtn.setAttribute('data-definition', formData.get('definition'));
                    }
                }

                // Update flashcardsData
                if (window.flashcardsData) {
                    const cardIndex = window.flashcardsData.findIndex(c => c.id == cardId);
                    if (cardIndex !== -1) {
                        window.flashcardsData[cardIndex].term = formData.get('term');
                        window.flashcardsData[cardIndex].definition = formData.get('definition');
                    }
                }

                // Close modal after short delay
                setTimeout(() => {
                    editModal.hide();
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                }, 1000);
            } else {
                messageDiv.className = 'alert alert-danger';
                messageDiv.textContent = data.message || 'Failed to update flashcard';
                messageDiv.style.display = 'block';
                saveBtn.disabled = false;
                saveBtn.innerHTML = originalText;
            }
        } catch (error) {
            console.error('Error:', error);
            messageDiv.className = 'alert alert-danger';
            messageDiv.textContent = 'An error occurred. Please try again.';
            messageDiv.style.display = 'block';
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
        }
    });

    // Reset form when modal is hidden
    document.getElementById('editFlashcardModal').addEventListener('hidden.bs.modal', function() {
        editForm.reset();
        messageDiv.style.display = 'none';
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="bi bi-check-lg"></i> Save Changes';
    });

    // Add/Remove Terms Button
    const addRemoveTermsBtn = document.getElementById('addRemoveTermsBtn');
    if (addRemoveTermsBtn) {
        addRemoveTermsBtn.addEventListener('click', function() {
            const addRemoveModal = new bootstrap.Modal(document.getElementById('addRemoveTermsModal'));
            addRemoveModal.show();
        });
    }

    // Hide Definitions Button - update to work with current structure
    const hideDefinitionsBtn = document.getElementById('hideDefinitionsBtn');
    if (hideDefinitionsBtn) {
        let hideDefs = false;
        hideDefinitionsBtn.addEventListener('click', function() {
            hideDefs = !hideDefs;
            // Hide/show definitions in term cards
            document.querySelectorAll('.term-answer.term-display').forEach(el => {
                el.style.display = hideDefs ? 'none' : 'block';
            });
            hideDefinitionsBtn.querySelector('span').textContent = hideDefs ? 'Show definitions' :
                'Hide definitions';
        });
    }
});

// Toggle image display
function toggleImage(btn, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }

    const cardId = btn.getAttribute('data-card-id');
    const imageContainer = document.getElementById('image-container-' + cardId);
    const chevron = document.getElementById('chevron-' + cardId);
    const span = btn.querySelector('span');

    if (imageContainer && chevron && span) {
        if (imageContainer.style.display === 'none' || !imageContainer.style.display) {
            imageContainer.style.display = 'block';
            chevron.classList.remove('bi-chevron-down');
            chevron.classList.add('bi-chevron-up');
            span.textContent = 'Hide Image';
        } else {
            imageContainer.style.display = 'none';
            chevron.classList.remove('bi-chevron-up');
            chevron.classList.add('bi-chevron-down');
            span.textContent = 'Show Image';
        }
    }
}
</script>

<!-- Add/Remove Terms Modal -->
<div class="modal fade" id="addRemoveTermsModal" tabindex="-1" aria-labelledby="addRemoveTermsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="background: #2E3856; border: 1px solid #586380; border-radius: 12px;">
            <div class="modal-header" style="border-bottom: 1px solid #586380;">
                <h5 class="modal-title text-white" id="addRemoveTermsModalLabel">Add or Remove Terms</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 1.5rem; max-height: 70vh; overflow-y: auto;">
                <div id="addRemoveTermsMessage"
                    style="display: none; margin-bottom: 1rem; padding: 0.75rem; border-radius: 8px;"></div>

                <!-- Add New Term Section -->
                <div class="mb-4" style="border-bottom: 1px solid #586380; padding-bottom: 1.5rem;">
                    <h6 class="text-white mb-3" style="font-size: 1rem; font-weight: 600;">Add New Term</h6>
                    <form id="addTermForm">
                        <input type="hidden" name="set_id" value="<?php echo $set_id; ?>">
                        <div class="mb-3">
                            <label for="newTerm" class="form-label text-white"
                                style="font-size: 0.875rem; margin-bottom: 0.5rem;">Term</label>
                            <input type="text" class="form-control" id="newTerm" name="term"
                                style="background: #1a1a2e; border: 1px solid #586380; color: white; border-radius: 8px; padding: 0.75rem;"
                                placeholder="Enter term" required>
                        </div>
                        <div class="mb-3">
                            <label for="newDefinition" class="form-label text-white"
                                style="font-size: 0.875rem; margin-bottom: 0.5rem;">Definition</label>
                            <textarea class="form-control" id="newDefinition" name="definition" rows="3"
                                style="background: #1a1a2e; border: 1px solid #586380; color: white; border-radius: 8px; padding: 0.75rem; resize: vertical;"
                                placeholder="Enter definition" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" id="addTermBtn"
                            style="background: #3b82f6; border: none; color: white;">
                            <i class="bi bi-plus-lg"></i> Add Term
                        </button>
                    </form>
                </div>

                <!-- Existing Terms Section -->
                <div>
                    <h6 class="text-white mb-3" style="font-size: 1rem; font-weight: 600;">Existing Terms
                        (<?php echo count($flashcards); ?>)</h6>
                    <div id="existingTermsList">
                        <?php if (count($flashcards) > 0): ?>
                        <?php foreach ($flashcards as $index => $card): ?>
                        <div class="existing-term-item mb-3" data-card-id="<?php echo $card['id']; ?>"
                            style="background: #1a1a2e; border: 1px solid #586380; border-radius: 8px; padding: 1rem;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div style="flex: 1;">
                                    <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.25rem;">Term
                                        <?php echo $index + 1; ?></div>
                                    <div style="color: #ffffff; font-weight: 600; margin-bottom: 0.5rem;">
                                        <?php echo htmlspecialchars($card['term'] ?? 'No term'); ?></div>
                                    <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.25rem;">Definition
                                    </div>
                                    <div style="color: #ffffff; font-size: 0.875rem;">
                                        <?php echo htmlspecialchars($card['definition'] ?? 'No definition'); ?></div>
                                </div>
                                <button class="btn btn-link text-danger p-0 delete-term-btn"
                                    data-card-id="<?php echo $card['id']; ?>"
                                    style="font-size: 1.1rem; text-decoration: none; margin-left: 1rem;"
                                    title="Delete this term">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <p style="color: #9ca3af; text-align: center; padding: 1rem;">No terms in this set.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="border-top: 1px solid #586380;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                    style="background: #586380; border: none; color: white;">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
// Add/Remove Terms Modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const addTermForm = document.getElementById('addTermForm');
    const addTermBtn = document.getElementById('addTermBtn');
    const messageDiv = document.getElementById('addRemoveTermsMessage');

    // Handle add term form submission
    if (addTermForm && addTermBtn) {
        addTermForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(addTermForm);
            const originalText = addTermBtn.innerHTML;

            // Disable button and show loading
            addTermBtn.disabled = true;
            addTermBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Adding...';
            if (messageDiv) messageDiv.style.display = 'none';

            try {
                const response = await fetch('/quizyall/backend/flashcards/add_flashcard.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    if (messageDiv) {
                        messageDiv.className = 'alert alert-success';
                        messageDiv.textContent = data.message;
                        messageDiv.style.display = 'block';
                    }

                    // Clear form
                    addTermForm.reset();

                    // Reload page after short delay to show new term
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    if (messageDiv) {
                        messageDiv.className = 'alert alert-danger';
                        messageDiv.textContent = data.message || 'Failed to add term';
                        messageDiv.style.display = 'block';
                    }
                    addTermBtn.disabled = false;
                    addTermBtn.innerHTML = originalText;
                }
            } catch (error) {
                console.error('Error:', error);
                if (messageDiv) {
                    messageDiv.className = 'alert alert-danger';
                    messageDiv.textContent = 'An error occurred. Please try again.';
                    messageDiv.style.display = 'block';
                }
                addTermBtn.disabled = false;
                addTermBtn.innerHTML = originalText;
            }
        });
    }

    // Handle delete term buttons
    function attachDeleteHandlers() {
        document.querySelectorAll('.delete-term-btn').forEach(btn => {
            // Remove old listener if exists
            const newBtn = btn.cloneNode(true);
            btn.parentNode.replaceChild(newBtn, btn);

            newBtn.addEventListener('click', async function(e) {
                e.preventDefault();
                e.stopPropagation();

                const cardId = this.getAttribute('data-card-id');

                if (!confirm('Are you sure you want to delete this term?')) {
                    return;
                }

                try {
                    const formData = new FormData();
                    formData.append('flashcard_id', cardId);

                    const response = await fetch(
                        '/quizyall/backend/flashcards/delete_flashcard.php', {
                            method: 'POST',
                            body: formData
                        });

                    const data = await response.json();

                    if (data.success) {
                        // Remove the term from the list
                        const termItem = document.querySelector(
                            `.existing-term-item[data-card-id="${cardId}"]`);
                        if (termItem) {
                            termItem.remove();
                        }

                        // Show success message
                        if (messageDiv) {
                            messageDiv.className = 'alert alert-success';
                            messageDiv.textContent = data.message;
                            messageDiv.style.display = 'block';
                        }

                        // Reload page after short delay to update the main view
                        setTimeout(() => {
                            window.location.reload();
                        }, 1000);
                    } else {
                        if (messageDiv) {
                            messageDiv.className = 'alert alert-danger';
                            messageDiv.textContent = data.message ||
                                'Failed to delete term';
                            messageDiv.style.display = 'block';
                        }
                    }
                } catch (error) {
                    console.error('Error:', error);
                    if (messageDiv) {
                        messageDiv.className = 'alert alert-danger';
                        messageDiv.textContent = 'An error occurred. Please try again.';
                        messageDiv.style.display = 'block';
                    }
                }
            });
        });
    }

    // Attach handlers when modal is shown
    const addRemoveModalEl = document.getElementById('addRemoveTermsModal');
    if (addRemoveModalEl) {
        addRemoveModalEl.addEventListener('shown.bs.modal', function() {
            attachDeleteHandlers();
        });
    }

    // Also attach on page load
    attachDeleteHandlers();
});

// Favorite functionality
let isFavorite = false;

// Check favorite status on page load
document.addEventListener('DOMContentLoaded', async function() {
    if (window.currentSetId) {
        await checkFavoriteStatus();
    }
});

async function checkFavoriteStatus() {
    if (!window.currentSetId) return;

    try {
        const response = await fetch(`/quizyall/backend/favorites/check_favorite.php?set_id=${window.currentSetId}`);
        const data = await response.json();

        if (data.success) {
            isFavorite = data.is_favorite;
            updateFavoriteButton();
        }
    } catch (error) {
        console.error('Error checking favorite status:', error);
    }
}

function updateFavoriteButton() {
    const btn = document.getElementById('saveFavoriteBtn');
    const icon = document.getElementById('saveFavoriteIcon');
    const text = document.getElementById('saveFavoriteText');

    if (!btn || !icon || !text) return;

    if (isFavorite) {
        btn.classList.remove('btn-outline-secondary');
        btn.classList.add('btn-primary');
        icon.classList.remove('bi-bookmark');
        icon.classList.add('bi-bookmark-fill');
        text.textContent = 'Saved';
    } else {
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-outline-secondary');
        icon.classList.remove('bi-bookmark-fill');
        icon.classList.add('bi-bookmark');
        text.textContent = 'Save';
    }
}

async function toggleFavorite() {
    if (!window.currentSetId) {
        alert('Set ID not found');
        return;
    }

    const btn = document.getElementById('saveFavoriteBtn');
    const originalHTML = btn.innerHTML;

    // Disable button and show loading
    btn.disabled = true;
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> <span>Loading...</span>';

    try {
        const formData = new FormData();
        formData.append('set_id', window.currentSetId);

        const endpoint = isFavorite ? '/quizyall/backend/favorites/remove_favorite.php' :
            '/quizyall/backend/favorites/add_favorite.php';
        const response = await fetch(endpoint, {
            method: 'POST',
            body: formData
        });

        const data = await response.json();

        if (data.success) {
            isFavorite = !isFavorite;
            updateFavoriteButton();
            // Refresh the page after a short delay to show updated state
            setTimeout(() => {
                window.location.reload();
            }, 500);
        } else {
            alert(data.message || 'Failed to update favorite status');
            btn.disabled = false;
            btn.innerHTML = originalHTML;
        }
    } catch (error) {
        console.error('Error toggling favorite:', error);
        alert('An error occurred. Please try again.');
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    }
}
</script>