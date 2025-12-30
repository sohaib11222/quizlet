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
$questions = [];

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
        
        // Create questions: definition as question, term as correct answer
        foreach ($flashcards as $index => $card) {
            $definition = htmlspecialchars($card['definition'], ENT_QUOTES, 'UTF-8');
            $term = htmlspecialchars($card['term'], ENT_QUOTES, 'UTF-8');
            
            // Get distractors from other cards
            $distractors = [];
            $otherCards = array_filter($flashcards, function($c, $i) use ($index) {
                return $i !== $index && !empty($c['term']);
            }, ARRAY_FILTER_USE_BOTH);
            
            if (count($otherCards) > 0) {
                $otherCardsArray = array_values($otherCards);
                shuffle($otherCardsArray);
                foreach ($otherCardsArray as $otherCard) {
                    if (count($distractors) >= 1) break; // We want 2 options total (1 correct + 1 distractor)
                    if (!empty($otherCard['term'])) {
                        $distractors[] = htmlspecialchars($otherCard['term'], ENT_QUOTES, 'UTF-8');
                    }
                }
            }
            
            // Fill up to 1 distractor if needed
            while (count($distractors) < 1) {
                $distractors[] = 'Option ' . (count($distractors) + 1);
            }
            
            // Create options array: correct answer + distractors
            $options = [$term, ...$distractors];
            shuffle($options);
            
            // Find correct answer position
            $correctIndex = array_search($term, $options);
            
            $questions[] = [
                'definition' => $definition,
                'term' => $term,
                'options' => $options,
                'correctIndex' => $correctIndex
            ];
        }
    }
}

include "../layouts/head.php"; ?>

