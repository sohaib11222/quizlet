<?php
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
requireStudent();

// Get set_id from URL
$set_id = isset($_GET['set_id']) ? intval($_GET['set_id']) : null;
$user_id = getUserId();

// Initialize variables
$flashcards = [];
$currentCard = null;
$answerOptions = [];
$setTitle = '';

// Fetch flashcards from database if set_id is provided
if ($set_id) {
    // Get flashcard set info - allow viewing approved sets from other users too
    $user_role = getUserRole();
    
    // Check if status column exists
    $check_status = "SHOW COLUMNS FROM `flashcard_sets` LIKE 'status'";
    $status_result = mysqli_query($conn, $check_status);
    $has_status = ($status_result && mysqli_num_rows($status_result) > 0);
    
    // Build WHERE clause - students can see approved sets or their own sets
    if ($has_status && $user_role === 'student') {
        // Join with users to check if creator is admin
        $sql_set = "SELECT fs.*, u.role as creator_role
                    FROM flashcard_sets fs
                    INNER JOIN users u ON fs.user_id = u.id
                    WHERE fs.id = '$set_id' 
                    AND (fs.user_id = '$user_id' 
                         OR (fs.status = 'approved' AND u.role = 'admin')
                         OR (fs.status = 'approved' AND (fs.visibility = 'everyone' OR fs.visibility IS NULL)))";
    } else if ($user_role === 'admin') {
        // Admins can see any set
        $sql_set = "SELECT * FROM flashcard_sets WHERE id = '$set_id'";
    } else {
        // If status column doesn't exist, check visibility and admin role
        $sql_set = "SELECT fs.*, u.role as creator_role
                    FROM flashcard_sets fs
                    INNER JOIN users u ON fs.user_id = u.id
                    WHERE fs.id = '$set_id' 
                    AND (fs.user_id = '$user_id' 
                         OR u.role = 'admin' 
                         OR fs.visibility = 'everyone' 
                         OR fs.visibility IS NULL)";
    }
    
    $result_set = mysqli_query($conn, $sql_set);
    
    if ($result_set && mysqli_num_rows($result_set) > 0) {
        $set = mysqli_fetch_assoc($result_set);
        $setTitle = $set['title'];
        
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
        
        // Get the first card (current question)
        if (count($flashcards) > 0) {
            $currentCard = $flashcards[0];
            $currentDefinition = htmlspecialchars($currentCard['definition'], ENT_QUOTES, 'UTF-8');
            $correctTerm = htmlspecialchars($currentCard['term'], ENT_QUOTES, 'UTF-8');
            
            // Create answer options: one correct term + 2-3 other terms from other cards
            $answerOptions = [$correctTerm]; // Start with correct answer
            
            // Get other terms from remaining cards
            $otherCards = array_slice($flashcards, 1); // Skip first card
            if (count($otherCards) > 0) {
                // Shuffle and take up to 2 more terms
                shuffle($otherCards);
                foreach ($otherCards as $otherCard) {
                    if (count($answerOptions) >= 3) break; // We want 3 options total
                    if (!empty($otherCard['term'])) {
                        $answerOptions[] = htmlspecialchars($otherCard['term'], ENT_QUOTES, 'UTF-8');
                    }
                }
            }
            
            // Fill up to 3 options if needed
            while (count($answerOptions) < 3) {
                $answerOptions[] = 'Option ' . count($answerOptions);
            }
            
            // Shuffle options but remember correct answer position
            $correctAnswerIndex = 0; // Original position
            shuffle($answerOptions);
            
            // Find new position of correct answer
            $correctAnswerPosition = array_search($correctTerm, $answerOptions);
            if ($correctAnswerPosition === false) {
                $correctAnswerPosition = 0; // Fallback
            }
        }
    }
}

include "../layouts/head.php"; ?>

