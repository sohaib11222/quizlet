// Test Page JavaScript
let c = 0, t = 0, q = [], a = [], s = null;

function load() {
    // Check if PHP data is available
    if (window.testQuestions && window.testQuestions.length > 0) {
        // Convert PHP questions to internal format
        q = window.testQuestions.map((question, index) => ({
            q: question.definition,
            a: question.term,
            d: question.options.filter((opt, idx) => idx !== question.correctIndex),
            correctIndex: question.correctIndex,
            options: question.options
        }));
        t = q.length;

        // Update title if available
        if (window.testSetTitle) {
            const titleEl = document.getElementById('testSetTitle');
            if (titleEl) titleEl.textContent = window.testSetTitle;
        }

        // Questions are already rendered by PHP, just initialize
        initializeAnswers();
        update();
    } else {
        // Fallback: try to load from localStorage (for backward compatibility)
        const id = localStorage.getItem('currentFlashcardSetId');
        if (id) {
            const set = JSON.parse(localStorage.getItem('flashcardSets') || '[]').find(x => x.id === id);
            if (set?.flashcards) {
                q = set.flashcards.map(x => ({ q: x.term || 'No question', a: x.definition || 'No answer', d: getD(x.definition, set.flashcards) }));
                t = q.length;
                const titleEl = document.getElementById('testSetTitle');
                if (titleEl) titleEl.textContent = set.title || 'Untitled';
                render();
            }
        }

        if (!q.length) {
            q = [{ q: 'question 1', a: 'answer 1', d: ['distractor 1', 'distractor 2'] }, { q: 'question 2', a: 'answer 2', d: ['distractor 1', 'distractor 2'] }];
            t = q.length;
            render();
        }
    }

    // Show/hide advertisement (keep existing logic)
    const adSection = document.getElementById('testAdvertisementSection');
    if (adSection) {
        const accountType = localStorage.getItem('accountType');
        const isCurrentUserTeacher = accountType === 'Teacher';
        if (!isCurrentUserTeacher) {
            adSection.style.display = 'block';
        } else {
            adSection.style.display = 'none';
        }
    }
}

function getD(correct, all) {
    const d = all.filter(x => x.definition !== correct).sort(() => Math.random() - 0.5).slice(0, 1);
    while (d.length < 1) d.push(`distractor ${d.length + 1}`);
    return d;
}

function initializeAnswers() {
    // Initialize answers array for PHP-rendered questions
    a = new Array(q.length).fill(null);
}

function render() {
    const el = document.getElementById('testQuestionsContainer');
    if (!el) return;
    el.innerHTML = q.map((x, i) => {
        const opts = [x.a, ...x.d].sort(() => Math.random() - 0.5);
        const ci = opts.indexOf(x.a);
        return `<div class="test-card"><div class="test-question-header"><div><h3 class="test-question-label"><span>Definition</span><button class="btn btn-link text-white p-0" style="font-size: 1rem;"><i class="bi bi-volume-up"></i></button></h3></div><div class="test-question-number">${i + 1} of ${q.length}</div></div><div class="test-question-text">${x.q}</div><div class="test-instruction">Choose an answer</div><div class="test-answers-grid">${opts.map((o, idx) => `<button class="test-answer-btn" onclick="selectAnswer(this, ${i}, ${idx}, ${idx === ci})">${o}</button>`).join('')}</div><div class="test-dont-know"><button class="test-dont-know-btn" onclick="skipQuestion(${i})">Don't know?</button></div></div>`;
    }).join('');
    initializeAnswers();
    update();
}

function selectAnswer(btn, idx, optIdx, isCorrect) {
    console.log('selectAnswer called:', { btn, idx, optIdx, isCorrect, qLength: q.length, aLength: a.length });

    // Make sure data is loaded
    if (q.length === 0 && window.testQuestions && window.testQuestions.length > 0) {
        console.log('Data not loaded yet, calling load()');
        load();
    }

    if (!btn || btn.disabled) {
        console.log('Button is disabled or null');
        return;
    }

    const card = btn.closest('.test-card');
    if (!card) {
        console.error('Card not found');
        return;
    }

    // Disable all buttons in this card
    card.querySelectorAll('.test-answer-btn').forEach(b => {
        b.disabled = true;
        if (b === btn) {
            b.style.background = isCorrect ? '#10b981' : '#ef4444';
            b.style.color = '#ffffff';
            b.style.borderColor = isCorrect ? '#10b981' : '#ef4444';
        }
    });

    // Store answer
    if (q[idx]) {
        a[idx] = { q: q[idx].q, s: btn.textContent.trim(), c: isCorrect };
        c = a.filter(x => x && x.c).length;
        update();

        console.log('Answer stored:', a[idx]);
        console.log('Current score:', c, '/', t);
        console.log('All answers:', a);

        // Check if all questions answered
        const allAnswered = a.length === q.length && a.every(x => x !== null && x !== undefined);
        console.log('All answered?', allAnswered, 'a.length:', a.length, 'q.length:', q.length);

        if (allAnswered) {
            console.log('All questions answered, showing completion section');
            const el = document.getElementById('testCompletionSection');
            if (el) {
                el.style.display = 'block';
                setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'center' }), 300);
            } else {
                console.error('testCompletionSection not found');
            }
        }
    } else {
        console.error('Question not found at index:', idx, 'q array:', q);
    }
}

