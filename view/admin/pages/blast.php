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

include "../layouts/head.php"; ?>

<body class="dashboard-body">
    <!-- Blast Header -->
    <header class="blast-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="blast-logo-small">
                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                                <path d="M16 4L12 12L16 16L20 12L16 4Z" fill="#3b82f6" />
                                <path d="M12 12L12 20L16 24L20 20L20 12L16 16L12 12Z" fill="#1a56db" />
                                <path d="M16 24L16 28L20 26L20 24L16 24Z" fill="#3b82f6" />
                                <circle cx="16" cy="16" r="2" fill="white" />
                            </svg>
                        </div>
                        <div class="dropdown">
                            <button class="mode-dropdown-btn" type="button" id="blastModeDropdown"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M24 6 L28 16 L38 18 L30 26 L32 36 L24 32 L16 36 L18 26 L10 18 L20 16 Z"
                                        fill="#3b82f6" />
                                    <circle cx="24" cy="20" r="3" fill="#60a5fa" />
                                </svg>
                                <span>Blast</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <ul class="mode-dropdown-menu dropdown-menu" aria-labelledby="blastModeDropdown">
                                <li><a class="mode-dropdown-item dropdown-item" href="flashcard-view.html">
                                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                            <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                                        </svg>
                                        <span>Flashcards</span>
                                    </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="learn.html">
                                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="24" cy="24" r="18" stroke="#3b82f6" stroke-width="2" fill="none"
                                                stroke-dasharray="3 3" />
                                            <circle cx="18" cy="24" r="2" fill="#3b82f6" />
                                            <circle cx="30" cy="24" r="2" fill="#3b82f6" />
                                            <line x1="18" y1="24" x2="24" y2="18" stroke="#3b82f6" stroke-width="2" />
                                            <line x1="24" y1="18" x2="30" y2="24" stroke="#3b82f6" stroke-width="2" />
                                        </svg>
                                        <span>Learn</span>
                                    </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="test.html">
                                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect x="8" y="8" width="28" height="36" rx="2" fill="#3b82f6" />
                                            <rect x="12" y="14" width="20" height="4" rx="1" fill="#60a5fa" />
                                            <rect x="12" y="22" width="20" height="4" rx="1" fill="#60a5fa" />
                                            <rect x="12" y="30" width="16" height="4" rx="1" fill="#60a5fa" />
                                        </svg>
                                        <span>Test</span>
                                    </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="blocks.html">
                                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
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
                                <li><a class="mode-dropdown-item dropdown-item" href="blast.html">
                                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M24 6 L28 16 L38 18 L30 26 L32 36 L24 32 L16 36 L18 26 L10 18 L20 16 Z"
                                                fill="#3b82f6" />
                                            <circle cx="24" cy="20" r="3" fill="#60a5fa" />
                                        </svg>
                                        <span>Blast</span>
                                    </a></li>
                                <li><a class="mode-dropdown-item dropdown-item" href="match.html">
                                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                            <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                                            <line x1="12" y1="20" x2="20" y2="20" stroke="white" stroke-width="1.5" />
                                        </svg>
                                        <span>Match</span>
                                    </a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="mode-dropdown-item dropdown-item" href="dashboard.html">
                                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 24 L24 8 L42 24" stroke="#3b82f6" stroke-width="2.5" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                            <path
                                                d="M8 24 L8 38 C8 40.2091 9.79086 42 12 42 L18 42 C20.2091 42 22 40.2091 22 38 L22 30 C22 27.7909 23.7909 26 26 26 L30 26 C32.2091 26 34 27.7909 34 30 L34 38 C34 40.2091 35.7909 42 38 42 L40 42 C42.2091 42 44 40.2091 44 38 L44 24"
                                                stroke="#3b82f6" stroke-width="2.5" fill="none" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                        <span>Home</span>
                                    </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center">
                        <p class="blast-set-title mb-0" id="blastSetTitle"><?php echo htmlspecialchars($setTitle, ENT_QUOTES, 'UTF-8'); ?></p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <button class="btn btn-link text-white p-1" id="blastMuteBtn">
                            <i class="bi bi-volume-mute fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1" id="blastTrophyBtn" style="display: none;">
                            <i class="bi bi-trophy fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1" id="blastGearBtn">
                            <i class="bi bi-gear fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1"
                            onclick="window.location.href='flashcard-view.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'">
                            <i class="bi bi-x-lg fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Second Navigation Bar for Question -->
    <div class="blast-question-nav" id="blastQuestionNav" style="display: none;">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-12 text-center">
                    <p class="blast-question-text mb-0" id="blastQuestionText"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="blast-main">
        <div class="blast-content">
            <!-- Blast Graphic with Navigation -->
            <div class="blast-graphic-wrapper">
                <button class="blast-nav-arrow blast-nav-left" onclick="changeShip(-1)">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <div class="blast-icon-large">
                    <img src="/quizyall/assets/admin/images/orangeShip@2x.b2bf5d64.png" alt="Blast Ship"
                        class="blast-ship-image" id="blastShipImage">
                </div>
                <button class="blast-nav-arrow blast-nav-right" onclick="changeShip(1)">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <!-- Title -->
            <h1 class="blast-title">Play a game of Blast!</h1>

            <!-- Description -->
            <p class="blast-description">
                Match definitions to the correct terms. Click or tap the correct asteroid to destroy it with your ship's
                blaster before time runs out!
            </p>

            <!-- Play Button -->
            <button class="btn-blast-play" onclick="startGame()">
                <span>Play</span>
            </button>

            <!-- How to Play Link -->
            <a href="#" class="blast-how-to-play-link" onclick="showHowToPlay(); return false;">
                How to play Blast
            </a>
        </div>

        <!-- Game Interface -->
        <div class="blast-game" id="blastGame" style="display: none;">
            <!-- Game Background with Stars -->
            <div class="blast-game-background">
                <div class="blast-stars"></div>
            </div>

            <!-- Question Bubbles -->
            <div class="blast-question-bubbles" id="blastQuestionBubbles">
                <!-- Bubbles will be dynamically generated -->
            </div>

            <!-- Spaceship at Bottom -->
            <div class="blast-spaceship-container">
                <div class="blast-spaceship" id="blastSpaceship">
                    <img src="/quizyall/assets/admin/images/pinkShip@2x.5eb71542.png" alt="Spaceship"
                        class="blast-spaceship-image">
                </div>
            </div>

            <!-- Score Indicator -->
            <div class="blast-score-indicator">
                <div class="blast-score-oval">
                    <span id="blastScore">00</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Game Data -->
    <script>
        // Flashcard data from database
        const flashcardsData = <?php echo json_encode($flashcardsData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        
        // Ships array
        const ships = [
            '/quizyall/assets/admin/images/orangeShip@2x.b2bf5d64.png',
            '/quizyall/assets/admin/images/pinkShip@2x.5eb71542.png'
        ];
        let currentShipIndex = 0;
        let questionNumber = 1;
        let totalScore = 0;

        function changeShip(direction) {
            currentShipIndex = (currentShipIndex + direction + ships.length) % ships.length;
            updateShipImage();
        }

        function updateShipImage() {
            const img = document.getElementById('blastShipImage');
            if (img) {
                img.src = ships[currentShipIndex];
            }
        }

        function startGame() {
            if (!flashcardsData || flashcardsData.length === 0) {
                alert('No flashcards available. Please select a flashcard set with cards first.');
                window.location.href = 'flashcard-view.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>';
                return;
            }

            const main = document.querySelector('.blast-main');
            const content = document.querySelector('.blast-content');
            const game = document.getElementById('blastGame');
            const questionNav = document.getElementById('blastQuestionNav');
            const muteBtn = document.getElementById('blastMuteBtn');
            const gearBtn = document.getElementById('blastGearBtn');
            const trophyBtn = document.getElementById('blastTrophyBtn');

            // Reset game state
            questionNumber = 1;
            totalScore = 0;

            if (content) content.style.display = 'none';
            if (game) {
                game.style.display = 'block';
                setTimeout(() => {
                    setupSpaceshipFollow();
                }, 50);
            }
            if (questionNav) questionNav.style.display = 'flex';
            if (muteBtn) muteBtn.style.display = 'block';
            if (gearBtn) gearBtn.style.display = 'none';
            if (trophyBtn) trophyBtn.style.display = 'block';

            initGame();
        }

        function initGame() {
            const bubbles = document.getElementById('blastQuestionBubbles');
            const questionText = document.getElementById('blastQuestionText');
            const questionNav = document.getElementById('blastQuestionNav');

            if (!bubbles || !questionText || !questionNav) return;

            // Check if we've completed all questions
            if (questionNumber > flashcardsData.length) {
                showFinalScore();
                return;
            }

            questionNav.style.display = 'flex';
            bubbles.innerHTML = '';

            // Get current flashcard (definition as question)
            const currentCard = flashcardsData[questionNumber - 1];
            const definition = currentCard.definition;
            questionText.textContent = definition;

            // Create options: correct term + random wrong terms
            const termOptions = [];
            termOptions.push({ text: currentCard.term, isCorrect: true });
            
            // Add wrong answers from other flashcards
            const wrongOptions = flashcardsData
                .filter(card => card.id !== currentCard.id)
                .map(card => card.term)
                .sort(() => Math.random() - 0.5)
                .slice(0, Math.min(2, flashcardsData.length - 1));
            
            wrongOptions.forEach(term => {
                termOptions.push({ text: term, isCorrect: false });
            });

            // Shuffle options
            const shuffled = termOptions.sort(() => Math.random() - 0.5);

            shuffled.forEach((option, index) => {
                const bubble = document.createElement('div');
                bubble.className = 'blast-question-bubble zigzag-moving';
                bubble.textContent = option.text;
                bubble.dataset.isCorrect = option.isCorrect;

                // Random starting positions
                const left = 20 + Math.random() * 60;
                const top = 15 + Math.random() * 40;
                bubble.style.left = `${left}%`;
                bubble.style.top = `${top}%`;
                bubble.style.animationDelay = `${index * 0.5}s`;

                bubble.onclick = () => {
                    bubble.classList.remove('zigzag-moving');
                    bubble.classList.add('blasting');

                    if (option.isCorrect) {
                        totalScore += 10;
                        document.getElementById('blastScore').textContent = String(totalScore).padStart(2, '0');
                    }

                    setTimeout(() => {
                        bubble.remove();
                        questionNumber++;
                        setTimeout(() => initGame(), 500);
                    }, 500);
                };

                bubbles.appendChild(bubble);
            });

            document.getElementById('blastScore').textContent = String(totalScore).padStart(2, '0');
        }

        function showFinalScore() {
            const game = document.getElementById('blastGame');
            const questionNav = document.getElementById('blastQuestionNav');

            if (game) game.style.display = 'none';
            if (questionNav) questionNav.style.display = 'none';

            let finalScreen = document.getElementById('blastFinalScreen');
            if (!finalScreen) {
                finalScreen = document.createElement('div');
                finalScreen.id = 'blastFinalScreen';
                finalScreen.className = 'blast-final-screen';
                finalScreen.innerHTML = `
                    <div class="blast-final-content">
                        <div class="blast-final-trophy">
                            <img src="/quizyall/assets/admin/images/trophy.webp" alt="Trophy">
                        </div>
                        <h2 class="blast-final-title">Nice blasting!<br>Here's your final score</h2>
                        <div class="blast-final-scores">
                            <div class="blast-score-card">
                                <p class="blast-score-label">Your score</p>
                                <p class="blast-score-value" id="blastFinalScore">0</p>
                            </div>
                        </div>
                        <p class="blast-next-steps-title">Next steps</p>
                        <div class="blast-final-buttons">
                            <button class="blast-btn-practice" onclick="window.location.href='learn.php?set_id=<?php echo $set_id; ?>'">
                                <i class="bi bi-arrow-clockwise"></i>
                                <span>Practise with questions</span>
                            </button>
                            <button class="blast-btn-play-again" onclick="restartGame()">
                                <span>Play again</span>
                            </button>
                        </div>
                    </div>
                `;
                document.querySelector('.blast-main').appendChild(finalScreen);
            }

            document.getElementById('blastFinalScore').textContent = totalScore;
            finalScreen.style.display = 'flex';
        }

        function restartGame() {
            questionNumber = 1;
            totalScore = 0;
            const finalScreen = document.getElementById('blastFinalScreen');
            if (finalScreen) finalScreen.style.display = 'none';
            startGame();
        }

        function setupSpaceshipFollow() {
            const game = document.getElementById('blastGame');
            const ship = document.querySelector('.blast-spaceship-container');
            const shipImage = document.querySelector('.blast-spaceship-image');
            if (!game || !ship || !shipImage) {
                setTimeout(setupSpaceshipFollow, 100);
                return;
            }

            const handleMouseMove = (e) => {
                const gameRect = game.getBoundingClientRect();
                const shipRect = ship.getBoundingClientRect();
                const shipCenterX = shipRect.left + shipRect.width / 2;
                const shipCenterY = shipRect.top + shipRect.height / 2;
                const mouseX = e.clientX;
                const mouseY = e.clientY;
                const dx = mouseX - shipCenterX;
                const dy = mouseY - shipCenterY;
                const angleRad = Math.atan2(dy, dx);
                const angleDeg = angleRad * (180 / Math.PI);
                shipImage.style.transform = `rotate(${angleDeg + 90}deg)`;
            };

            game.removeEventListener('mousemove', handleMouseMove);
            game.addEventListener('mousemove', handleMouseMove);
        }

        function showHowToPlay() {
            alert('How to play Blast:\n\nMatch definitions to the correct terms. Click or tap the correct asteroid to destroy it with your ship\'s blaster before time runs out!');
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateShipImage();
        });

        window.startGame = startGame;
        window.showHowToPlay = showHowToPlay;
        window.changeShip = changeShip;
        window.restartGame = restartGame;
    </script>

<?php include "../layouts/script.php"; ?>
