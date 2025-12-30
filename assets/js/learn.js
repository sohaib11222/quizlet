// Learn Page JavaScript

// Expose selectAnswer immediately
window.selectAnswer = function (btn, answerNumber) {
    console.log('selectAnswer called with:', answerNumber, btn);

    // Prevent multiple clicks
    if (btn.disabled) {
        console.log('Button already disabled');
        return;
    }

    // Disable all answer buttons
    const allAnswers = document.querySelectorAll('.answer-btn');
    console.log('Found answer buttons:', allAnswers.length);
    allAnswers.forEach(answer => {
        answer.disabled = true;
        answer.classList.remove('selected', 'correct', 'incorrect');
    });

    // Mark selected
    btn.classList.add('selected');
    console.log('Button marked as selected');

    // Get current question
    const currentQuestion = window.questions ? window.questions[window.currentQuestionIndex || 0] : null;
    if (!currentQuestion) {
        console.error('No current question found. Index:', window.currentQuestionIndex, 'Questions:', window.questions);
        return;
    }

    console.log('Current question:', currentQuestion);
    const selectedAnswerText = currentQuestion.answers[answerNumber - 1];
    console.log('Selected answer text:', selectedAnswerText);

    // Simulate answer check
    setTimeout(() => {
        const isCorrect = answerNumber === currentQuestion.correctAnswer;

        if (isCorrect) {
            btn.classList.add('correct');
            btn.classList.remove('selected');
            // Increment correct answers count
            if (window.correctAnswers === undefined) {
                window.correctAnswers = 0;
            }
            window.correctAnswers = window.correctAnswers + 1;
        } else {
            btn.classList.add('incorrect');
            btn.classList.remove('selected');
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
            console.log('=== MOVING TO NEXT QUESTION ===');
            console.log('window.loadQuestion type:', typeof window.loadQuestion);
            console.log('Current index before increment:', window.currentQuestionIndex);
            console.log('Total questions:', window.totalQuestions);

            // Try multiple ways to call loadQuestion
            let loadQuestionFunc = window.loadQuestion;

            // If not available, try to find it in the global scope
            if (!loadQuestionFunc || typeof loadQuestionFunc !== 'function') {
                console.warn('window.loadQuestion not found, trying alternative...');
                // Try to trigger it via a custom event
                const event = new CustomEvent('loadNextQuestion', {
                    detail: { index: (window.currentQuestionIndex || 0) + 1 }
                });
                document.dispatchEvent(event);
                return;
            }

            window.currentQuestionIndex = (window.currentQuestionIndex || 0) + 1;
            console.log('New index:', window.currentQuestionIndex);
            console.log('Calling loadQuestion...');

            try {
                loadQuestionFunc(window.currentQuestionIndex);
                console.log('loadQuestion called successfully');
            } catch (error) {
                console.error('Error calling loadQuestion:', error);
                console.error('Stack trace:', error.stack);
            }
        }, 1500);
    }, 500);
};

// Sample questions data (fallback)
let questions = [
    {
        question: "Est debitis qui beat.",
        answers: [
            "Dolor vitae ut quo c.",
            "Excepturi exercitati.",
            "Deleniti soluta duis."
        ],
        correctAnswer: 1
    },
    {
        question: "Irure dicta consequa.",
        answers: [
            "Similique et beatae .",
            "Quisquam dignissimos."
        ],
        correctAnswer: 1
    },
    {
        question: "Question 3 text here.",
        answers: [
            "Answer 1 for question 3",
            "Answer 2 for question 3",
            "Answer 3 for question 3"
        ],
        correctAnswer: 1
    },
    {
        question: "What is the capital of France?",
        answers: [
            "Paris",
            "London",
            "Berlin"
        ],
        correctAnswer: 1
    },
    {
        question: "Write the answer: What is 2 + 2?",
        type: "written",
        correctAnswer: "4"
    },
    {
        question: "Quisquam voluptatem quia.",
        answers: [
            "Voluptas et consequatur.",
            "Doloremque eos autem.",
            "Nobis tempora voluptas."
        ],
        correctAnswer: 2
    }
];

