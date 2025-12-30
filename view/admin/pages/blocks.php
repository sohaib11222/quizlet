
<?php 
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
requireStudent();

// Get set_id from URL
$set_id = isset($_GET['set_id']) ? intval($_GET['set_id']) : null;
$user_id = getUserId();

// Initialize variables
$flashcards = [];
$setTitle = 'Untitled';

// Fetch flashcards from database if set_id is provided
if ($set_id) {
    // Get flashcard set info - allow viewing approved sets from other users too
    // Check if status column exists
    $check_status = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = mysqli_num_rows($status_result) > 0;
    
    // Build WHERE clause - students can see approved sets or their own sets
    $user_role = getUserRole();
    if ($has_status && $user_role === 'student') {
        $sql_set = "SELECT * FROM flashcard_sets WHERE id = '$set_id' AND (status = 'approved' OR user_id = '$user_id')";
    } else {
        $sql_set = "SELECT * FROM flashcard_sets WHERE id = '$set_id'";
    }
    
    $result_set = mysqli_query($conn, $sql_set);
    
    if ($result_set && mysqli_num_rows($result_set) > 0) {
        $set = mysqli_fetch_assoc($result_set);
        $setTitle = htmlspecialchars($set['title'] ?? 'Untitled', ENT_QUOTES, 'UTF-8');
        
        // Get all flashcards for this set
        // Check if card_order column exists
        $check_order = "SHOW COLUMNS FROM flashcards LIKE 'card_order'";
        $result_check = mysqli_query($conn, $check_order);
        $has_card_order = ($result_check && mysqli_num_rows($result_check) > 0);
        
        $order_by = $has_card_order ? "ORDER BY card_order ASC" : "ORDER BY id ASC";
        $sql_cards = "SELECT id, term, definition FROM flashcards WHERE set_id = '$set_id' $order_by";
        $result_cards = mysqli_query($conn, $sql_cards);
        
        if ($result_cards) {
            while ($card = mysqli_fetch_assoc($result_cards)) {
                $flashcards[] = [
                    'id' => $card['id'],
                    'term' => trim($card['term']),
                    'definition' => trim($card['definition'])
                ];
            }
        }
    }
}

include "../layouts/head.php"; 
?>