<body class="dashboard-body">
    <!-- Top Header Bar -->
    <header class="dashboard-header">
        <div class="header-left">
            <div class="learn-logo-section">
                <div class="learn-logo">
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
                <div class="dropdown">
                    <button class="mode-dropdown-btn" type="button" id="learnModeDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="24" cy="24" r="18" stroke="#3b82f6" stroke-width="2" fill="none" stroke-dasharray="3 3" />
                            <circle cx="18" cy="24" r="2" fill="#3b82f6" />
                            <circle cx="30" cy="24" r="2" fill="#3b82f6" />
                            <line x1="18" y1="24" x2="24" y2="18" stroke="#3b82f6" stroke-width="2" />
                            <line x1="24" y1="18" x2="30" y2="24" stroke="#3b82f6" stroke-width="2" />
                        </svg>
                        <span>Learn</span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <ul class="mode-dropdown-menu dropdown-menu" aria-labelledby="learnModeDropdown">
                        <li><a class="mode-dropdown-item dropdown-item" href="flashcard-view.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>">
                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="8" y="12" width="20" height="24" rx="3" fill="#3b82f6" />
                                <rect x="20" y="8" width="20" height="24" rx="3" fill="#60a5fa" />
                            </svg>
                            <span>Flashcards</span>
                        </a></li>
                        <li><a class="mode-dropdown-item dropdown-item" href="learn.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>">
                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="24" cy="24" r="18" stroke="#3b82f6" stroke-width="2" fill="none" stroke-dasharray="3 3" />
                                <circle cx="18" cy="24" r="2" fill="#3b82f6" />
                                <circle cx="30" cy="24" r="2" fill="#3b82f6" />
                                <line x1="18" y1="24" x2="24" y2="18" stroke="#3b82f6" stroke-width="2" />
                                <line x1="24" y1="18" x2="30" y2="24" stroke="#3b82f6" stroke-width="2" />
                            </svg>
                            <span>Learn</span>
                        </a></li>
                        <li><a class="mode-dropdown-item dropdown-item" href="test.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>">
                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="8" y="8" width="28" height="36" rx="2" fill="#3b82f6" />
                                <rect x="12" y="14" width="20" height="4" rx="1" fill="#60a5fa" />
                                <rect x="12" y="22" width="20" height="4" rx="1" fill="#60a5fa" />
                                <rect x="12" y="30" width="16" height="4" rx="1" fill="#60a5fa" />
                            </svg>
                            <span>Test</span>
                        </a></li>
                        <li><a class="mode-dropdown-item dropdown-item" href="blocks.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>">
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
                        <li><a class="mode-dropdown-item dropdown-item" href="blast.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>">
                            <svg width="20" height="20" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M24 6 L28 16 L38 18 L30 26 L32 36 L24 32 L16 36 L18 26 L10 18 L20 16 Z" fill="#3b82f6" />
                                <circle cx="24" cy="20" r="3" fill="#60a5fa" />
                            </svg>
                            <span>Blast</span>
                        </a></li>
                        <li><a class="mode-dropdown-item dropdown-item" href="match.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>">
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
        <div class="header-center">
            <!-- Progress Bar -->
            <div class="learn-progress-container">
                <div class="learn-progress-line">
                    <div class="learn-progress-fill" id="progressFill"></div>
                    <div class="progress-badge progress-badge-current" id="currentProgress">1</div>
                    <div class="progress-badge progress-badge-total" id="totalProgress">4</div>
                </div>
            </div>
        </div>
        <div class="header-right">
            <button class="btn-trial" data-i18n="startFreeTrial">Start free trial</button>
            <button class="btn-settings">
                <i class="bi bi-gear"></i>
            </button>
            <button class="btn-close-learn" onclick="window.location.href='flashcard-view.php<?php echo $set_id ? '?set_id=' . $set_id : ''; ?>'">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </header>

    <!-- Main Content -->
    <main class="learn-main">
        <!-- Question Card - Centered at Top -->
        <div class="learn-container" id="questionCard">
            <div class="learn-card" style="width: 100%;">
                <div class="learn-question-section">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <h3 class="question-label mb-0" data-i18n="definition">Definition</h3>
                        <button class="btn-speaker" type="button">
                            <i class="bi bi-volume-up-fill"></i>
                        </button>
                    </div>
                    <p class="question-text" id="questionText"><?php echo isset($currentDefinition) && !empty($currentDefinition) ? htmlspecialchars($currentDefinition, ENT_QUOTES, 'UTF-8') : 'Loading question...'; ?></p>
                </div>

                <div class="learn-answers-section">
                    <h3 class="answers-label" id="answersLabel" data-i18n="chooseAnswer">Choose an answer</h3>
                    <div class="answers-list" id="answersList">
                        <!-- Answer buttons will be dynamically generated by JavaScript -->
                    </div>
                </div>

                <div class="learn-footer">
                    <button class="btn-flip-card">
                        <i class="bi bi-arrow-up-right-square"></i>
                    </button>
                    <button class="btn-dont-know">
                        <i class="bi bi-bookmark"></i>
                        <span data-i18n="dontKnow">Don't know?</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Completion Card -->
        <div class="learn-container" id="completionCard" style="display: none;">
            <div class="completion-card">
                <h1 class="completion-heading">Going strong. You can do this!</h1>
                <p class="completion-progress-text">Total set progress: <span id="progressPercentage">0%</span></p>

                <div class="completion-progress-bar-container">
                    <div class="completion-progress-bar">
                        <div class="completion-progress-fill" id="completionProgressFill"></div>
                    </div>
                    <div class="completion-badges-wrapper">
                        <div class="completion-badge completion-badge-correct" id="correctBadge">
                            <span class="badge-number" id="correctCount">0</span>
                            <span class="badge-label">Correct</span>
                        </div>
                        <div class="completion-badge completion-badge-total" id="totalBadge">
                            <span class="badge-number" id="totalCount">0</span>
                            <span class="badge-label">Total questions</span>
                        </div>
                    </div>
                </div>

                <div class="terms-studied-section">
                    <h3 class="terms-studied-heading">Terms studied in this round</h3>
                    <div class="terms-list" id="termsList">
                        <!-- Terms will be dynamically added here -->
                    </div>
                </div>

                <div class="completion-footer">
                    <p class="press-key-text">Press any key to continue</p>
                    <button class="btn-continue" onclick="restartQuiz()">Continue</button>
                </div>
            </div>
        </div>

        <!-- Advertisement Section - At the bottom -->
        <?php
        if (!function_exists('displayAdvertisement')) {
            require_once '../includes/get_advertisement.php';
        }
        displayAdvertisement('learn_page_banner');
        ?>
    </main>

    <!-- Pass PHP data to JavaScript -->
    <script>
        // Pass flashcards data to JavaScript
        const learnFlashcardsData = <?php echo json_encode($flashcards, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        window.flashcardsData = learnFlashcardsData;
        window.currentSetId = <?php echo $set_id ? $set_id : 'null'; ?>;
        window.currentCardIndex = 0;
        
        // Convert flashcards to questions format for learn.js
        if (learnFlashcardsData && learnFlashcardsData.length > 0) {
            window.questions = [];
            
            learnFlashcardsData.forEach((flashcard, index) => {
                // Create question object: definition as question, term as correct answer
                const question = {
                    question: flashcard.definition || flashcard.term || 'No definition provided',
                    answers: [],
                    correctAnswer: 1,
                    type: 'multiple',
                    originalTerm: flashcard.term || '',
                    originalDefinition: flashcard.definition || ''
                };
                
                // Add correct answer (term)
                if (flashcard.term && flashcard.term.trim()) {
                    question.answers.push(flashcard.term.trim());
                } else {
                    question.answers.push('No term provided');
                }
                
                // Add wrong answers from other flashcards
                const otherCards = learnFlashcardsData.filter((c, i) => i !== index && c.term && c.term.trim());
                if (otherCards.length > 0) {
                    const shuffled = [...otherCards].sort(() => Math.random() - 0.5);
                    shuffled.slice(0, 2).forEach(c => {
                        if (question.answers.length < 3 && c.term && c.term.trim()) {
                            question.answers.push(c.term.trim());
                        }
                    });
                }
                
                // Fill up to 3 answers if needed
                while (question.answers.length < 3) {
                    question.answers.push(`Option ${question.answers.length + 1}`);
                }
                
                // Shuffle answers but keep track of correct answer position
                const correctAnswer = question.answers[0];
                const shuffledAnswers = [...question.answers].sort(() => Math.random() - 0.5);
                const correctIndex = shuffledAnswers.indexOf(correctAnswer);
                question.answers = shuffledAnswers;
                question.correctAnswer = correctIndex + 1;
                
                window.questions.push(question);
            });
            
            console.log('Questions created from PHP data:', window.questions.length);
        } else {
            window.questions = [];
            console.warn('No flashcards data available');
        }
        
        console.log('PHP Data loaded:', {
            flashcards: learnFlashcardsData,
            questions: window.questions,
            set_id: window.currentSetId
        });
        
        // Store our selectAnswer function first
        const ourSelectAnswer = function(btn, answerNumber) {
            console.log('selectAnswer called with:', answerNumber, btn);
            
            // Prevent multiple clicks
            if (btn && btn.disabled) {
                console.log('Button already disabled');
                return;
            }
            
            // Disable all answer buttons
            const allAnswers = document.querySelectorAll('.answer-btn');
            allAnswers.forEach(answer => {
                answer.disabled = true;
                answer.classList.remove('selected', 'correct', 'incorrect');
            });
            
            // Mark selected
            if (btn) {
                btn.classList.add('selected');
            }
            
            // Get current question
            const currentIndex = window.currentQuestionIndex || 0;
            const currentQuestion = window.questions ? window.questions[currentIndex] : null;
            if (!currentQuestion) {
                console.error('No current question found. Index:', currentIndex, 'Questions:', window.questions);
                return;
            }
            
            const selectedAnswerText = currentQuestion.answers[answerNumber - 1];
            const isCorrect = answerNumber === currentQuestion.correctAnswer;
            
            console.log('Answer check:', {
                selected: answerNumber,
                correct: currentQuestion.correctAnswer,
                isCorrect: isCorrect
            });
            
            // Show result after delay
            setTimeout(() => {
                if (isCorrect) {
                    if (btn) {
                        btn.classList.add('correct');
                        btn.classList.remove('selected');
                    }
                    if (window.correctAnswers === undefined) {
                        window.correctAnswers = 0;
                    }
                    window.correctAnswers = window.correctAnswers + 1;
                } else {
                    if (btn) {
                        btn.classList.add('incorrect');
                        btn.classList.remove('selected');
                    }
                    // Show correct answer
                    const correctAnswerBtn = allAnswers[currentQuestion.correctAnswer - 1];
                    if (correctAnswerBtn) {
                        correctAnswerBtn.classList.add('correct');
                    }
                }
                
                // Store answered question
                if (!window.answeredQuestions) {
                    window.answeredQuestions = [];
                }
                window.answeredQuestions.push({
                    question: currentQuestion.question,
                    selectedAnswer: selectedAnswerText,
                    isCorrect: isCorrect
                });
                
                // Move to next question after delay
                setTimeout(() => {
                    const nextIndex = currentIndex + 1;
                    console.log('Moving to next question, index:', nextIndex);
                    console.log('loadQuestion available:', typeof window.loadQuestion);
                    
                    if (window.loadQuestion && typeof window.loadQuestion === 'function') {
                        window.loadQuestion(nextIndex);
                    } else {
                        console.error('loadQuestion function not available');
                        // Try to reload the page or show error
                        alert('Error loading next question. Please refresh the page.');
                    }
                }, 1500);
            }, 500);
        };
        
        // Set our selectAnswer initially
        window.selectAnswer = ourSelectAnswer;
        
        // Re-apply our selectAnswer after learn.js loads (if it gets overridden)
        window.addEventListener('load', function() {
            setTimeout(function() {
                console.log('Re-applying selectAnswer after page load');
                window.selectAnswer = ourSelectAnswer;
            }, 100);
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                console.log('Re-applying selectAnswer after DOMContentLoaded');
                window.selectAnswer = ourSelectAnswer;
            }, 300);
        });
        
        // Load question function - handles loading any question by index
        window.loadQuestion = function(index) {
            console.log('loadQuestion called with index:', index);
            
            if (!window.questions || window.questions.length === 0) {
                console.warn('No questions available');
                return;
            }
            
            // Check if all questions completed
            if (index >= window.questions.length) {
                console.log('All questions completed - showing completion screen');
                // Show completion screen
                const questionCard = document.getElementById('questionCard');
                const completionCard = document.getElementById('completionCard');
                if (questionCard) questionCard.style.display = 'none';
                if (completionCard) {
                    completionCard.style.display = 'block';
                    
                    // Update completion stats
                    const finalCorrectAnswers = window.correctAnswers || 0;
                    const finalTotalQuestions = window.totalQuestions || window.questions.length;
                    const percentage = finalTotalQuestions > 0 ? Math.round((finalCorrectAnswers / finalTotalQuestions) * 100) : 0;
                    
                    const progressPercentageEl = document.getElementById('progressPercentage');
                    const correctCountEl = document.getElementById('correctCount');
                    const totalCountEl = document.getElementById('totalCount');
                    const completionProgressFillEl = document.getElementById('completionProgressFill');
                    const termsListEl = document.getElementById('termsList');
                    
                    if (progressPercentageEl) progressPercentageEl.textContent = percentage + '%';
                    if (correctCountEl) correctCountEl.textContent = finalCorrectAnswers;
                    if (totalCountEl) totalCountEl.textContent = finalTotalQuestions;
                    
                    if (completionProgressFillEl) {
                        const percentageWidth = finalTotalQuestions > 0 ? (finalCorrectAnswers / finalTotalQuestions) * 100 : 0;
                        completionProgressFillEl.style.width = percentageWidth + '%';
                    }
                    
                    // Display terms studied
                    if (termsListEl && window.answeredQuestions) {
                        termsListEl.innerHTML = '';
                        window.answeredQuestions.forEach((item) => {
                            const termItem = document.createElement('div');
                            termItem.className = 'term-item';
                            termItem.innerHTML = `
                                <div class="term-left">
                                    <span class="term-text">${item.question}</span>
                                </div>
                                <div class="term-right">
                                    <span class="term-answer">${item.selectedAnswer}</span>
                                    <button class="btn-term-icon" type="button">
                                        <i class="bi bi-star"></i>
                                    </button>
                                    <button class="btn-term-icon" type="button">
                                        <i class="bi bi-volume-up"></i>
                                    </button>
                                </div>
                            `;
                            termsListEl.appendChild(termItem);
                        });
                    }
                }
                return;
            }
            
            const question = window.questions[index];
            if (!question) {
                console.error('Question not found at index:', index);
                return;
            }
            
            const questionTextEl = document.getElementById('questionText');
            const answersListEl = document.getElementById('answersList');
            
            if (!questionTextEl || !answersListEl) {
                console.warn('Required elements not found');
                return;
            }
            
            // Update current question index
            window.currentQuestionIndex = index;
            
            // Display question definition
            questionTextEl.textContent = question.question;
            
            // Create answer buttons
            answersListEl.innerHTML = '';
            if (question.answers && question.answers.length > 0) {
                question.answers.forEach((answer, idx) => {
                    const answerBtn = document.createElement('button');
                    answerBtn.className = 'answer-btn';
                    answerBtn.type = 'button';
                    answerBtn.setAttribute('data-answer-index', idx + 1);
                    answerBtn.style.display = 'flex';
                    answerBtn.style.cursor = 'pointer';
                    answerBtn.disabled = false;
                    
                    const numberSpan = document.createElement('span');
                    numberSpan.className = 'answer-number';
                    numberSpan.textContent = idx + 1;
                    
                    const textSpan = document.createElement('span');
                    textSpan.className = 'answer-text';
                    textSpan.textContent = answer;
                    
                    answerBtn.appendChild(numberSpan);
                    answerBtn.appendChild(textSpan);
                    
                    // Add click handler
                    const answerIndex = idx + 1;
                    
                    // Add both event listener and inline onclick as backup
                    answerBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        console.log('Answer button clicked:', answerIndex);
                        if (typeof window.selectAnswer === 'function') {
                            window.selectAnswer(this, answerIndex);
                        } else {
                            console.error('selectAnswer function not available');
                        }
                    });
                    
                    // Also add inline onclick as backup
                    answerBtn.setAttribute('onclick', `window.selectAnswer(this, ${answerIndex}); return false;`);
                    
                    answersListEl.appendChild(answerBtn);
                });
            }
            
            // Update progress
            const currentProgressEl = document.getElementById('currentProgress');
            const totalProgressEl = document.getElementById('totalProgress');
            const progressFillEl = document.getElementById('progressFill');
            const progressLineEl = document.querySelector('.learn-progress-line');
            
            if (currentProgressEl) currentProgressEl.textContent = index + 1;
            if (totalProgressEl) totalProgressEl.textContent = window.questions.length;
            
            // Update progress bar
            if (progressFillEl && progressLineEl && currentProgressEl) {
                setTimeout(() => {
                    const lineWidth = progressLineEl.offsetWidth;
                    const badgeWidth = 32;
                    const currentQuestion = index + 1;
                    const totalQuestions = window.questions.length;
                    
                    const position = totalQuestions > 1
                        ? ((currentQuestion - 1) / (totalQuestions - 1)) * (lineWidth - badgeWidth) + (badgeWidth / 2)
                        : badgeWidth / 2;
                    
                    progressFillEl.style.width = position + 'px';
                    currentProgressEl.style.left = position + 'px';
                }, 10);
            }
            
            console.log('Question loaded:', index + 1, 'of', window.questions.length);
        };
        
        // Load first question immediately if available
        function loadFirstQuestion() {
            if (!window.questions || window.questions.length === 0) {
                console.warn('No questions available');
                return;
            }
            
            // Initialize game variables
            window.currentQuestionIndex = 0;
            window.correctAnswers = 0;
            window.answeredQuestions = [];
            window.totalQuestions = window.questions.length;
            
            // Load first question
            window.loadQuestion(0);
        }
        
        // Restart quiz function
        window.restartQuiz = function() {
            window.currentQuestionIndex = 0;
            window.correctAnswers = 0;
            window.answeredQuestions = [];
            
            const questionCard = document.getElementById('questionCard');
            const completionCard = document.getElementById('completionCard');
            if (questionCard) questionCard.style.display = 'block';
            if (completionCard) completionCard.style.display = 'none';
            
            if (window.loadQuestion) {
                window.loadQuestion(0);
            }
        };
        
        // Listen for custom event as fallback
        document.addEventListener('loadNextQuestion', function(e) {
            console.log('loadNextQuestion event received:', e.detail);
            if (e.detail && e.detail.index !== undefined && window.loadQuestion) {
                window.loadQuestion(e.detail.index);
            }
        });
        
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(loadFirstQuestion, 200);
            });
        } else {
            // DOM already loaded
            setTimeout(loadFirstQuestion, 200);
        }
        
        // Ensure functions are available immediately (before learn.js loads)
        console.log('Functions initialized:', {
            selectAnswer: typeof window.selectAnswer,
            loadQuestion: typeof window.loadQuestion,
            restartQuiz: typeof window.restartQuiz
        });
    </script>

    <!-- Bootstrap JS -->
   <?php include "../layouts/script.php"; ?>