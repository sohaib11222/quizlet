document.addEventListener('DOMContentLoaded', () => {

    /* =====================
       DATA CHECK
    ===================== */
    if (!window.blocksFlashcards || window.blocksFlashcards.length === 0) {
        console.error('No flashcards found');
        return;
    }

    /* =====================
       SHAPES (ONLY ONCE)
    ===================== */
    const SHAPES = [
        { color: 'blue', cells: [[0, 0], [1, 0]] }, // horizontal 2
        { color: 'pink', cells: [[0, 0], [0, 1]] }, // vertical 2
        { color: 'cyan', cells: [[0, 0], [1, 0], [2, 0]] }, // horizontal 3
        { color: 'green', cells: [[0, 0], [0, 1], [0, 2]] }, // vertical 3
        { color: 'orange', cells: [[0, 0], [1, 0], [0, 1]] }, // L small
        { color: 'purple', cells: [[0, 0], [1, 0], [1, 1]] }, // L small reverse
        { color: 'red', cells: [[0, 0], [1, 0], [0, 1], [1, 1]] }, // square 2x2
        { color: 'yellow', cells: [[0, 0], [1, 0], [2, 0], [1, 1]] }, // T shape
        { color: 'teal', cells: [[0, 0], [1, 0], [1, 1], [2, 1]] }, // Z shape
        { color: 'indigo', cells: [[0, 0], [0, 1], [1, 1], [1, 2]] } // Z reverse
    ];

    /* =====================
       STATE
    ===================== */
    const GRID_SIZE = 8;
    let grid = Array(64).fill(null);
    let placed = 0;
    let selectedShape = null;
    let currentIndex = 0;
    let score = 0;
    let completedFlashcards = new Set(); // Track completed flashcards by index

    const flashcards = window.blocksFlashcards;

    /* =====================
       ELEMENTS
    ===================== */
    const playBtn = document.getElementById('blocksPlayButton');
    const intro = document.querySelector('.blocks-content');
    const game = document.getElementById('blocksGame');

    const preview = document.getElementById('blocksPreview');
    const placedText = document.getElementById('blocksPlacedCount');

    const questionPanel = document.getElementById('blocksQuestionPanel');
    const questionText = document.getElementById('blocksQuestion');
    const answerInput = document.getElementById('blocksAnswerInput');

    const scoreEl = document.getElementById('currentScore');
    const cells = document.querySelectorAll('.blocks-grid-cell');

    /* =====================
       PLAY BUTTON (FIXED)
    ===================== */
    /* =====================
       OPTIONS MODAL
    ===================== */
    const optionsBtn = document.getElementById('blocksOptionsButton');
    const optionsModal = document.getElementById('blocksOptionsModal');

    if (optionsBtn && optionsModal) {
        optionsBtn.addEventListener('click', () => {
            optionsModal.style.display = 'flex';
        });
    }

    // Close via X button
    window.closeBlocksOptions = function () {
        if (optionsModal) {
            optionsModal.style.display = 'none';
        }
    };

    // Close by clicking overlay
    window.closeOptionsModal = function (e) {
        if (e.target === optionsModal) {
            optionsModal.style.display = 'none';
        }
    };

    /* =====================
       HOW TO PLAY MODAL
    ===================== */
    const howToPlayBtn = document.getElementById('blocksHowToPlayButton');
    const howToPlayModal = document.getElementById('blocksModal');

    if (howToPlayBtn && howToPlayModal) {
        howToPlayBtn.addEventListener('click', () => {
            howToPlayModal.style.display = 'flex';
        });
    }

    // Close modal (X button)
    window.closeBlocksHowToPlay = function () {
        if (howToPlayModal) {
            howToPlayModal.style.display = 'none';
        }
    };

    // Close modal when clicking overlay
    window.closeModal = function (e) {
        if (e.target === howToPlayModal) {
            howToPlayModal.style.display = 'none';
        }
    };




    playBtn.addEventListener('click', () => {
        intro.style.display = 'none';
        game.style.display = 'block';

        // Load high score
        const highScore = parseInt(localStorage.getItem('blocksHighScore') || '0');
        const highScoreEl = document.getElementById('highScore');
        if (highScoreEl) highScoreEl.textContent = highScore;

        // Reset game state
        score = 0;
        currentIndex = 0;
        completedFlashcards.clear();
        scoreEl.textContent = '0';

        startRound();
    });

    /* =====================
       GENERATE BLOCKS (DIFFERENT EACH ROUND)
    ===================== */
    function generateBlocks() {
        preview.innerHTML = '';
        selectedShape = null;

        // Create fresh copy of all shapes
        const allShapes = SHAPES.map(s => ({
            color: s.color,
            cells: s.cells.map(c => [...c])
        }));

        // Shuffle all shapes randomly
        for (let i = allShapes.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [allShapes[i], allShapes[j]] = [allShapes[j], allShapes[i]];
        }

        // Take 3 random shapes for this round
        const roundShapes = allShapes.slice(0, 3);

        console.log('Generated new blocks for round:', roundShapes.map(s => s.color));

        roundShapes.forEach((shape, idx) => {
            const block = document.createElement('div');
            block.className = `blocks-preview-block ${shape.color}`;
            block.dataset.shapeIndex = idx;

            // Calculate block dimensions
            const maxX = Math.max(...shape.cells.map(c => c[0]));
            const maxY = Math.max(...shape.cells.map(c => c[1]));

            // Set block container size (larger with gaps)
            const cellSize = 40; // Increased to 40px
            const gap = 6; // Gap between cells
            const padding = 12; // Padding around block
            block.style.width = `${(maxX + 1) * cellSize + maxX * gap + padding * 2}px`;
            block.style.height = `${(maxY + 1) * cellSize + maxY * gap + padding * 2}px`;
            block.style.minHeight = `${(maxY + 1) * cellSize + maxY * gap + padding * 2}px`;
            block.style.padding = `${padding}px`;

            shape.cells.forEach(([x, y]) => {
                const cell = document.createElement('div');
                cell.className = `mini-cell ${shape.color}`;
                cell.style.width = `${cellSize}px`;
                cell.style.height = `${cellSize}px`;
                // Add gap between cells
                cell.style.left = `${x * (cellSize + gap) + padding}px`;
                cell.style.top = `${y * (cellSize + gap) + padding}px`;
                block.appendChild(cell);
            });

            block.onclick = () => {
                document
                    .querySelectorAll('.blocks-preview-block')
                    .forEach(b => b.classList.remove('selected'));

                block.classList.add('selected');
                selectedShape = shape;
                console.log('Block selected:', shape.color, shape.cells);
            };

            preview.appendChild(block);
        });

        placedText.textContent = '0 / 3 blocks placed';
    }

    /* =====================
       GRID CLICK
    ===================== */
    cells.forEach((cell, index) => {
        cell.addEventListener('click', () => {
            if (!selectedShape) return;

            const baseRow = Math.floor(index / GRID_SIZE);
            const baseCol = index % GRID_SIZE;

            for (const [dx, dy] of selectedShape.cells) {
                const r = baseRow + dy;
                const c = baseCol + dx;
                if (r < 0 || r >= GRID_SIZE || c < 0 || c >= GRID_SIZE) return;
                if (grid[r * GRID_SIZE + c] !== null) return;
            }

            selectedShape.cells.forEach(([dx, dy]) => {
                const r = baseRow + dy;
                const c = baseCol + dx;
                const idx = r * GRID_SIZE + c;
                grid[idx] = selectedShape.color;
                cells[idx].classList.add('filled', selectedShape.color);
            });

            document.querySelector('.blocks-preview-block.selected')?.remove();
            selectedShape = null;

            placed++;
            placedText.textContent = `${placed} / 3 blocks placed`;

            if (placed === 3) {
                setTimeout(showQuestion, 400);
            }
        });
    });

    /* =====================
       QUESTION (MATCH IMAGE)
    ===================== */
    function showQuestion() {
        questionPanel.style.display = 'block';
        questionText.textContent = flashcards[currentIndex].definition;
        answerInput.value = '';
        answerInput.focus();
    }

    window.checkAnswer = function () {
        const user = answerInput.value.trim().toLowerCase();
        const correct = flashcards[currentIndex].term.toLowerCase();

        if (user === correct) {
            score += 10;
            scoreEl.textContent = score;

            // Update high score if needed
            const highScore = parseInt(localStorage.getItem('blocksHighScore') || '0');
            if (score > highScore) {
                localStorage.setItem('blocksHighScore', score.toString());
                const highScoreEl = document.getElementById('highScore');
                if (highScoreEl) highScoreEl.textContent = score;
            }

            // Mark this flashcard as completed
            completedFlashcards.add(currentIndex);

            answerInput.style.borderColor = '#10b981';
            setTimeout(() => {
                answerInput.style.borderColor = '';

                // Check if all flashcards are completed
                if (completedFlashcards.size >= flashcards.length) {
                    showResults();
                    return;
                }

                // Move to next incomplete flashcard
                currentIndex++;
                if (currentIndex >= flashcards.length) {
                    // Find next incomplete flashcard
                    currentIndex = 0;
                    while (completedFlashcards.has(currentIndex) && currentIndex < flashcards.length) {
                        currentIndex++;
                    }
                    // If all are completed, show results
                    if (currentIndex >= flashcards.length) {
                        showResults();
                        return;
                    }
                }

                startRound();
            }, 500);
        } else {
            answerInput.style.borderColor = '#ef4444';
            setTimeout(() => answerInput.style.borderColor = '', 400);
        }
    };

    /* =====================
       ROUND RESET
    ===================== */
    function startRound() {
        grid.fill(null);
        placed = 0;

        cells.forEach(c => c.className = 'blocks-grid-cell');
        questionPanel.style.display = 'none';

        if (!flashcards[currentIndex]) {
            showResults();
            return;
        }

        generateBlocks();
    }

    /* =====================
       SHOW RESULTS
    ===================== */
    function showResults() {
        const game = document.getElementById('blocksGame');
        const resultsScreen = document.getElementById('blocksResultsScreen');

        if (!game || !resultsScreen) return;

        // Hide game
        game.style.display = 'none';

        // Update high score
        const highScore = parseInt(localStorage.getItem('blocksHighScore') || '0');
        if (score > highScore) {
            localStorage.setItem('blocksHighScore', score.toString());
        }
        const finalHighScore = Math.max(score, highScore);

        // Update results screen
        document.getElementById('blocksFinalScore').textContent = score;
        document.getElementById('blocksFinalHighScore').textContent = finalHighScore;
        document.getElementById('blocksCompletedCount').textContent = flashcards.length;

        // Show results screen
        resultsScreen.style.display = 'flex';
    }

    /* =====================
       RESTART GAME
    ===================== */
    window.restartBlocksGame = function () {
        // Reset state
        grid.fill(null);
        placed = 0;
        selectedShape = null;
        currentIndex = 0;
        score = 0;
        completedFlashcards.clear();

        // Reset UI
        cells.forEach(c => c.className = 'blocks-grid-cell');
        questionPanel.style.display = 'none';
        document.getElementById('blocksResultsScreen').style.display = 'none';
        document.getElementById('currentScore').textContent = '0';

        // Show game again
        const game = document.getElementById('blocksGame');
        if (game) game.style.display = 'block';

        // Start new round
        startRound();
    };
});