<body class="dashboard-body">
    <!-- Blocks Header -->
    <header class="blocks-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="blocks-logo-small">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <rect x="2" y="2" width="8" height="8" rx="2" fill="white" />
                                <rect x="12" y="2" width="8" height="8" rx="2" fill="#3b82f6" />
                                <rect x="22" y="2" width="8" height="8" rx="2" fill="#3b82f6" />
                                <rect x="2" y="12" width="8" height="8" rx="2" fill="#1a56db" />
                                <rect x="12" y="12" width="8" height="8" rx="2" fill="#1a56db" />
                                <rect x="22" y="12" width="8" height="8" rx="2" fill="#1a56db" />
                                <rect x="2" y="22" width="8" height="8" rx="2" fill="#1a56db" />
                                <rect x="12" y="22" width="8" height="8" rx="2" fill="#1a56db" />
                                <rect x="22" y="22" width="8" height="8" rx="2" fill="#1a56db" />
                            </svg>
                        </div>
                        <div class="dropdown">
                            <button class="mode-dropdown-btn" type="button"
                                id="blocksModeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="6" y="6" width="12" height="12" rx="2" fill="#3b82f6" />
                                    <rect x="20" y="6" width="12" height="12" rx="2" fill="#3b82f6" />
                                    <rect x="34" y="6" width="8" height="12" rx="2" fill="#60a5fa" />
                                    <rect x="6" y="20" width="12" height="12" rx="2" fill="#3b82f6" />
                                    <rect x="20" y="20" width="12" height="12" rx="2" fill="#3b82f6" />
                                    <rect x="34" y="20" width="8" height="12" rx="2" fill="#3b82f6" />
                                    <rect x="6" y="34" width="12" height="8" rx="2" fill="#3b82f6" />
                                    <rect x="20" y="34" width="12" height="8" rx="2" fill="#3b82f6" />
                                    <rect x="34" y="34" width="8" height="8" rx="2" fill="#3b82f6" />
                                </svg>
                                <span>Blocks</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <ul class="mode-dropdown-menu dropdown-menu" aria-labelledby="blocksModeDropdown">
                                <li><a class="mode-dropdown-item dropdown-item" href="flashcard-view.php">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                        <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                                    </svg>
                                    <span>Flashcards</span>
                                </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="learn.php">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="24" cy="24" r="18" stroke="#3b82f6" stroke-width="2" fill="none" stroke-dasharray="3 3" />
                                        <circle cx="18" cy="24" r="2" fill="#3b82f6" />
                                        <circle cx="30" cy="24" r="2" fill="#3b82f6" />
                                        <line x1="18" y1="24" x2="24" y2="18" stroke="#3b82f6" stroke-width="2" />
                                        <line x1="24" y1="18" x2="30" y2="24" stroke="#3b82f6" stroke-width="2" />
                                    </svg>
                                    <span>Learn</span>
                                </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="test.php">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="8" y="8" width="28" height="36" rx="2" fill="#3b82f6" />
                                        <rect x="12" y="14" width="20" height="4" rx="1" fill="#60a5fa" />
                                        <rect x="12" y="22" width="20" height="4" rx="1" fill="#60a5fa" />
                                        <rect x="12" y="30" width="16" height="4" rx="1" fill="#60a5fa" />
                                    </svg>
                                    <span>Test</span>
                                </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="blocks.php">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="6" y="6" width="12" height="12" rx="2" fill="#3b82f6" />
                                        <rect x="20" y="6" width="12" height="12" rx="2" fill="#3b82f6" />
                                        <rect x="34" y="6" width="8" height="12" rx="2" fill="#60a5fa" />
                                        <rect x="6" y="20" width="12" height="12" rx="2" fill="#3b82f6" />
                                        <rect x="20" y="20" width="12" height="12" rx="2" fill="#3b82f6" />
                                        <rect x="34" y="20" width="8" height="12" rx="2" fill="#3b82f6" />
                                        <rect x="6" y="34" width="12" height="8" rx="2" fill="#3b82f6" />
                                        <rect x="20" y="34" width="12" height="8" rx="2" fill="#3b82f6" />
                                        <rect x="34" y="34" width="8" height="8" rx="2" fill="#3b82f6" />
                                    </svg>
                                    <span>Blocks</span>
                                </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="blast.php">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M24 6 L28 16 L38 18 L30 26 L32 36 L24 32 L16 36 L18 26 L10 18 L20 16 Z" fill="#3b82f6" />
                                        <circle cx="24" cy="20" r="3" fill="#60a5fa" />
                                    </svg>
                                    <span>Blast</span>
                                </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="match.php">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                        <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                                        <line x1="12" y1="20" x2="20" y2="20" stroke="white" stroke-width="1.5" />
                                    </svg>
                                    <span>Match</span>
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="dashboard.php">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 24 L24 8 L42 24" stroke="#3b82f6" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M8 24 L8 38 C8 40.2091 9.79086 42 12 42 L18 42 C20.2091 42 22 40.2091 22 38 L22 30 C22 27.7909 23.7909 26 26 26 L30 26 C32.2091 26 34 27.7909 34 30 L34 38 C34 40.2091 35.7909 42 38 42 L40 42 C42.2091 42 44 40.2091 44 38 L44 24" stroke="#3b82f6" stroke-width="2.5" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <span>Home</span>
                                </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center">
                        <p class="blocks-set-title mb-0" id="blocksSetTitle"><?php echo $setTitle; ?></p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-gear fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1" onclick="window.location.href='flashcard-view.php'">
                            <i class="bi bi-x-lg fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="blocks-main">
        <div class="blocks-content">
            <!-- Blocks Icon -->
            <div class="blocks-icon-large">
                <svg width="120" height="120" viewBox="0 0 32 32" fill="none">
                    <rect x="2" y="2" width="8" height="8" rx="2" fill="white" />
                    <rect x="12" y="2" width="8" height="8" rx="2" fill="#3b82f6" />
                    <rect x="22" y="2" width="8" height="8" rx="2" fill="#3b82f6" />
                    <rect x="2" y="12" width="8" height="8" rx="2" fill="#1a56db" />
                    <rect x="12" y="12" width="8" height="8" rx="2" fill="#1a56db" />
                    <rect x="22" y="12" width="8" height="8" rx="2" fill="#1a56db" />
                    <rect x="2" y="22" width="8" height="8" rx="2" fill="#1a56db" />
                    <rect x="12" y="22" width="8" height="8" rx="2" fill="#1a56db" />
                    <rect x="22" y="22" width="8" height="8" rx="2" fill="#1a56db" />
                </svg>
            </div>

            <!-- Title -->
            <h1 class="blocks-title">Play a game of Blocks</h1>

            <!-- Description -->
            <p class="blocks-description">
                Provide correct answers to earn block pieces. Fill the grid and earn points by completing vertical or horizontal lines.
            </p>

            <!-- Action Buttons -->
            <div class="blocks-buttons">
                <button class="btn-blocks-options" type="button" id="blocksOptionsButton">
                    <i class="bi bi-gear"></i>
                    <span>Options</span>
                </button>
                <button class="btn-blocks-play" type="button" id="blocksPlayButton">
                    <span>Play</span>
                </button>
                <button class="btn-blocks-how" type="button" id="blocksHowToPlayButton">
                    <i class="bi bi-question-circle"></i>
                    <span>How to play</span>
                </button>
            </div>
        </div>

        <!-- Game Interface -->
        <div class="blocks-game" id="blocksGame" style="display: none;">
            <!-- Score Indicators -->
            <div class="blocks-game-scores">
                <div class="blocks-score">
                    <span class="blocks-score-label">Score</span>
                    <span class="blocks-score-value" id="currentScore">0</span>
                </div>
                <div class="blocks-high-score">
                    <i class="bi bi-trophy-fill" style="color: #fbbf24;"></i>
                    <span class="blocks-score-value" id="highScore">0</span>
                </div>
            </div>

            <!-- Game Content -->
            <div class="blocks-game-content">
                <!-- Blocks Preview Panel (Left) -->
                <div class="blocks-preview-panel" id="blocksPreviewPanel">
                    <div class="blocks-preview-title">Place these blocks</div>
                    <div class="blocks-preview-blocks" id="blocksPreview">
                        <!-- Blocks will be dynamically generated -->
                    </div>
                    <div class="blocks-placed-count" id="blocksPlacedCount">0 / 3 blocks placed</div>
                </div>

                <!-- Question Panel (Left) - Hidden initially -->
                <div class="blocks-question-panel" id="blocksQuestionPanel" style="display: none;">
                    <div class="blocks-question-text" id="blocksQuestion">question 1</div>
                    <div class="blocks-answer-input-wrapper">
                        <input type="text" class="blocks-answer-input" id="blocksAnswerInput" 
                            placeholder="Type your answer" autocomplete="off">
                        <button class="blocks-input-icon">
                            <i class="bi bi-keyboard"></i>
                        </button>
                    </div>
                    <button class="blocks-submit-btn" onclick="checkAnswer()">Submit</button>
                </div>

                <!-- Game Grid (Right) -->
                <div class="blocks-grid-container">
                    <div class="blocks-grid" id="blocksGrid">
                        <?php for ($i = 0; $i < 64; $i++): ?>
                            <div class="blocks-grid-cell" data-index="<?php echo $i; ?>"></div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Screen -->
        <div class="blocks-results-screen" id="blocksResultsScreen" style="display: none;">
            <div class="blocks-results-content">
                <div class="blocks-results-header">
                    <div class="blocks-results-icon">🎉</div>
                    <h2 class="blocks-results-title">Congratulations!</h2>
                    <p class="blocks-results-subtitle">You've completed all flashcards</p>
                </div>
                
                <div class="blocks-results-stats">
                    <div class="blocks-stat-card">
                        <div class="blocks-stat-label">Final Score</div>
                        <div class="blocks-stat-value" id="blocksFinalScore">0</div>
                    </div>
                    <div class="blocks-stat-card">
                        <div class="blocks-stat-label">High Score</div>
                        <div class="blocks-stat-value" id="blocksFinalHighScore">0</div>
                    </div>
                    <div class="blocks-stat-card">
                        <div class="blocks-stat-label">Flashcards Completed</div>
                        <div class="blocks-stat-value" id="blocksCompletedCount">0</div>
                    </div>
                </div>

                <div class="blocks-results-buttons">
                    <button class="btn-blocks-play-again" onclick="restartBlocksGame()">
                        <i class="bi bi-arrow-clockwise"></i>
                        <span>Play Again</span>
                    </button>
                    <button class="btn-blocks-back" onclick="window.location.href='flashcard-view.php?set_id=<?php echo $set_id; ?>'">
                        <i class="bi bi-arrow-left"></i>
                        <span>Back to Flashcards</span>
                    </button>
                </div>
            </div>
        </div>
    </main>

    <!-- Options Modal -->
    <div class="blocks-modal-overlay" id="blocksOptionsModal" style="display: none;" onclick="closeOptionsModal(event)">
        <div class="blocks-options-modal-content" onclick="event.stopPropagation()">
            <div class="blocks-options-modal-header">
                <h2 class="blocks-options-modal-title">Options</h2>
                <button class="blocks-options-modal-close" onclick="window.closeBlocksOptions()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="blocks-options-modal-body">
                <!-- Study starred terms only -->
                <div class="blocks-option-item">
                    <div class="blocks-option-label">Study starred terms only</div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="studyStarredOnly" 
                            style="background-color: #586380; border-color: #586380;">
                    </div>
                </div>

                <div class="blocks-option-divider"></div>

                <!-- Question format section -->
                <div class="blocks-option-section">
                    <div class="blocks-option-section-header" onclick="toggleQuestionFormat()">
                        <span class="blocks-option-section-title">Question format</span>
                        <span class="blocks-option-section-toggle">
                            <span id="questionFormatToggleText">Hide</span>
                            <i class="bi bi-chevron-up" id="questionFormatToggleIcon"></i>
                        </span>
                    </div>
                    <div class="blocks-option-section-content" id="questionFormatContent">
                        <div class="blocks-option-item blocks-option-item-indented">
                            <div class="blocks-option-label">Answer with Term</div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="answerWithTerm" checked
                                    style="background-color: #3b82f6; border-color: #3b82f6;">
                            </div>
                        </div>
                        <div class="blocks-option-item blocks-option-item-indented">
                            <div class="blocks-option-label">Answer with Definition</div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="answerWithDefinition" checked
                                    style="background-color: #3b82f6; border-color: #3b82f6;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="blocks-option-divider"></div>

                <!-- Privacy Policy link -->
                <div class="blocks-option-item">
                    <a href="#" class="blocks-privacy-link">Privacy Policy</a>
                </div>
            </div>
        </div>
    </div>

    <!-- How to Play Modal -->
    <div class="blocks-modal-overlay" id="blocksModal" style="display: none;" onclick="closeModal(event)">
        <div class="blocks-modal-content" onclick="event.stopPropagation()">
            <div class="blocks-modal-header">
                <h2 class="blocks-modal-title">How to play Blocks</h2>
                <button class="blocks-modal-close" onclick="window.closeBlocksHowToPlay()">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="blocks-modal-body">
                <p class="blocks-modal-text">
                    Blocks is a relaxing puzzle game that helps you study while you play. Place 3 pieces on the grid, then answer a question correctly to earn three more. Earn points when you form complete rows or columns with your pieces. Try to beat your high score!
                </p>

                <div class="blocks-modal-section">
                    <p class="blocks-modal-text">
                        Select your puzzle pieces and drag them anywhere on the grid.
                    </p>
                    <div class="blocks-modal-image">
                        <img src="/quizyall/assets/admin/images/blocks1.63f10d97.png" alt="Blocks placement example">
                    </div>
                </div>

                <div class="blocks-modal-section">
                    <p class="blocks-modal-text">
                        When the pieces complete a row or column, the row or column is cleared and you earn points.
                    </p>
                    <div class="blocks-modal-image">
                        <img src="/quizyall/assets/admin/images/blocks2.5b1b40b6.png" alt="Row/Column clearing">
                    </div>
                </div>

                <div class="blocks-modal-section">
                    <p class="blocks-modal-text">
                        After you place all three pieces, you'll be shown a question from your study material. Type the correct answer to earn three more puzzle pieces.
                    </p>
                    <div class="blocks-modal-image">
                        <img src="/quizyall/assets/admin/images/blocks3.fc7ddf4b.png" alt="Question example">
                    </div>
                </div>

                <div class="blocks-modal-section">
                    <p class="blocks-modal-text">
                        Select the refresh icon if you'd like to try a different question. If you answer incorrectly, you'll have three tries to answer before the answer is shown and you'll move on to the next question.
                    </p>
                    <div class="blocks-modal-image">
                        <img src="/quizyall/assets/admin/images/blocks4.cc7b763f.png" alt="Question with answer">
                    </div>
                </div>

                <div class="blocks-modal-section">
                    <p class="blocks-modal-text">
                        Keep playing until you run out of moves and see if you can beat your top score.
                    </p>
                    <div class="blocks-modal-image">
                        <img src="/quizyall/assets/admin/images/blocks5.6664fdae.png" alt="Game board">
                    </div>
                </div>
            </div>
            <div class="blocks-modal-footer">
                <button class="blocks-modal-ok-btn" onclick="window.closeBlocksHowToPlay()">OK</button>
            </div>
        </div>
    </div>

    <!-- Pass PHP data to JavaScript -->
    <script>
        // Pass flashcards data to JavaScript
        window.blocksFlashcards = <?php echo json_encode($flashcards, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        window.blocksSetTitle = <?php echo json_encode($setTitle); ?>;
        window.blocksSetId = <?php echo $set_id ? $set_id : 'null'; ?>;
        
        console.log('PHP Blocks Data loaded:', {
            flashcards: window.blocksFlashcards,
            setTitle: window.blocksSetTitle,
            set_id: window.blocksSetId
        });
    </script>
<style>/* GRID CELL BASE */
.blocks-preview-block {
    position: relative;
    width: auto;
    min-width: 110px;
    min-height: 110px;
    margin-bottom: 20px;
    cursor: pointer;
    padding: 12px;
}

.blocks-preview-block.selected {
    outline: 3px solid #fff;
    outline-offset: 4px;
}

.mini-cell {
    position: absolute;
    width: 40px;
    height: 40px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

/* COLORS */
.blue .mini-cell,
.mini-cell.blue,
.blocks-grid-cell.blue { background: #3b82f6 !important; }

.pink .mini-cell,
.mini-cell.pink,
.blocks-grid-cell.pink { background: #ec4899 !important; }

.cyan .mini-cell,
.mini-cell.cyan,
.blocks-grid-cell.cyan { background: #22d3ee !important; }

.green .mini-cell,
.mini-cell.green,
.blocks-grid-cell.green { background: #22c55e !important; }

.orange .mini-cell,
.mini-cell.orange,
.blocks-grid-cell.orange { background: #f59e0b !important; }

.purple .mini-cell,
.mini-cell.purple,
.blocks-grid-cell.purple { background: #a855f7 !important; }

.red .mini-cell,
.mini-cell.red,
.blocks-grid-cell.red { background: #ef4444 !important; }

.yellow .mini-cell,
.mini-cell.yellow,
.blocks-grid-cell.yellow { background: #eab308 !important; }

.teal .mini-cell,
.mini-cell.teal,
.blocks-grid-cell.teal { background: #14b8a6 !important; }

.indigo .mini-cell,
.mini-cell.indigo,
.blocks-grid-cell.indigo { background: #6366f1 !important; }
/* ===============================
   RESULTS SCREEN OVERLAY
================================ */
.blocks-results-screen {
    position: fixed;
    inset: 0;
    background: radial-gradient(circle at top, #1e1b4b, #020617);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

/* ===============================
   RESULTS CARD
================================ */
.blocks-results-content {
    width: 420px;
    max-width: 90%;
    padding: 36px 32px;
    border-radius: 18px;
    background: rgba(30, 27, 75, 0.9);
    backdrop-filter: blur(14px);
    box-shadow: 0 40px 80px rgba(0,0,0,0.6);
    text-align: center;
    color: #fff;
}

/* ===============================
   HEADER
================================ */
.blocks-results-icon {
    font-size: 42px;
    margin-bottom: 10px;
}

.blocks-results-title {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 6px;
}

.blocks-results-subtitle {
    font-size: 14px;
    color: #c7d2fe;
    margin-bottom: 28px;
}

/* ===============================
   STATS GRID
================================ */
.blocks-results-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 30px;
}

.blocks-stat-card {
    background: rgba(255,255,255,0.06);
    border-radius: 12px;
    padding: 14px 10px;
}

.blocks-stat-label {
    font-size: 11px;
    color: #a5b4fc;
    margin-bottom: 6px;
    text-transform: uppercase;
}

.blocks-stat-value {
    font-size: 22px;
    font-weight: 700;
    color: #fff;
}

/* ===============================
   BUTTONS
================================ */
.blocks-results-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.btn-blocks-play-again,
.btn-blocks-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 10px;
    border: none;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
}

/* Play again */
.btn-blocks-play-again {
    background: #3b82f6;
    color: #fff;
}

.btn-blocks-play-again:hover {
    background: #2563eb;
    transform: translateY(-1px);
}

/* Back */
.btn-blocks-back {
    background: rgba(255,255,255,0.1);
    color: #e5e7eb;
}

.btn-blocks-back:hover {
    background: rgba(255,255,255,0.18);
    transform: translateY(-1px);
}

</style>
<?php include "../layouts/script.php"; ?>

