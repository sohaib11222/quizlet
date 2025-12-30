<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php";

// Get URL parameters
$isbn = isset($_GET['isbn']) ? $_GET['isbn'] : null;
$textbook_id = isset($_GET['textbook_id']) ? intval($_GET['textbook_id']) : null;
$chapter_id = isset($_GET['chapter_id']) ? intval($_GET['chapter_id']) : null;
$page = isset($_GET['page']) ? intval($_GET['page']) : null;
$exercise_name = isset($_GET['exercise']) ? $_GET['exercise'] : null;

if (!$isbn && !$textbook_id) {
    header('Location: /quizyall/expert-solutions');
    exit();
}

include "../layouts/navbar.php";
include "../layouts/sidebar.php";
?>

<!-- Main Content -->
<main class="dashboard-main">
    <div class="textbook-detail-main">
        <!-- Breadcrumb -->
        <div class="textbook-detail-breadcrumb" id="textbookDetailBreadcrumb">
            <span>Loading...</span>
        </div>

        <!-- Exercise Header -->
        <div class="textbook-detail-header">
            <div class="textbook-detail-title-section">
                <h1 class="textbook-detail-title" id="exerciseTitle">Loading...</h1>
                <p class="textbook-detail-subtitle" id="exerciseSubtitle"></p>
            </div>
            <div class="textbook-detail-actions">
                <button class="btn btn-outline-light textbook-detail-action-btn">
                    <i class="bi bi-bookmark"></i>
                    Save
                </button>
                <button class="btn btn-outline-light textbook-detail-action-btn">
                    <i class="bi bi-upload"></i>
                </button>
                <button class="btn btn-outline-light textbook-detail-action-btn">
                    <i class="bi bi-three-dots"></i>
                </button>
            </div>
        </div>

        <!-- Textbook Info Card -->
        <div class="card textbook-info-card mb-4" style="background: #2E3856; border: 1px solid #586380; border-radius: 12px;">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <img src="" alt="" id="textbookInfoCover" 
                             class="textbook-info-cover" 
                             style="width: 80px; height: 110px; object-fit: cover; border-radius: 8px; display: none;">
                        <div id="textbookInfoCoverPlaceholder" style="width: 80px; height: 110px; background: #1a1a2e; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-book" style="font-size: 2rem; color: #586380;"></i>
                        </div>
                    </div>
                    <div class="col">
                        <h5 class="text-white mb-1" id="textbookInfoTitle">Loading...</h5>
                        <p class="text-muted mb-0" style="color: #9ca3af !important; font-size: 0.875rem;" id="textbookInfoIsbn"></p>
                        <a href="" id="textbookInfoLink" class="text-primary text-decoration-none" style="font-size: 0.875rem;">
                            Table of contents
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Solution Section -->
        <div class="textbook-detail-solution-section">
            <h2 class="textbook-detail-solution-title mb-3">Solution</h2>
            
            <!-- Solution Meta -->
            <div class="d-flex align-items-center gap-3 mb-4 flex-wrap" id="solutionMeta">
                <div style="text-align: center; padding: 1rem; color: #9ca3af;">Loading solution...</div>
            </div>

            <!-- Solution Steps -->
            <div id="solutionSteps"></div>

            <!-- Navigation Buttons -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3" id="solutionNavigation">
            </div>
        </div>
    </div>
</main>