// Load flashcards from database
async function loadFlashcardsFromDatabase(setId) {
    if (!setId) return false;

    try {
        const response = await fetch(`../../../backend/flashcards/get_sets.php?set_id=${setId}`);
        const data = await response.json();

        if (!data.success || !data.set || !data.set.flashcards || data.set.flashcards.length === 0) {
            console.log('No flashcards found in database for set:', setId);
            return false;
        }

        const flashcardSet = data.set;
        console.log('Flashcard set loaded:', flashcardSet);
        console.log('Number of flashcards:', flashcardSet.flashcards ? flashcardSet.flashcards.length : 0);

        // Convert flashcards to questions format
        questions = [];

        flashcardSet.flashcards.forEach((card, index) => {
            console.log(`Processing card ${index}:`, {
                term: card.term,
                definition: card.definition,
                hasTerm: !!card.term,
                hasDefinition: !!card.definition
            });

            // Create multiple choice question from flashcard
            // Use definition as question and term as correct answer
            const question = {
                question: card.definition || card.term || 'No definition provided',
                answers: [],
                correctAnswer: 1,
                type: 'multiple',
                originalTerm: card.term || '',
                originalDefinition: card.definition || ''
            };

            // Add correct answer (term)
            if (card.term && card.term.trim()) {
                question.answers.push(card.term.trim());
            } else {
                question.answers.push('No term provided');
            }

            // Add some dummy answers from other cards
            const otherCards = flashcardSet.flashcards.filter((c, i) => i !== index && c.term && c.term.trim());
            if (otherCards.length > 0) {
                // Add 1-2 random terms from other cards as wrong answers
                const shuffled = [...otherCards].sort(() => 0.5 - Math.random());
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
            const shuffledAnswers = [...question.answers].sort(() => 0.5 - Math.random());
            const correctIndex = shuffledAnswers.indexOf(correctAnswer);
            question.answers = shuffledAnswers;
            question.correctAnswer = correctIndex + 1;

            console.log('Created question:', {
                question: question.question,
                answers: question.answers,
                correctAnswer: question.correctAnswer,
                answersCount: question.answers.length
            });

            questions.push(question);
        });

        console.log('Total questions created:', questions.length);
        console.log('Sample questions:', questions.slice(0, 2));

        if (questions.length === 0) {
            console.error('No questions were created!');
            return false;
        }

        return true;
    } catch (error) {
        console.error('Error loading flashcards from database:', error);
        return false;
    }
}

// Load flashcards from localStorage if available (fallback)
function loadFlashcardsFromStorage() {
    const setId = localStorage.getItem('currentFlashcardSetId');
    if (!setId) return false;

    const flashcardSets = JSON.parse(localStorage.getItem('flashcardSets') || '[]');
    const flashcardSet = flashcardSets.find(set => set.id === setId);

    if (!flashcardSet || !flashcardSet.flashcards || flashcardSet.flashcards.length === 0) {
        return false;
    }

    // Convert flashcards to questions format
    questions = flashcardSet.flashcards.map((card, index) => {
        // Create multiple choice question from flashcard
        // Use definition as question and term as correct answer
        const question = {
            question: card.definition || card.term,
            answers: [],
            correctAnswer: 1,
            type: 'multiple'
        };

        // Add correct answer
        question.answers.push(card.term);

        // Add some dummy answers (in real app, you'd generate better distractors)
        const otherCards = flashcardSet.flashcards.filter((c, i) => i !== index);
        if (otherCards.length > 0) {
            // Add 1-2 random terms from other cards as wrong answers
            const shuffled = otherCards.sort(() => 0.5 - Math.random());
            shuffled.slice(0, 2).forEach(c => {
                if (question.answers.length < 3) {
                    question.answers.push(c.term);
                }
            });
        }

        // Fill up to 3 answers if needed
        while (question.answers.length < 3) {
            question.answers.push(`Option ${question.answers.length + 1}`);
        }

        return question;
    });

    return true;
}

document.addEventListener('DOMContentLoaded', async function () {
    console.log('Learn page DOMContentLoaded');

    // Check if PHP data is available (data loaded from PHP)
    let loadedFromPHP = false;
    if (window.flashcardsData && window.flashcardsData.length > 0) {
        console.log('Using PHP-loaded flashcards data:', window.flashcardsData.length);
        // Convert PHP flashcards to questions format
        questions = [];
        window.flashcardsData.forEach((card, index) => {
            const question = {
                question: card.definition || card.term || 'No definition provided',
                answers: [],
                correctAnswer: 1,
                type: 'multiple',
                originalTerm: card.term || '',
                originalDefinition: card.definition || ''
            };

            // Add correct answer (term)
            if (card.term && card.term.trim()) {
                question.answers.push(card.term.trim());
            } else {
                question.answers.push('No term provided');
            }

            // Add other terms from other cards as wrong answers
            const otherCards = window.flashcardsData.filter((c, i) => i !== index && c.term && c.term.trim());
            if (otherCards.length > 0) {
                const shuffled = [...otherCards].sort(() => 0.5 - Math.random());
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
            const shuffledAnswers = [...question.answers].sort(() => 0.5 - Math.random());
            const correctIndex = shuffledAnswers.indexOf(correctAnswer);
            question.answers = shuffledAnswers;
            question.correctAnswer = correctIndex + 1;

            questions.push(question);
        });
        loadedFromPHP = true;
        console.log('Converted PHP data to questions:', questions.length);
    }

    // Get set_id from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const setId = urlParams.get('set_id');

    let loadedFromDatabase = false;
    let loadedFromStorage = false;

    // Try to load flashcards from database first (if set_id in URL and not loaded from PHP)
    if (!loadedFromPHP && setId) {
        console.log('Loading flashcards from database with set_id:', setId);
        loadedFromDatabase = await loadFlashcardsFromDatabase(setId);
        console.log('Loaded from database:', loadedFromDatabase);
    }

    // If not loaded from database or PHP, try localStorage as fallback
    if (!loadedFromDatabase && !loadedFromPHP) {
        loadedFromStorage = loadFlashcardsFromStorage();
        console.log('Loaded from storage:', loadedFromStorage);
    }

    // Expose questions to window
    window.questions = questions;
    console.log('Questions loaded:', window.questions.length);

    let currentQuestionIndex = 0;
    let correctAnswers = 0;
    let answeredQuestions = [];
    let totalQuestions = questions.length;

    // Expose variables to window
    window.currentQuestionIndex = currentQuestionIndex;
    window.correctAnswers = correctAnswers;
    window.answeredQuestions = answeredQuestions;
    const currentProgressEl = document.getElementById('currentProgress');
    const totalProgressEl = document.getElementById('totalProgress');
    const questionTextEl = document.getElementById('questionText');
    const answersListEl = document.getElementById('answersList');
    const questionCard = document.getElementById('questionCard');
    const completionCard = document.getElementById('completionCard');

    // Update total questions if loaded from database or storage
    if (loadedFromDatabase || loadedFromStorage) {
        totalQuestions = questions.length;
        window.questions = questions; // Update window.questions
        console.log('Updated questions:', window.questions.length, 'from', loadedFromDatabase ? 'database' : 'storage');
    }

    // Always ensure window.questions is set and up to date
    window.questions = questions;

    // Update window variables
    window.currentQuestionIndex = currentQuestionIndex;
    window.totalQuestions = totalQuestions;

    console.log('Final questions count:', window.questions.length);
    console.log('First question:', window.questions[0]);

    // Initialize progress
    function updateProgress() {
        const currentQuestion = currentQuestionIndex + 1;
        if (currentProgressEl) {
            currentProgressEl.textContent = currentQuestion;
        }
        if (totalProgressEl) {
            totalProgressEl.textContent = totalQuestions;
        }

        // Update progress fill and badge position
        setTimeout(() => {
            const progressFillEl = document.getElementById('progressFill');
            const progressLineEl = document.querySelector('.learn-progress-line');
            if (progressFillEl && progressLineEl && currentProgressEl) {
                const lineWidth = progressLineEl.offsetWidth;
                const badgeWidth = 32;

                // Calculate badge position: distribute badges evenly along the line
                // For question 1 of 4: position at 0% (left edge)
                // For question 4 of 4: position at 100% (right edge)
                const position = totalQuestions > 1
                    ? ((currentQuestion - 1) / (totalQuestions - 1)) * (lineWidth - badgeWidth) + (badgeWidth / 2)
                    : badgeWidth / 2;

                // Green fill extends to the center of the current badge
                progressFillEl.style.width = position + 'px';
                currentProgressEl.style.left = position + 'px';
            }
        }, 10);
    }

    // Load question - expose to window immediately when defined
    window.loadQuestion = function loadQuestion(index) {
        console.log('loadQuestion called with index:', index);
        const questionsArray = window.questions || questions;

        if (index >= questionsArray.length) {
            // All questions completed - show completion screen
            console.log('All questions completed');
            setTimeout(() => {
                showCompletionScreen();
            }, 100);
            return;
        }

        const question = questionsArray[index];
        if (!question) {
            console.error('Question not found at index:', index);
            return;
        }

        console.log('Loading question:', question);
        currentQuestionIndex = index;
        window.currentQuestionIndex = index;

        // Update question text
        if (questionTextEl) {
            questionTextEl.textContent = question.question;
        }

        // Update answer label based on question type
        const answersLabelEl = document.getElementById('answersLabel');
        if (answersLabelEl) {
            if (question.type === 'written') {
                answersLabelEl.textContent = 'Type your answer';
            } else {
                answersLabelEl.textContent = 'Choose an answer';
            }
        }

        // Update answers based on question type
        if (!answersListEl) {
            console.error('answersListEl is null! Cannot create buttons.');
            return;
        }

        console.log('Clearing answersListEl and creating new buttons...');
        console.log('answersListEl before clear:', answersListEl);
        console.log('answersListEl display before:', answersListEl ? window.getComputedStyle(answersListEl).display : 'N/A');
        answersListEl.innerHTML = '';

        // Ensure answersListEl is visible
        answersListEl.style.display = 'flex';
        answersListEl.style.visibility = 'visible';
        answersListEl.style.opacity = '1';
        answersListEl.style.minHeight = '50px';

        if (question.type === 'written') {
            // Written question - show text input
            const writtenContainer = document.createElement('div');
            writtenContainer.className = 'written-answer-container';
            writtenContainer.innerHTML = `
                    <input type="text" class="written-answer-input" id="writtenAnswer" placeholder="Type your answer here..." autocomplete="off">
                    <button class="btn-submit-answer" onclick="submitWrittenAnswer()">Submit</button>
                `;
            answersListEl.appendChild(writtenContainer);
            answersListEl.classList.remove('answers-horizontal');

            // Focus on input and allow Enter key to submit
            setTimeout(() => {
                const input = document.getElementById('writtenAnswer');
                if (input) {
                    input.focus();
                    input.addEventListener('keypress', function (e) {
                        if (e.key === 'Enter') {
                            submitWrittenAnswer();
                        }
                    });
                }
            }, 100);
        } else {
            // Multiple choice question
            console.log('=== CREATING ANSWER BUTTONS ===');
            console.log('Question object:', question);
            console.log('Question text:', question.question);
            console.log('Answers array:', question.answers);
            console.log('Answers length:', question.answers ? question.answers.length : 0);
            console.log('answersListEl:', answersListEl);

            if (!question.answers || question.answers.length === 0) {
                console.error('❌ Question has no answers!', question);
                // Add default answers as fallback
                question.answers = ['Answer 1', 'Answer 2', 'Answer 3'];
                question.correctAnswer = 1;
                console.log('Added default answers:', question.answers);
            }

            console.log('About to create', question.answers.length, 'answer buttons');

            question.answers.forEach((answer, idx) => {
                const answerBtn = document.createElement('button');
                answerBtn.className = 'answer-btn';
                answerBtn.type = 'button';
                answerBtn.disabled = false;
                answerBtn.setAttribute('data-answer-index', idx + 1);
                answerBtn.style.cursor = 'pointer';
                answerBtn.style.pointerEvents = 'auto';
                answerBtn.style.display = 'flex';
                answerBtn.style.visibility = 'visible';
                answerBtn.style.opacity = '1';

                // Store answer index in closure
                const answerIndex = idx + 1;

                // Use a simpler, more direct approach
                answerBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('=== BUTTON CLICKED ===');
                    console.log('Answer index:', answerIndex);
                    console.log('Button element:', this);
                    console.log('selectAnswer function:', typeof window.selectAnswer);

                    if (typeof window.selectAnswer === 'function') {
                        try {
                            window.selectAnswer(this, answerIndex);
                        } catch (error) {
                            console.error('Error calling selectAnswer:', error);
                        }
                    } else {
                        console.error('selectAnswer is not a function!');
                        alert('Error: selectAnswer function not available');
                    }
                }, false);

                // Also add onclick as backup
                answerBtn.onclick = function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    console.log('onclick handler triggered');
                    if (typeof window.selectAnswer === 'function') {
                        window.selectAnswer(this, answerIndex);
                    }
                };

                // Create spans for number and text
                const numberSpan = document.createElement('span');
                numberSpan.className = 'answer-number';
                numberSpan.textContent = idx + 1;

                const textSpan = document.createElement('span');
                textSpan.className = 'answer-text';
                textSpan.textContent = answer || 'Empty answer';

                answerBtn.appendChild(numberSpan);
                answerBtn.appendChild(textSpan);

                console.log(`Creating button ${idx + 1} with text: "${answer}"`);
                console.log('Button HTML:', answerBtn.outerHTML);
                console.log('Button computed styles:', {
                    display: window.getComputedStyle(answerBtn).display,
                    visibility: window.getComputedStyle(answerBtn).visibility,
                    opacity: window.getComputedStyle(answerBtn).opacity
                });

                if (!answersListEl) {
                    console.error('❌ answersListEl is null! Cannot append button.');
                    return;
                }

                answersListEl.appendChild(answerBtn);
                console.log(`Button ${idx + 1} appended. Total children:`, answersListEl.children.length);

                // Force visibility check
                setTimeout(() => {
                    const isVisible = answerBtn.offsetParent !== null;
                    const computedDisplay = window.getComputedStyle(answerBtn).display;
                    const computedVisibility = window.getComputedStyle(answerBtn).visibility;
                    console.log(`Button ${idx + 1} visibility check:`, {
                        offsetParent: answerBtn.offsetParent !== null,
                        display: computedDisplay,
                        visibility: computedVisibility,
                        height: answerBtn.offsetHeight,
                        width: answerBtn.offsetWidth
                    });

                    if (!isVisible || computedDisplay === 'none' || computedVisibility === 'hidden') {
                        console.warn(`Button ${idx + 1} is not visible! Forcing display...`);
                        answerBtn.style.display = 'flex';
                        answerBtn.style.visibility = 'visible';
                        answerBtn.style.opacity = '1';
                    }
                }, 10);
            });

            // Ensure answersListEl is visible after all buttons are added
            if (answersListEl) {
                answersListEl.style.display = 'flex';
                answersListEl.style.visibility = 'visible';
                answersListEl.style.opacity = '1';
                answersListEl.style.minHeight = '50px';

                // Force a reflow
                void answersListEl.offsetHeight;

                // Immediate check and emergency button creation
                const existingButtons = answersListEl.querySelectorAll('.answer-btn');
                console.log('Immediate check - buttons in answersListEl:', existingButtons.length);

                if (existingButtons.length === 0 && question.answers && question.answers.length > 0) {
                    console.error('❌ CRITICAL: No buttons found immediately after creation! Creating emergency buttons NOW...');
                    question.answers.forEach((answer, idx) => {
                        const answerBtn = document.createElement('button');
                        answerBtn.className = 'answer-btn';
                        answerBtn.type = 'button';
                        answerBtn.style.cssText = 'display: flex !important; visibility: visible !important; opacity: 1 !important; background: #0A092D !important; border: 1px solid #6b7280 !important;';
                        answerBtn.innerHTML = `
                            <span class="answer-number">${idx + 1}</span>
                            <span class="answer-text">${answer || 'Empty answer'}</span>
                        `;
                        answerBtn.onclick = () => window.selectAnswer(answerBtn, idx + 1);
                        answersListEl.appendChild(answerBtn);
                    });
                    console.log('Emergency buttons created immediately:', answersListEl.children.length);
                }

                // Final check after a delay
                setTimeout(() => {
                    const finalButtons = answersListEl.querySelectorAll('.answer-btn');
                    console.log('Final check - buttons in answersListEl:', finalButtons.length);
                    if (finalButtons.length === 0 && question.answers && question.answers.length > 0) {
                        console.error('❌ CRITICAL: Still no buttons after delay! Creating emergency buttons again...');
                        question.answers.forEach((answer, idx) => {
                            const answerBtn = document.createElement('button');
                            answerBtn.className = 'answer-btn';
                            answerBtn.type = 'button';
                            answerBtn.style.cssText = 'display: flex !important; visibility: visible !important; opacity: 1 !important; background: #0A092D !important; border: 1px solid #6b7280 !important;';
                            answerBtn.innerHTML = `
                                <span class="answer-number">${idx + 1}</span>
                                <span class="answer-text">${answer || 'Empty answer'}</span>
                            `;
                            answerBtn.onclick = () => window.selectAnswer(answerBtn, idx + 1);
                            answersListEl.appendChild(answerBtn);
                        });
                        console.log('Emergency buttons created after delay:', answersListEl.children.length);
                    }
                }, 200);
            }

            console.log('✅ Answer buttons creation complete!');
            console.log('Total buttons created:', answersListEl.children.length);
            console.log('answersListEl.innerHTML preview:', answersListEl.innerHTML.substring(0, 200));

            // Force a reflow to ensure buttons are visible
            answersListEl.offsetHeight;

            // Verify buttons are in DOM
            const verifyButtons = document.querySelectorAll('#answersList .answer-btn');
            console.log('Verified buttons in DOM:', verifyButtons.length);

            if (verifyButtons.length === 0) {
                console.error('❌ CRITICAL: Buttons were appended but not found in DOM!');
                console.error('answersListEl:', answersListEl);
                console.error('answersListEl.parentElement:', answersListEl.parentElement);
            }

            // Update layout class based on number of answers
            if (question.answers.length === 2) {
                answersListEl.classList.add('answers-horizontal');
            } else {
                answersListEl.classList.remove('answers-horizontal');
            }
        }

        updateProgress();
    }

    // Initialize
    console.log('=== INITIALIZING LEARN PAGE ===');
    console.log('Questions available:', window.questions ? window.questions.length : 0);
    console.log('selectAnswer function available:', typeof window.selectAnswer);
    console.log('loadQuestion function available:', typeof loadQuestion);

    // Verify elements exist
    console.log('questionTextEl:', questionTextEl ? 'Found' : 'NOT FOUND');
    console.log('answersListEl:', answersListEl ? 'Found' : 'NOT FOUND');
    console.log('questionCard:', questionCard ? 'Found' : 'NOT FOUND');

    // Attach event listeners to PHP-generated answer buttons if they exist
    if (loadedFromPHP && answersListEl) {
        const existingButtons = answersListEl.querySelectorAll('.answer-btn');
        console.log('Found PHP-generated buttons:', existingButtons.length);
        existingButtons.forEach((btn, index) => {
            const answerIndex = index + 1;
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('PHP-generated button clicked:', answerIndex);
                if (typeof window.selectAnswer === 'function') {
                    window.selectAnswer(this, answerIndex);
                }
            });
        });
    }

    // Load first question
    if (window.questions && window.questions.length > 0) {
        console.log('=== LOADING FIRST QUESTION ===');
        console.log('Questions available:', window.questions.length);
        console.log('First question:', window.questions[0]);
        console.log('First question answers:', window.questions[0]?.answers);
        console.log('First question answers length:', window.questions[0]?.answers?.length);
        console.log('answersListEl exists:', !!answersListEl);

        // Ensure first question has answers
        if (!window.questions[0].answers || window.questions[0].answers.length === 0) {
            console.warn('First question has no answers! Adding default answers...');
            window.questions[0].answers = ['Answer 1', 'Answer 2', 'Answer 3'];
            window.questions[0].correctAnswer = 1;
        }

        // If data was loaded from PHP, buttons are already in DOM, so we don't need to call loadQuestion
        if (!loadedFromPHP) {
            // Small delay to ensure DOM is ready
            setTimeout(() => {
                if (typeof window.loadQuestion === 'function') {
                    console.log('Calling loadQuestion(0)...');
                    window.loadQuestion(0);
                    updateProgress();

                    // Double-check buttons after a short delay
                    setTimeout(() => {
                        const buttons = document.querySelectorAll('#answersList .answer-btn');
                        console.log('Buttons found after loadQuestion:', buttons.length);
                        if (buttons.length === 0) {
                            console.error('❌ NO BUTTONS FOUND! Creating emergency buttons...');
                            if (answersListEl && window.questions[0] && window.questions[0].answers) {
                                window.questions[0].answers.forEach((ans, i) => {
                                    const btn = document.createElement('button');
                                    btn.className = 'answer-btn';
                                    btn.type = 'button';
                                    btn.style.display = 'flex';
                                    btn.style.visibility = 'visible';
                                    btn.style.opacity = '1';
                                    btn.innerHTML = `<span class="answer-number">${i + 1}</span><span class="answer-text">${ans}</span>`;
                                    btn.onclick = () => window.selectAnswer(btn, i + 1);
                                    answersListEl.appendChild(btn);
                                });
                                console.log('Emergency buttons created:', answersListEl.children.length);
                            }
                        }
                    }, 500);
                } else {
                    console.error('loadQuestion function not available!');
                }

                // Verify buttons were created after a delay
                setTimeout(() => {
                    const buttons = document.querySelectorAll('.answer-btn');
                    const buttonsInList = document.querySelectorAll('#answersList .answer-btn');
                    console.log('=== BUTTON VERIFICATION ===');
                    console.log('Answer buttons found (all):', buttons.length);
                    console.log('Answer buttons in #answersList:', buttonsInList.length);
                    console.log('answersListEl children:', answersListEl ? answersListEl.children.length : 0);
                    console.log('answersListEl innerHTML length:', answersListEl ? answersListEl.innerHTML.length : 0);

                    if (buttons.length === 0) {
                        console.error('❌ NO BUTTONS CREATED!');
                        console.error('answersListEl:', answersListEl);
                        console.error('answersListEl.innerHTML:', answersListEl ? answersListEl.innerHTML : 'N/A');
                        console.error('Current question:', window.questions[0]);

                        // Try to manually create buttons
                        if (window.questions[0] && window.questions[0].answers && answersListEl) {
                            console.log('Attempting manual button creation...');
                            const q = window.questions[0];
                            q.answers.forEach((ans, i) => {
                                const btn = document.createElement('button');
                                btn.className = 'answer-btn';
                                btn.type = 'button';
                                btn.innerHTML = `<span class="answer-number">${i + 1}</span><span class="answer-text">${ans}</span>`;
                                btn.onclick = () => window.selectAnswer(btn, i + 1);
                                answersListEl.appendChild(btn);
                            });
                            console.log('Manually created', answersListEl.children.length, 'buttons');
                        }
                    } else {
                        console.log('✅ Buttons found!');
                        buttons.forEach((btn, idx) => {
                            console.log(`Button ${idx + 1}:`, {
                                text: btn.textContent.trim(),
                                visible: btn.offsetParent !== null,
                                disabled: btn.disabled,
                                className: btn.className
                            });
                        });
                    }
                }, 1000);
            }, 100);
        } else {
            // Data loaded from PHP - just update progress
            console.log('Data loaded from PHP, updating progress only');
            updateProgress();
        }

        // Verify buttons were created after a short delay
        setTimeout(() => {
            const buttons = document.querySelectorAll('.answer-btn');
            console.log('=== BUTTON VERIFICATION ===');
            console.log('Answer buttons found after load:', buttons.length);
            if (buttons.length === 0) {
                console.error('NO BUTTONS CREATED!');
                console.error('answersListEl:', answersListEl);
                console.error('answersListEl.innerHTML:', answersListEl ? answersListEl.innerHTML : 'N/A');
            } else {
                buttons.forEach((btn, idx) => {
                    console.log(`Button ${idx + 1}:`, {
                        element: btn,
                        onclick: typeof btn.onclick,
                        disabled: btn.disabled,
                        className: btn.className
                    });
                });
            }
        }, 1000);
    } else {
        console.error('No questions available to load');
        console.error('window.questions:', window.questions);
    }

    // Load theme
    function loadTheme() {
        const savedTheme = localStorage.getItem('theme') || 'dark';
        if (savedTheme === 'light') {
            document.body.classList.add('light-theme');
            document.documentElement.classList.add('light-theme');
            document.querySelector('.dashboard-header')?.classList.add('light-theme');
            document.querySelector('.learn-main')?.classList.add('light-theme');
        }
    }

    // Load language
    function loadLanguage() {
        if (typeof applyLanguage !== 'undefined') {
            const savedLanguage = localStorage.getItem('language') || 'en-uk';
            applyLanguage(savedLanguage);
        }
    }

    // Initialize theme and language
    loadTheme();
    loadLanguage();

    // Show completion screen
    function showCompletionScreen() {
        if (questionCard) questionCard.style.display = 'none';
        if (completionCard) completionCard.style.display = 'block';

        // Use global correctAnswers if available
        const finalCorrectAnswers = window.correctAnswers !== undefined ? window.correctAnswers : correctAnswers;
        const finalTotalQuestions = window.totalQuestions !== undefined ? window.totalQuestions : totalQuestions;
        const percentage = finalTotalQuestions > 0 ? Math.round((finalCorrectAnswers / finalTotalQuestions) * 100) : 0;
        const progressPercentageEl = document.getElementById('progressPercentage');
        const correctCountEl = document.getElementById('correctCount');
        const totalCountEl = document.getElementById('totalCount');
        const completionProgressFillEl = document.getElementById('completionProgressFill');
        const termsListEl = document.getElementById('termsList');

        if (progressPercentageEl) progressPercentageEl.textContent = percentage + '%';
        if (correctCountEl) correctCountEl.textContent = finalCorrectAnswers;
        if (totalCountEl) totalCountEl.textContent = finalTotalQuestions;

        // Update progress bar fill
        if (completionProgressFillEl) {
            const percentageWidth = finalTotalQuestions > 0 ? (finalCorrectAnswers / finalTotalQuestions) * 100 : 0;
            completionProgressFillEl.style.width = percentageWidth + '%';
        }

        // Display terms studied
        if (termsListEl) {
            termsListEl.innerHTML = '';
            const finalAnsweredQuestions = window.answeredQuestions || answeredQuestions;
            if (finalAnsweredQuestions && finalAnsweredQuestions.length > 0) {
                finalAnsweredQuestions.forEach((item, idx) => {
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
    }

    // Restart quiz
    window.restartQuiz = function () {
        currentQuestionIndex = 0;
        correctAnswers = 0;
        answeredQuestions = [];

        if (questionCard) questionCard.style.display = 'block';
        if (completionCard) completionCard.style.display = 'none';

        loadQuestion(0);
        updateProgress();
    };

    // loadQuestion is already exposed above, just update other variables
    window.currentQuestionIndex = currentQuestionIndex;
    window.correctAnswers = correctAnswers;
    window.answeredQuestions = answeredQuestions;
    window.totalQuestions = totalQuestions;

    console.log('loadQuestion exposed to window:', typeof window.loadQuestion);
    console.log('All window variables set:', {
        loadQuestion: typeof window.loadQuestion,
        currentQuestionIndex: window.currentQuestionIndex,
        totalQuestions: window.totalQuestions
    });

    // Listen for custom event as fallback
    document.addEventListener('loadNextQuestion', function (e) {
        console.log('loadNextQuestion event received:', e.detail);
        if (e.detail && e.detail.index !== undefined && window.loadQuestion) {
            window.loadQuestion(e.detail.index);
        }
    });
});

// selectAnswer is now defined at the top of the file

// Submit written answer function
window.submitWrittenAnswer = function () {
    const input = document.getElementById('writtenAnswer');
    if (!input) return;

    const userAnswer = input.value.trim().toLowerCase();
    const currentQuestion = window.questions ? window.questions[window.currentQuestionIndex || 0] : null;
    if (!currentQuestion) {
        console.error('No current question found');
        return;
    }

    if (!userAnswer) {
        alert('Please enter an answer');
        return;
    }

    // Disable input and button
    input.disabled = true;
    const submitBtn = document.querySelector('.btn-submit-answer');
    if (submitBtn) submitBtn.disabled = true;

    // Check answer
    const correctAnswer = currentQuestion.correctAnswer.toLowerCase();
    const isCorrect = userAnswer === correctAnswer;

    // Show result
    setTimeout(() => {
        if (isCorrect) {
            input.classList.add('correct');
            if (window.correctAnswers === undefined) {
                window.correctAnswers = 0;
            }
            window.correctAnswers = window.correctAnswers + 1;
        } else {
            input.classList.add('incorrect');
            input.value = currentQuestion.correctAnswer;
            input.classList.add('show-correct');
        }

        // Store answered question
        if (!window.answeredQuestions) {
            window.answeredQuestions = [];
        }
        window.answeredQuestions.push({
            question: currentQuestion.question,
            selectedAnswer: userAnswer,
            isCorrect: isCorrect
        });

        // Move to next question after delay
        setTimeout(() => {
            if (window.loadQuestion) {
                window.currentQuestionIndex = (window.currentQuestionIndex || 0) + 1;
                window.loadQuestion(window.currentQuestionIndex);
            }
        }, 1500);
    }, 500);
};