<body class="dashboard-body">
    <!-- Test Header -->
    <header class="test-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-4">
                    <div class="d-flex align-items-center gap-3">
                        <button class="btn btn-link text-white p-0">
                            <i class="bi bi-list fs-4"></i>
                        </button>
                        <div class="test-logo-section">
                            <div class="test-logo">
                                <i class="bi bi-file-text"></i>
                            </div>
                            <div class="dropdown">
                                <button class="mode-dropdown-btn" type="button" id="testModeDropdown"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="8" y="8" width="28" height="36" rx="2" fill="#3b82f6" />
                                        <rect x="12" y="14" width="20" height="4" rx="1" fill="#60a5fa" />
                                        <rect x="12" y="22" width="20" height="4" rx="1" fill="#60a5fa" />
                                        <rect x="12" y="30" width="16" height="4" rx="1" fill="#60a5fa" />
                                    </svg>
                                    <span>Test</span>
                                    <i class="bi bi-chevron-down"></i>
                                </button>
                                <ul class="mode-dropdown-menu dropdown-menu" aria-labelledby="testModeDropdown">
                                    <li><a class="mode-dropdown-item dropdown-item" href="flashcard-view.php">
                                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                                <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                                            </svg>
                                            <span>Flashcards</span>
                                        </a></li>
                                    <li><a class="mode-dropdown-item dropdown-item" href="learn.php">
                                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="24" cy="24" r="18" stroke="#3b82f6" stroke-width="2"
                                                    fill="none" stroke-dasharray="3 3" />
                                                <circle cx="18" cy="24" r="2" fill="#3b82f6" />
                                                <circle cx="30" cy="24" r="2" fill="#3b82f6" />
                                                <line x1="18" y1="24" x2="24" y2="18" stroke="#3b82f6"
                                                    stroke-width="2" />
                                                <line x1="24" y1="18" x2="30" y2="24" stroke="#3b82f6"
                                                    stroke-width="2" />
                                            </svg>
                                            <span>Learn</span>
                                        </a></li>
                                    <li><a class="mode-dropdown-item dropdown-item" href="test.php">
                                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect x="8" y="8" width="28" height="36" rx="2" fill="#3b82f6" />
                                                <rect x="12" y="14" width="20" height="4" rx="1" fill="#60a5fa" />
                                                <rect x="12" y="22" width="20" height="4" rx="1" fill="#60a5fa" />
                                                <rect x="12" y="30" width="16" height="4" rx="1" fill="#60a5fa" />
                                            </svg>
                                            <span>Test</span>
                                        </a></li>
                                    <li><a class="mode-dropdown-item dropdown-item" href="blocks.php">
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
                                    <li><a class="mode-dropdown-item dropdown-item" href="blast.php">
                                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M24 6 L28 16 L38 18 L30 26 L32 36 L24 32 L16 36 L18 26 L10 18 L20 16 Z"
                                                    fill="#3b82f6" />
                                                <circle cx="24" cy="20" r="3" fill="#60a5fa" />
                                            </svg>
                                            <span>Blast</span>
                                        </a></li>
                                    <li><a class="mode-dropdown-item dropdown-item" href="match.php">
                                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                                <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                                                <line x1="12" y1="20" x2="20" y2="20" stroke="white"
                                                    stroke-width="1.5" />
                                            </svg>
                                            <span>Match</span>
                                        </a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="mode-dropdown-item dropdown-item" href="dashboard.php">
                                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M6 24 L24 8 L42 24" stroke="#3b82f6" stroke-width="2.5"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                    d="M8 24 L8 38 C8 40.2091 9.79086 42 12 42 L18 42 C20.2091 42 22 40.2091 22 38 L22 30 C22 27.7909 23.7909 26 26 26 L30 26 C32.2091 26 34 27.7909 34 30 L34 38 C34 40.2091 35.7909 42 38 42 L40 42 C42.2091 42 44 40.2091 44 38 L44 24"
                                                    stroke="#3b82f6" stroke-width="2.5" fill="none"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <span>Home</span>
                                        </a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="test-header-center">
                        <p class="test-score" id="testScore">0 / <?php echo count($questions); ?></p>
                        <p class="test-title" id="testSetTitle"><?php echo $setTitle; ?></p>
                    </div>
                </div>
                <div class="col-4">
                    <div class="d-flex justify-content-end align-items-center gap-2">
                        <button class="btn-print-test">Print test</button>
                        <button class="btn btn-link text-white p-1">
                            <i class="bi bi-gear fs-5"></i>
                        </button>
                        <button class="btn btn-link text-white p-1"
                            onclick="window.location.href='flashcard-view.php'">
                            <i class="bi bi-x-lg fs-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="test-main">
        <!-- Advertisement Section (Only show if NOT created by teacher) -->
        <div id="testAdvertisementSection" style="margin-bottom: 2rem; max-width: 728px; margin-left: auto; margin-right: auto;">
            <?php
            if (!function_exists('displayAdvertisement')) {
                require_once '../includes/get_advertisement.php';
            }
            displayAdvertisement('test_page_banner');
            ?>
        </div>

        <div class="test-questions-container" id="testQuestionsContainer">
            <?php if (count($questions) > 0): ?>
                <?php foreach ($questions as $index => $question): ?>
                    <div class="test-card" data-question-index="<?php echo $index; ?>" data-correct-index="<?php echo $question['correctIndex']; ?>">
                        <div class="test-question-header">
                            <div>
                                <h3 class="test-question-label">
                                    <span>Definition</span>
                                    <button class="btn btn-link text-white p-0" style="font-size: 1rem;">
                                        <i class="bi bi-volume-up"></i>
                                    </button>
                                </h3>
                            </div>
                            <div class="test-question-number"><?php echo $index + 1; ?> of <?php echo count($questions); ?></div>
                        </div>
                        <div class="test-question-text"><?php echo $question['definition']; ?></div>
                        <div class="test-instruction">Choose an answer</div>
                        <div class="test-answers-grid">
                            <?php foreach ($question['options'] as $optIndex => $option): ?>
                                <?php $isCorrect = ($optIndex === $question['correctIndex']); ?>
                                <button class="test-answer-btn" 
                                        type="button"
                                        data-question-index="<?php echo $index; ?>"
                                        data-option-index="<?php echo $optIndex; ?>"
                                        data-is-correct="<?php echo $isCorrect ? '1' : '0'; ?>"
                                        data-definition="<?php echo htmlspecialchars($question['definition'], ENT_QUOTES); ?>"
                                        data-term="<?php echo htmlspecialchars($question['term'], ENT_QUOTES); ?>">
                                    <?php echo $option; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <div class="test-dont-know">
                            <button class="test-dont-know-btn" type="button" data-question-index="<?php echo $index; ?>">Don't know?</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem; color: #9ca3af;">
                    <p>No questions available. Please select a flashcard set.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Test Completion Section -->
        <div class="test-completion-section" id="testCompletionSection" style="display: none;">
            <div class="test-completion-graphic">
                <svg width="300" height="100" viewBox="0 0 300 100" xmlns="http://www.w3.org/2000/svg">
                    <!-- Wavy line extending across -->
                    <path d="M 10 50 Q 50 30, 90 50 T 170 50 T 250 50" stroke="rgba(255, 255, 255, 0.3)"
                        stroke-width="3" fill="none" stroke-linecap="round" />
                    <!-- Light purple rounded rectangle in the middle -->
                    <rect x="130" y="30" width="40" height="40" rx="6" fill="#a78bfa" opacity="0.9" />
                    <!-- Checkmark inside the purple square -->
                    <path d="M 138 50 L 145 57 L 162 40" stroke="white" stroke-width="3" fill="none"
                        stroke-linecap="round" stroke-linejoin="round" />
                    <!-- Pencil icon inside the purple square -->
                    <path d="M 148 57 L 148 65 L 158 65" stroke="white" stroke-width="2.5" fill="none"
                        stroke-linecap="round" />
                    <circle cx="155" cy="61" r="2" fill="white" />
                </svg>
            </div>
            <h2 class="test-completion-text">All done! Ready to submit your test?</h2>
            <button class="btn-submit-test" type="button" id="submitTestBtn">Submit test</button>
        </div>

        <!-- Test Results Section -->
        <div class="test-results-section" id="testResultsSection" style="display: none;">
            <h1 class="test-results-title">Be kind to yourself and keep practising!</h1>

            <div class="test-results-content">
                <!-- Left Section -->
                <div class="test-results-left">
                    <div class="test-time">Your time: <span id="testTimeDisplay">1 min.</span></div>

                    <!-- Progress Circle -->
                    <div class="test-progress-circle-wrapper">
                        <svg class="test-progress-circle" width="200" height="200" viewBox="0 0 200 200">
                            <circle cx="100" cy="100" r="85" fill="none" stroke="#2E3856" stroke-width="12" />
                            <circle cx="100" cy="100" r="85" fill="none" stroke="#f97316" stroke-width="12"
                                stroke-dasharray="534" stroke-dashoffset="534" id="progressCircle"
                                transform="rotate(-90 100 100)" stroke-linecap="round" />
                        </svg>
                        <div class="test-progress-percentage" id="progressPercentage">0%</div>
                    </div>

                    <!-- Correct/Incorrect Counts -->
                    <div class="test-score-badges">
                        <div class="test-score-badge test-score-correct">
                            <span class="badge-label">Correct</span>
                            <span class="badge-value" id="correctCount">0</span>
                        </div>
                        <div class="test-score-badge test-score-incorrect">
                            <span class="badge-label">Incorrect</span>
                            <span class="badge-value" id="incorrectCount">0</span>
                        </div>
                    </div>

                    <div class="test-answers-heading">Your answers</div>
                    <div class="test-answers-list" id="testAnswersList">
                        <!-- Answers will be dynamically added here -->
                    </div>
                </div>

                <!-- Right Section -->
                <div class="test-results-right">
                    <h2 class="test-next-steps-title">Next steps</h2>

                    <div class="test-next-step-card" onclick="window.location.href='learn.php'">
                        <div class="test-next-step-icon">
                            <svg width="32" height="32" viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="18" stroke="#3b82f6" stroke-width="2" stroke-dasharray="4 4"
                                    fill="none" />
                                <circle cx="18" cy="20" r="3" fill="#1a56db" />
                                <circle cx="30" cy="20" r="3" fill="#1a56db" />
                                <line x1="18" y1="20" x2="30" y2="20" stroke="#1a56db" stroke-width="2" />
                            </svg>
                        </div>
                        <div class="test-next-step-content">
                            <h3 class="test-next-step-title">Practise terms in Learn</h3>
                            <p class="test-next-step-desc">Learn these terms in a different way to build knowledge.</p>
                        </div>
                        <i class="bi bi-chevron-right test-next-step-arrow"></i>
                    </div>

                    <div class="test-next-step-card" onclick="retestMissedTerms()">
                        <div class="test-next-step-icon">
                            <svg width="32" height="32" viewBox="0 0 48 48" fill="none">
                                <rect x="8" y="10" width="24" height="32" rx="2" fill="#1a56db" />
                                <rect x="16" y="6" width="24" height="32" rx="2" fill="#3b82f6" />
                                <line x1="12" y1="18" x2="24" y2="18" stroke="white" stroke-width="1.5" />
                                <line x1="12" y1="22" x2="24" y2="22" stroke="white" stroke-width="1.5" />
                            </svg>
                        </div>
                        <div class="test-next-step-content">
                            <h3 class="test-next-step-title">Retest using missed terms</h3>
                            <p class="test-next-step-desc">Test yourself again on the terms you got wrong.</p>
                        </div>
                        <i class="bi bi-chevron-right test-next-step-arrow"></i>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Pass PHP data to JavaScript -->
    <script>
        // Pass questions data to JavaScript
        window.testQuestions = <?php echo json_encode($questions); ?>;
        window.testSetTitle = <?php echo json_encode($setTitle); ?>;
        window.totalQuestions = <?php echo count($questions); ?>;
        window.currentSetId = <?php echo $set_id ? $set_id : 'null'; ?>;
        
        console.log('PHP Test Data loaded:', {
            questions: window.testQuestions,
            setTitle: window.testSetTitle,
            totalQuestions: window.totalQuestions,
            set_id: window.currentSetId
        });
        
        // Initialize test state
        window.testState = {
            answers: new Array(<?php echo count($questions); ?>).fill(null),
            correct: 0,
            total: <?php echo count($questions); ?>
        };
        
        // Direct event handlers (work immediately, before test.js loads)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Setting up direct event handlers');
            
            // Handle answer button clicks
            document.querySelectorAll('.test-answer-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const card = this.closest('.test-card');
                    const questionIndex = parseInt(card.getAttribute('data-question-index') || '0');
                    const optionIndex = parseInt(this.getAttribute('data-option-index') || '0');
                    const isCorrect = this.getAttribute('data-is-correct') === '1';
                    const definition = this.getAttribute('data-definition') || '';
                    const term = this.getAttribute('data-term') || '';
                    
                    console.log('Answer clicked:', { questionIndex, optionIndex, isCorrect });
                    
                    // Disable all buttons in this card
                    card.querySelectorAll('.test-answer-btn').forEach(function(b) {
                        b.disabled = true;
                        if (b === btn) {
                            b.style.background = isCorrect ? '#10b981' : '#ef4444';
                            b.style.color = '#ffffff';
                            b.style.borderColor = isCorrect ? '#10b981' : '#ef4444';
                        }
                    });
                    
                    // Store answer
                    window.testState.answers[questionIndex] = {
                        q: definition,
                        s: btn.textContent.trim(),
                        c: isCorrect
                    };
                    
                    // Update score
                    window.testState.correct = window.testState.answers.filter(function(a) {
                        return a && a.c;
                    }).length;
                    
                    // Update score display
                    const scoreEl = document.getElementById('testScore');
                    if (scoreEl) {
                        scoreEl.textContent = window.testState.correct + ' / ' + window.testState.total;
                    }
                    
                    // Check if all answered
                    const allAnswered = window.testState.answers.every(function(a) {
                        return a !== null;
                    });
                    
                    if (allAnswered) {
                        const completionEl = document.getElementById('testCompletionSection');
                        if (completionEl) {
                            completionEl.style.display = 'block';
                            setTimeout(function() {
                                completionEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }, 300);
                        }
                    }
                    
                    // Also call the test.js function if available
                    if (typeof window.selectAnswer === 'function') {
                        window.selectAnswer(btn, questionIndex, optionIndex, isCorrect);
                    }
                });
            });
            
            // Handle skip button clicks
            document.querySelectorAll('.test-dont-know-btn').forEach(function(btn) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const card = this.closest('.test-card');
                    const questionIndex = parseInt(card.getAttribute('data-question-index') || '0');
                    const definition = card.querySelector('.test-question-text')?.textContent || '';
                    
                    console.log('Skip clicked:', questionIndex);
                    
                    // Disable all answer buttons
                    card.querySelectorAll('.test-answer-btn').forEach(function(b) {
                        b.disabled = true;
                    });
                    
                    // Store answer as incorrect
                    window.testState.answers[questionIndex] = {
                        q: definition,
                        s: null,
                        c: false
                    };
                    
                    // Update score
                    window.testState.correct = window.testState.answers.filter(function(a) {
                        return a && a.c;
                    }).length;
                    
                    // Update score display
                    const scoreEl = document.getElementById('testScore');
                    if (scoreEl) {
                        scoreEl.textContent = window.testState.correct + ' / ' + window.testState.total;
                    }
                    
                    // Check if all answered
                    const allAnswered = window.testState.answers.every(function(a) {
                        return a !== null;
                    });
                    
                    if (allAnswered) {
                        const completionEl = document.getElementById('testCompletionSection');
                        if (completionEl) {
                            completionEl.style.display = 'block';
                            setTimeout(function() {
                                completionEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }, 300);
                        }
                    }
                    
                    // Also call the test.js function if available
                    if (typeof window.skipQuestion === 'function') {
                        window.skipQuestion(questionIndex);
                    }
                });
            });
            
            // Handle submit button click
            const submitBtn = document.getElementById('submitTestBtn');
            if (submitBtn) {
                submitBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    console.log('Submit button clicked');
                    
                    const questionsContainer = document.getElementById('testQuestionsContainer');
                    const completionSection = document.getElementById('testCompletionSection');
                    const resultsSection = document.getElementById('testResultsSection');
                    
                    console.log('Elements found:', {
                        questionsContainer: !!questionsContainer,
                        completionSection: !!completionSection,
                        resultsSection: !!resultsSection
                    });
                    
                    // Use window.testState if available
                    const answers = window.testState && window.testState.answers ? window.testState.answers : [];
                    const correctCount = window.testState && window.testState.correct !== undefined ? window.testState.correct : 0;
                    const totalCount = window.testState && window.testState.total ? window.testState.total : answers.length;
                    
                    console.log('Test state:', {
                        answers: answers,
                        correctCount: correctCount,
                        totalCount: totalCount
                    });
                    
                    if (questionsContainer) questionsContainer.style.display = 'none';
                    if (completionSection) completionSection.style.display = 'none';
                    
                    if (resultsSection) {
                        resultsSection.style.display = 'block';
                        
                        // Calculate time (use start time from test.js if available)
                        const startTime = window.testStartTime || Date.now() - 60000; // Default to 1 min ago if not set
                        const time = Math.max(1, Math.floor((Date.now() - startTime) / 60000));
                        const pct = totalCount > 0 ? Math.round((correctCount / totalCount) * 100) : 0;
                        const circ = 2 * Math.PI * 85;
                        
                        const timeEl = document.getElementById('testTimeDisplay');
                        const pctEl = document.getElementById('progressPercentage');
                        const correctEl = document.getElementById('correctCount');
                        const incorrectEl = document.getElementById('incorrectCount');
                        const answersListEl = document.getElementById('testAnswersList');
                        const progressCircle = document.getElementById('progressCircle');
                        
                        console.log('Updating results:', {
                            time: time,
                            pct: pct,
                            correctCount: correctCount,
                            incorrectCount: totalCount - correctCount
                        });
                        
                        if (timeEl) timeEl.textContent = time + ' min.';
                        if (pctEl) pctEl.textContent = pct + '%';
                        if (correctEl) correctEl.textContent = correctCount;
                        if (incorrectEl) incorrectEl.textContent = totalCount - correctCount;
                        
                        if (progressCircle) {
                            progressCircle.style.strokeDasharray = circ;
                            progressCircle.style.strokeDashoffset = circ - (pct / 100) * circ;
                        }
                        
                        if (answersListEl) {
                            answersListEl.innerHTML = answers.map(function(x) {
                                if (!x) return '';
                                return '<div class="test-answer-item">' +
                                    '<div class="test-answer-question">' + (x.q || 'No question') + '</div>' +
                                    '<div class="test-answer-result ' + (x.c ? 'correct' : 'incorrect') + '">' +
                                    '<i class="bi ' + (x.c ? 'bi-check-circle-fill' : 'bi-x-circle-fill') + '"></i>' +
                                    '<span>' + (x.s || 'Not answered') + '</span>' +
                                    '</div>' +
                                    '</div>';
                            }).join('');
                        }
                        
                        setTimeout(function() {
                            resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }, 100);
                    } else {
                        console.error('Results section not found!');
                    }
                    
                    // Also call the test.js function if available
                    if (typeof window.submitTest === 'function') {
                        window.submitTest();
                    }
                });
            } else {
                console.error('Submit button not found!');
            }
        });
    </script>

<?php include "../layouts/script.php"; ?>