<script>
    async function loadExercise() {
        const urlParams = new URLSearchParams(window.location.search);
        const isbn = urlParams.get('isbn');
        const textbookId = urlParams.get('textbook_id');
        const chapterId = urlParams.get('chapter_id');
        const page = urlParams.get('page');
        const exerciseName = urlParams.get('exercise');

        if (!textbookId || !chapterId || !page || !exerciseName) {
            document.getElementById('exerciseTitle').textContent = 'Invalid exercise parameters';
            return;
        }

        const apiUrl = `/quizyall/backend/textbooks/get_exercise.php?textbook_id=${textbookId}&chapter_id=${chapterId}&page=${page}&exercise=${encodeURIComponent(exerciseName)}`;

        try {
            const response = await fetch(apiUrl);
            const data = await response.json();

            if (data.success && data.exercise) {
                const exercise = data.exercise;
                const textbook = data.textbook;
                const chapter = data.chapter;
                const nextExercise = data.next_exercise;

                // Update breadcrumb
                const breadcrumb = document.getElementById('textbookDetailBreadcrumb');
                breadcrumb.innerHTML = `
                    <a href="/quizyall/expert-solutions">Home</a>
                    <span class="textbook-detail-separator">/</span>
                    <a href="/quizyall/expert-solutions?subject=${textbook.subject_slug || ''}">${textbook.subject_name || 'Subject'}</a>
                    <span class="textbook-detail-separator">/</span>
                    <a href="/quizyall/textbook-view?isbn=${encodeURIComponent(textbook.isbn)}">${escapeHtml(textbook.title)}</a>
                `;

                // Update exercise title
                const exerciseNum = exercise.exercise_number || '';
                document.getElementById('exerciseTitle').textContent = `Exercise ${exerciseNum}`;
                document.getElementById('exerciseSubtitle').textContent = `Chapter ${chapter.chapter_number}, Page ${exercise.page_number}`;

                // Update textbook info card
                const coverImg = document.getElementById('textbookInfoCover');
                const coverPlaceholder = document.getElementById('textbookInfoCoverPlaceholder');
                if (textbook.cover_image) {
                    const coverPath = textbook.cover_image.startsWith('http') ? textbook.cover_image : '/quizyall/' + textbook.cover_image;
                    coverImg.src = coverPath;
                    coverImg.alt = textbook.title;
                    coverImg.style.display = 'block';
                    coverPlaceholder.style.display = 'none';
                    coverImg.onerror = function() {
                        this.style.display = 'none';
                        coverPlaceholder.style.display = 'flex';
                    };
                }

                document.getElementById('textbookInfoTitle').textContent = textbook.title;
                document.getElementById('textbookInfoIsbn').textContent = 'ISBN: ' + textbook.isbn;
                document.getElementById('textbookInfoLink').href = `/quizyall/textbook-view?isbn=${encodeURIComponent(textbook.isbn)}`;

                // Update solution meta
                const steps = exercise.steps || [];
                const rating = parseFloat(exercise.rating) || 0;
                const ratingsCount = parseInt(exercise.ratings_count) || 0;
                const answeredDate = exercise.answered_date || 'Recently';
                const isVerified = exercise.is_verified == 1;

                let starsHtml = '';
                for (let i = 1; i <= 5; i++) {
                    starsHtml += `<i class="bi bi-star${i <= Math.round(rating) ? '-fill' : ''} text-warning"></i>`;
                }

                document.getElementById('solutionMeta').innerHTML = `
                    ${isVerified ? `
                        <div class="badge bg-success d-flex align-items-center gap-2" style="padding: 0.375rem 0.75rem;">
                            <i class="bi bi-check-circle-fill"></i>
                            Verified
                        </div>
                    ` : ''}
                    <div class="d-flex align-items-center gap-2">
                        <div class="d-flex align-items-center">
                            ${starsHtml}
                        </div>
                        <span class="text-white" style="font-size: 0.875rem;">
                            ${rating.toFixed(1)} (${ratingsCount.toLocaleString()} ratings)
                        </span>
                    </div>
                    <span class="text-muted" style="color: #9ca3af !important; font-size: 0.875rem;">
                        Answered ${answeredDate}
                    </span>
                `;

                // Update solution steps
                if (steps.length > 0) {
                    const firstStep = steps[0];
                    let content = firstStep.content || '';
                    // Convert **text** to <strong>text</strong>
                    content = content.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

                    document.getElementById('solutionSteps').innerHTML = `
                        <div class="card mb-4" style="background: #2E3856; border: 1px solid #586380; border-radius: 12px;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="text-white mb-0">Step ${firstStep.step_number}</h5>
                                    <span class="badge bg-secondary" style="background: #586380 !important; color: #9ca3af;">
                                        ${firstStep.step_number} of ${steps.length}
                                    </span>
                                </div>
                                <div class="text-white" style="line-height: 1.8; font-size: 1rem;">
                                    ${content}
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    document.getElementById('solutionSteps').innerHTML = `
                        <div class="card mb-4" style="background: #2E3856; border: 1px solid #586380; border-radius: 12px;">
                            <div class="card-body">
                                <div class="text-white" style="text-align: center; padding: 2rem; color: #9ca3af;">
                                    No solution steps available
                                </div>
                            </div>
                        </div>
                    `;
                }

                // Update navigation
                let navHtml = '<button class="btn btn-primary" style="background: #3b82f6; border: none; padding: 0.75rem 2rem;">Show all steps</button>';
                
                if (nextExercise) {
                    const nextUrl = `/quizyall/textbook-detail?isbn=${encodeURIComponent(textbook.isbn)}&textbook_id=${nextExercise.textbook_id}&chapter_id=${nextExercise.chapter_id}&page=${nextExercise.page_number}&exercise=${encodeURIComponent(nextExercise.exercise_name)}`;
                    navHtml += `
                        <a href="${nextUrl}" class="text-white text-decoration-none d-flex align-items-center gap-2">
                            Exercise ${nextExercise.exercise_number || ''} 
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    `;
                }

                document.getElementById('solutionNavigation').innerHTML = navHtml;
            } else {
                document.getElementById('exerciseTitle').textContent = 'Exercise not found';
            }
        } catch (error) {
            console.error('Error loading exercise:', error);
            document.getElementById('exerciseTitle').textContent = 'Error loading exercise';
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    document.addEventListener('DOMContentLoaded', function() {
        loadExercise();
    });
</script>

<?php include "../layouts/script.php"; ?>

