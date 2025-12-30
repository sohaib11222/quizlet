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
$flashcardsData = [];

// Fetch flashcards from database if set_id is provided
if ($set_id) {
    // Get flashcard set info
    $user_role = getUserRole();
    
    // Check if status column exists
    $check_status = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = mysqli_num_rows($status_result) > 0;
    
    // Build WHERE clause - students can see approved sets or their own sets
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
        $check_order = "SHOW COLUMNS FROM flashcards LIKE 'card_order'";
        $result_check = mysqli_query($conn, $check_order);
        $has_card_order = ($result_check && mysqli_num_rows($result_check) > 0);
        
        $order_by = $has_card_order ? "ORDER BY card_order ASC" : "ORDER BY id ASC";
        $sql_cards = "SELECT id, term, definition FROM flashcards WHERE set_id = '$set_id' $order_by";
        $result_cards = mysqli_query($conn, $sql_cards);
        
        if ($result_cards) {
            while ($card = mysqli_fetch_assoc($result_cards)) {
                $flashcardsData[] = [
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
    <!-- Match Header -->
    <header class="match-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="match-logo-small">
                            <svg width="32" height="32" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="8" y="12" width="20" height="24" rx="3" fill="#1a56db" />
                                <rect x="20" y="8" width="20" height="24" rx="3" fill="#3b82f6" />
                                <line x1="12" y1="20" x2="20" y2="20" stroke="white" stroke-width="1.5" />
                            </svg>
                        </div>
                        <div class="dropdown">
                            <button class="mode-dropdown-btn" type="button"
                                id="matchModeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                    <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                                    <line x1="12" y1="20" x2="20" y2="20" stroke="white" stroke-width="1.5" />
                                </svg>
                                <span>Match</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <ul class="mode-dropdown-menu dropdown-menu" aria-labelledby="matchModeDropdown">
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
                                <li><hr class="dropdown-divider" style="margin: 0.5rem 0; border-color: #586380;"></li>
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
                        <p class="match-set-title mb-0" id="matchSetTitle"><?php echo htmlspecialchars($setTitle, ENT_QUOTES, 'UTF-8'); ?></p>
                        <p class="match-score mb-0" id="matchScore" style="display: none;">0.0</p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-volume-mute fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-gear fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1" onclick="window.location.href='flashcard-view.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'">
                            <i class="bi bi-x-lg fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="match-main">
        <div class="match-content">
            <!-- Heading -->
            <h1 class="match-title">Ready to play?</h1>

            <!-- Instructions -->
            <p class="match-instructions">
                Match all the terms with their definitions as<br>
                quickly as possible. Avoid incorrect matches.<br>
                They add extra time!
            </p>

            <!-- Start Game Button -->
            <button class="btn-match-start" type="button" id="startMatchGameBtn" onclick="startMatchGame()">
                <span>Start game</span>
            </button>
        </div>

        <!-- Game Interface -->
        <div class="match-game" id="matchGame" style="display: none;">
            <div class="match-cards-container" id="matchCardsContainer">
                <!-- Cards will be dynamically generated -->
            </div>
        </div>
    </main>

    <!-- Match Game Data -->
    <script>
        // Flashcard data from database
        const matchFlashcardsData = <?php echo json_encode($flashcardsData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        
        // Function to start the match game
        function startMatchGame() {
            console.log('startMatchGame called');
            
            if (!matchFlashcardsData || matchFlashcardsData.length === 0) {
                alert('No flashcards available. Please select a flashcard set with cards first.');
                window.location.href = 'flashcard-view.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>';
                return;
            }
            
            // Hide content and show game
            const content = document.querySelector('.match-content');
            const game = document.getElementById('matchGame');
            const setTitle = document.getElementById('matchSetTitle');
            const scoreEl = document.getElementById('matchScore');
            
            if (content) content.style.display = 'none';
            if (game) game.style.display = 'flex';
            if (setTitle) setTitle.style.display = 'none';
            if (scoreEl) scoreEl.style.display = 'block';
            
            // Create cards array from database flashcards
            // Each flashcard becomes two cards: one for term (question), one for definition (answer)
            window.cards = [];
            let cardId = 1;
            
            matchFlashcardsData.forEach((flashcard) => {
                // Add term card as 'question' type
                window.cards.push({
                    id: cardId++,
                    text: flashcard.term,
                    type: 'question',
                    pairId: flashcard.id,
                    matched: false
                });
                
                // Add definition card as 'answer' type
                window.cards.push({
                    id: cardId++,
                    text: flashcard.definition,
                    type: 'answer',
                    pairId: flashcard.id,
                    matched: false
                });
            });
            
            // Shuffle cards
            window.cards = window.cards.sort(() => Math.random() - 0.5);
            
            // Initialize game variables - make them global
            window.selectedCards = [];
            window.matchedPairs = 0;
            window.score = 0;
            window.startTime = Date.now();
            
            // Also set them as regular variables for match.js compatibility
            cards = window.cards;
            selectedCards = window.selectedCards;
            matchedPairs = window.matchedPairs;
            score = window.score;
            startTime = window.startTime;
            
            // Call renderCards and startTimer from match.js
            if (typeof renderCards === 'function') {
                renderCards();
            } else if (window.renderCards) {
                window.renderCards();
            } else {
                // Fallback: render cards manually
                renderMatchCards();
            }
            
            if (typeof startTimer === 'function') {
                startTimer();
            } else if (window.startTimer) {
                window.startTimer();
            } else {
                // Fallback: start timer manually
                startMatchTimer();
            }
        }
        
        // Fallback render function
        function renderMatchCards() {
            const container = document.getElementById('matchCardsContainer');
            if (!container || !window.cards) return;
            
            container.innerHTML = window.cards.map(card => `
                <div class="match-card ${card.matched ? 'matched' : ''}" 
                     data-id="${card.id}" 
                     data-pair-id="${card.pairId}"
                     onclick="window.selectCard(${card.id})">
                    ${card.text}
                </div>
            `).join('');
        }
        
        // Ensure checkMatch function is available
        if (typeof checkMatch === 'undefined') {
            window.checkMatch = function() {
                if (!window.selectedCards || window.selectedCards.length !== 2) return;
                
                const [id1, id2] = window.selectedCards;
                const card1 = window.cards.find(c => c.id === id1);
                const card2 = window.cards.find(c => c.id === id2);
                
                if (!card1 || !card2) {
                    window.selectedCards = [];
                    return;
                }
                
                const card1El = document.querySelector(`.match-card[data-id="${id1}"]`);
                const card2El = document.querySelector(`.match-card[data-id="${id2}"]`);
                
                if (!card1El || !card2El) {
                    window.selectedCards = [];
                    return;
                }
                
                if (card1.pairId === card2.pairId && card1.type !== card2.type) {
                    // Match found - remove cards
                    card1.matched = true;
                    card2.matched = true;
                    window.matchedPairs++;
                    
                    // Remove cards with animation
                    card1El.style.opacity = '0';
                    card1El.style.transform = 'scale(0)';
                    card2El.style.opacity = '0';
                    card2El.style.transform = 'scale(0)';
                    
                    setTimeout(() => {
                        card1El.remove();
                        card2El.remove();
                    }, 300);
                    
                    if (window.matchedPairs === window.cards.length / 2) {
                        // All pairs matched - end the game
                        if (typeof endMatchGame === 'function') {
                            endMatchGame();
                        } else if (window.endMatchGame) {
                            window.endMatchGame();
                        } else if (typeof endGame === 'function') {
                            endGame();
                        } else if (window.endGame) {
                            window.endGame();
                        }
                        endMatchGame();
                    }
                } else {
                    // No match - deselect cards
                    card1El.classList.remove('selected');
                    card2El.classList.remove('selected');
                }
                
                window.selectedCards = [];
            };
        }
        
        // Fallback timer function
        function startMatchTimer() {
            if (typeof timerInterval !== 'undefined' && timerInterval) {
                clearInterval(timerInterval);
            }
            window.timerInterval = setInterval(() => {
                if (window.startTime) {
                    const elapsed = (Date.now() - window.startTime) / 1000;
                    window.score = elapsed.toFixed(1);
                    score = window.score; // Sync
                    const scoreEl = document.getElementById('matchScore');
                    if (scoreEl) scoreEl.textContent = window.score;
                }
            }, 100);
        }
        
        // End game function
        function endMatchGame() {
            if (window.timerInterval) {
                clearInterval(window.timerInterval);
            }
            if (typeof timerInterval !== 'undefined' && timerInterval) {
                clearInterval(timerInterval);
            }
            
            // Show results screen after a short delay
            setTimeout(() => {
                showMatchResults();
            }, 1000);
        }
        
        // Show results function
        function showMatchResults() {
            const game = document.getElementById('matchGame');
            if (game) game.style.display = 'none';
            
            const formattedScore = parseFloat(window.score || score || 0).toFixed(1);
            
            let resultsScreen = document.getElementById('matchResultsScreen');
            if (!resultsScreen) {
                resultsScreen = document.createElement('div');
                resultsScreen.id = 'matchResultsScreen';
                resultsScreen.className = 'match-results-screen';
                resultsScreen.innerHTML = `
                    <div class="match-results-content">
                        <div class="match-congrats-section">
                            <h2 class="match-congrats-title">Congratulations! You're in first place.</h2>
                            <div class="match-party-popper">🎉</div>
                        </div>
                        <p class="match-best-time">Your best time: <span id="matchBestTime">${formattedScore}</span> seconds</p>
                        <div class="match-leaderboard">
                            <h3 class="match-leaderboard-title">The top 10</h3>
                            <div class="match-leaderboard-item first-place">
                                <div class="match-crown">👑</div>
                                <div class="match-profile-pic">
                                    <div class="match-profile-avatar">👤</div>
                                </div>
                                <div class="match-username"><?php echo htmlspecialchars(getUsername() ?: 'Player', ENT_QUOTES, 'UTF-8'); ?></div>
                                <div class="match-time">${formattedScore} seconds</div>
                            </div>
                        </div>
                        <div class="match-results-buttons">
                            <button class="btn-match-play-again" onclick="restartMatchGame()">
                                <i class="bi bi-play-fill"></i>
                                <span>Play again</span>
                            </button>
                        </div>
                    </div>
                `;
                const matchMain = document.querySelector('.match-main');
                if (matchMain) {
                    matchMain.appendChild(resultsScreen);
                }
            } else {
                const bestTimeEl = document.getElementById('matchBestTime');
                if (bestTimeEl) bestTimeEl.textContent = formattedScore;
                const timeEl = document.querySelector('.match-time');
                if (timeEl) timeEl.textContent = `${formattedScore} seconds`;
            }
            
            resultsScreen.style.display = 'flex';
        }
        
        // Restart game function
        function restartMatchGame() {
            const resultsScreen = document.getElementById('matchResultsScreen');
            if (resultsScreen) resultsScreen.style.display = 'none';
            
            // Reset game state
            window.selectedCards = [];
            window.matchedPairs = 0;
            window.score = 0;
            
            // Restart the game
            startMatchGame();
        }
        
        // Make functions globally available
        window.endGame = endMatchGame;
        window.showResults = showMatchResults;
        window.endMatchGame = endMatchGame;
        window.showMatchResults = showMatchResults;
        window.restartMatchGame = restartMatchGame;
        
        // Override selectCard to ensure it uses our global variables
        const originalSelectCard = window.selectCard;
        window.selectCard = function(cardId) {
            // Ensure we're using the global cards array
            const card = window.cards.find(c => c.id === cardId);
            if (!card || card.matched || window.selectedCards.length >= 2) return;
            
            const cardEl = document.querySelector(`.match-card[data-id="${cardId}"]`);
            if (!cardEl) return;
            
            if (cardEl.classList.contains('selected')) {
                cardEl.classList.remove('selected');
                window.selectedCards = window.selectedCards.filter(id => id !== cardId);
                selectedCards = window.selectedCards; // Sync for match.js
                return;
            }
            
            cardEl.classList.add('selected');
            window.selectedCards.push(cardId);
            selectedCards = window.selectedCards; // Sync for match.js
            
            if (window.selectedCards.length === 2) {
                setTimeout(() => {
                    if (typeof checkMatch === 'function') {
                        checkMatch();
                    } else if (window.checkMatch) {
                        window.checkMatch();
                    }
                }, 500);
            }
        };
        
        // Override initGame function to use database data (for match.js compatibility)
        window.initGame = function() {
            startMatchGame();
        };
        
        // Make startMatchGame available globally
        window.startMatchGame = startMatchGame;
    </script>

<?php include "../layouts/script.php"; ?>