function skipQuestion(idx) {
    console.log('skipQuestion called:', idx);
    const cards = document.querySelectorAll('.test-card');
    if (cards[idx]) {
        cards[idx].querySelectorAll('.test-answer-btn').forEach(b => b.disabled = true);
    }
    if (q[idx]) {
        a[idx] = { q: q[idx].q, s: null, c: false };
        c = a.filter(x => x && x.c).length;
        update();

        // Check if all questions answered
        const allAnswered = a.length === q.length && a.every(x => x !== null && x !== undefined);
        if (allAnswered) {
            const el = document.getElementById('testCompletionSection');
            if (el) {
                el.style.display = 'block';
                setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'center' }), 300);
            }
        }
    }
}

// Keep old function names for backward compatibility
function select(btn, idx, ok) {
    selectAnswer(btn, idx, 0, ok);
}

function skip(idx) {
    skipQuestion(idx);
}

function update() {
    const scoreEl = document.getElementById('testScore');
    if (scoreEl) {
        scoreEl.textContent = `${c} / ${t}`;
    }
}

function submitTest() {
    console.log('submitTest called');
    const questionsContainer = document.getElementById('testQuestionsContainer');
    const completionSection = document.getElementById('testCompletionSection');
    const resultsSection = document.getElementById('testResultsSection');

    // Use window.testState if available (from inline script), otherwise use local variables
    const answers = window.testState && window.testState.answers ? window.testState.answers : a;
    const correctCount = window.testState && window.testState.correct !== undefined ? window.testState.correct : c;
    const totalCount = window.testState && window.testState.total ? window.testState.total : t;

    if (questionsContainer) questionsContainer.style.display = 'none';
    if (completionSection) completionSection.style.display = 'none';
    if (resultsSection) {
        resultsSection.style.display = 'block';
        const time = s ? Math.max(1, Math.floor((Date.now() - s) / 60000)) : 1;
        const pct = Math.round((correctCount / totalCount) * 100) || 0;
        const circ = 2 * Math.PI * 85;

        const timeEl = document.getElementById('testTimeDisplay');
        const pctEl = document.getElementById('progressPercentage');
        const correctEl = document.getElementById('correctCount');
        const incorrectEl = document.getElementById('incorrectCount');
        const answersListEl = document.getElementById('testAnswersList');
        const progressCircle = document.getElementById('progressCircle');

        if (timeEl) timeEl.textContent = `${time} min.`;
        if (pctEl) pctEl.textContent = `${pct}%`;
        if (correctEl) correctEl.textContent = correctCount;
        if (incorrectEl) incorrectEl.textContent = totalCount - correctCount;
        if (progressCircle) {
            progressCircle.style.strokeDasharray = circ;
            progressCircle.style.strokeDashoffset = circ - (pct / 100) * circ;
        }
        if (answersListEl) {
            answersListEl.innerHTML = answers.map(x =>
                `<div class="test-answer-item">
                    <div class="test-answer-question">${x ? x.q : 'No question'}</div>
                    <div class="test-answer-result ${x && x.c ? 'correct' : 'incorrect'}">
                        <i class="bi ${x && x.c ? 'bi-check-circle-fill' : 'bi-x-circle-fill'}"></i>
                        <span>${x && x.s ? x.s : 'Not answered'}</span>
                    </div>
                </div>`
            ).join('');
        }
        setTimeout(() => resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
    }
}

function retestMissedTerms() {
    const missed = a.map((x, i) => !x.c ? q[i] : null).filter(x => x);
    if (missed.length) {
        localStorage.setItem('missedTerms', JSON.stringify(missed));
        window.location.reload();
    }
}

// Keep old function names for backward compatibility
function submit() {
    submitTest();
}

function retest() {
    retestMissedTerms();
}

// Expose functions to window immediately (before DOMContentLoaded)
// Use IIFE to ensure functions are available as soon as script loads
(function () {
    window.selectAnswer = selectAnswer;
    window.skipQuestion = skipQuestion;
    window.dontKnow = skipQuestion;
    window.submitTest = submitTest;
    window.retestMissedTerms = retestMissedTerms;

    console.log('Test functions exposed to window:', {
        selectAnswer: typeof window.selectAnswer,
        skipQuestion: typeof window.skipQuestion,
        submitTest: typeof window.submitTest
    });
})();

document.addEventListener('DOMContentLoaded', () => {
    console.log('Test page DOMContentLoaded');
    s = Date.now();
    window.testStartTime = s; // Store start time globally
    load();

    // Verify functions are available
    console.log('Functions available:', {
        selectAnswer: typeof window.selectAnswer,
        skipQuestion: typeof window.skipQuestion,
        submitTest: typeof window.submitTest
    });

    // Attach event listeners to PHP-generated buttons as fallback
    if (window.testQuestions && window.testQuestions.length > 0) {
        setTimeout(() => {
            const answerButtons = document.querySelectorAll('.test-answer-btn');
            console.log('Found answer buttons:', answerButtons.length);

            answerButtons.forEach((btn) => {
                // Add event listener as fallback
                const card = btn.closest('.test-card');
                if (card) {
                    const questionIndex = parseInt(card.getAttribute('data-question-index') || '0');
                    const optionIndex = parseInt(btn.getAttribute('data-option-index') || '0');
                    const isCorrect = btn.getAttribute('data-is-correct') === '1';

                    // Add click event listener
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        console.log('Button clicked via event listener:', { questionIndex, optionIndex, isCorrect });
                        selectAnswer(this, questionIndex, optionIndex, isCorrect);
                    }, true);
                }
            });

            const skipButtons = document.querySelectorAll('.test-dont-know-btn');
            skipButtons.forEach((btn) => {
                const card = btn.closest('.test-card');
                if (card) {
                    const questionIndex = parseInt(card.getAttribute('data-question-index') || '0');
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        console.log('Skip button clicked:', questionIndex);
                        skipQuestion(questionIndex);
                    }, true);
                }
            });
        }, 100);
    }
});
