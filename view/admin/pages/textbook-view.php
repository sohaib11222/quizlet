<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php";

// Get URL parameters
$isbn = isset($_GET['isbn']) ? $_GET['isbn'] : null;
$textbook_id = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$isbn && !$textbook_id) {
    header('Location: /quizyall/expert-solutions');
    exit();
}

include "../layouts/navbar.php";
include "../layouts/sidebar.php";
?>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="textbook-view-main">
                <!-- Breadcrumb -->
                <div class="textbook-breadcrumb" id="textbookBreadcrumb">
                    <span>Loading...</span>
                </div>

                <!-- Textbook Header -->
                <div class="textbook-header">
                    <div class="textbook-cover-large">
                        <img src="" alt="" id="textbookCoverImg" style="display: none;">
                        <div id="textbookCoverPlaceholder" style="width: 200px; height: 260px; background: #1a1a2e; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                            <i class="bi bi-book" style="font-size: 4rem; color: #586380;"></i>
                        </div>
                    </div>
                    <div class="textbook-details">
                        <div class="textbook-details-header">
                            <div>
                                <h1 class="textbook-details-title" id="textbookTitle">Loading...</h1>
                                <div class="textbook-details-edition" id="textbookEdition"></div>
                                <div class="textbook-details-isbn" id="textbookIsbn"></div>
                                <div class="textbook-details-authors" id="textbookAuthors"></div>
                            </div>
                            <div class="textbook-header-actions">
                                <button class="textbook-action-btn">
                                    <i class="bi bi-bookmark"></i>
                                    Save
                                </button>
                                <button class="textbook-action-btn">
                                    <i class="bi bi-share"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Textbook Solutions Section -->
                <div class="textbook-solutions-section">
                    <div class="textbook-solutions-header">
                        <h2 class="textbook-solutions-title">Textbook solutions</h2>
                        <div class="verified-badge">
                            <i class="bi bi-check-circle-fill"></i>
                            Verified
                        </div>
                    </div>

                    <!-- Chapters -->
                    <div class="textbook-chapters" id="textbookChapters">
                        <div style="text-align: center; padding: 2rem; color: #9ca3af;">
                            <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                            <p style="margin-top: 1rem;">Loading chapters...</p>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Load folders in sidebar
        if (typeof loadFoldersInSidebar === 'function') {
            loadFoldersInSidebar();
        }

        // Load textbook data
        async function loadTextbook() {
            const urlParams = new URLSearchParams(window.location.search);
            const isbn = urlParams.get('isbn');
            const textbookId = urlParams.get('id');
            const subjectSlug = urlParams.get('subject');
            
            // If only subject is provided, get first textbook for that subject
            if (!isbn && !textbookId && subjectSlug) {
                try {
                    const subjectsResponse = await fetch('/quizyall/backend/subjects/get_subjects.php?slug=' + encodeURIComponent(subjectSlug));
                    const subjectsData = await subjectsResponse.json();
                    
                    if (subjectsData.success && subjectsData.subjects && subjectsData.subjects.length > 0) {
                        const subject = subjectsData.subjects[0];
                        const textbooksResponse = await fetch('/quizyall/backend/textbooks/get_textbooks.php?subject_id=' + subject.id + '&is_active=1');
                        const textbooksData = await textbooksResponse.json();
                        
                        if (textbooksData.success && textbooksData.textbooks && textbooksData.textbooks.length > 0) {
                            const firstTextbook = textbooksData.textbooks[0];
                            window.location.href = '/quizyall/textbook-view?isbn=' + encodeURIComponent(firstTextbook.isbn);
                            return;
                        } else {
                            document.getElementById('textbookChapters').innerHTML = '<div style="text-align: center; padding: 2rem; color: #9ca3af;">No textbooks available for this subject</div>';
                            return;
                        }
                    }
                } catch (error) {
                    console.error('Error loading subject textbooks:', error);
                }
            }
            
            let apiUrl = '/quizyall/backend/textbooks/get_textbook.php?';
            if (textbookId) {
                apiUrl += 'id=' + textbookId;
            } else if (isbn) {
                apiUrl += 'isbn=' + encodeURIComponent(isbn);
            } else {
                document.getElementById('textbookChapters').innerHTML = '<div style="text-align: center; padding: 2rem; color: #ef4444;">Invalid textbook parameters</div>';
                return;
            }

            try {
                const response = await fetch(apiUrl);
                const data = await response.json();

                if (data.success && data.textbook) {
                    const textbook = data.textbook;
                    
                    // Update breadcrumb
                    const breadcrumb = document.getElementById('textbookBreadcrumb');
                    breadcrumb.innerHTML = `
                        <a href="/quizyall/expert-solutions">Home</a>
                        <span class="textbook-breadcrumb-separator">/</span>
                        <a href="/quizyall/expert-solutions?subject=${textbook.subject_slug || ''}">${textbook.subject_name || 'Subject'}</a>
                    `;

                    // Update cover image
                    const coverImg = document.getElementById('textbookCoverImg');
                    const coverPlaceholder = document.getElementById('textbookCoverPlaceholder');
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

                    // Update title
                    document.getElementById('textbookTitle').textContent = textbook.title;
                    
                    // Update edition
                    const editionEl = document.getElementById('textbookEdition');
                    if (textbook.edition) {
                        editionEl.textContent = textbook.edition + (textbook.edition.match(/\d+/) ? ' Edition' : '');
                    } else {
                        editionEl.textContent = '';
                    }

                    // Update ISBN
                    document.getElementById('textbookIsbn').textContent = 'ISBN: ' + textbook.isbn;

                    // Update authors
                    const authorsEl = document.getElementById('textbookAuthors');
                    if (textbook.authors) {
                        try {
                            const authors = JSON.parse(textbook.authors);
                            if (Array.isArray(authors)) {
                                authorsEl.textContent = authors.join(', ');
                            } else {
                                authorsEl.textContent = textbook.authors;
                            }
                        } catch (e) {
                            authorsEl.textContent = textbook.authors;
                        }
                    } else {
                        authorsEl.textContent = '';
                    }

                    // Load chapters
                    loadChapters(textbook.chapters || [], textbook.isbn);
                } else {
                    document.getElementById('textbookChapters').innerHTML = '<div style="text-align: center; padding: 2rem; color: #ef4444;">Textbook not found</div>';
                }
            } catch (error) {
                console.error('Error loading textbook:', error);
                document.getElementById('textbookChapters').innerHTML = '<div style="text-align: center; padding: 2rem; color: #ef4444;">Error loading textbook</div>';
            }
        }

        function loadChapters(chapters, isbn) {
            const chaptersContainer = document.getElementById('textbookChapters');
            
            if (!chapters || chapters.length === 0) {
                chaptersContainer.innerHTML = '<div style="text-align: center; padding: 2rem; color: #9ca3af;">No chapters available</div>';
                return;
            }

            let chaptersHtml = '';
            chapters.forEach((chapter, index) => {
                const chapterId = 'chapter' + chapter.id;
                const isFirst = index === 0;
                const exercises = chapter.exercises || [];
                
                let exercisesHtml = '';
                if (exercises.length === 0) {
                    exercisesHtml = '<div style="padding: 1rem; color: #9ca3af; text-align: center;">No exercises available</div>';
                } else {
                    exercises.forEach(exercise => {
                        const detailUrl = `/quizyall/textbook-detail?isbn=${encodeURIComponent(isbn)}&textbook_id=${exercise.textbook_id}&chapter_id=${exercise.chapter_id}&page=${exercise.page_number}&exercise=${encodeURIComponent(exercise.exercise_name)}`;
                        exercisesHtml += `
                            <a href="${detailUrl}" class="textbook-exercise-link" style="text-decoration: none; display: block;">
                                <div class="textbook-exercise-item">
                                    <span class="textbook-exercise-page">Page ${exercise.page_number}:</span>
                                    <span class="textbook-exercise-name">${escapeHtml(exercise.exercise_name)}</span>
                                </div>
                            </a>
                        `;
                    });
                }

                chaptersHtml += `
                    <div class="textbook-chapter ${isFirst ? 'active' : ''}">
                        <div class="textbook-chapter-header" data-bs-toggle="collapse" data-bs-target="#${chapterId}" aria-expanded="${isFirst}">
                            <h3 class="textbook-chapter-title">Chapter ${chapter.chapter_number}: ${escapeHtml(chapter.title)}</h3>
                            <i class="bi bi-chevron-down textbook-chapter-chevron"></i>
                        </div>
                        <div class="collapse ${isFirst ? 'show' : ''}" id="${chapterId}">
                            <div class="textbook-chapter-content">
                                <div class="textbook-exercises-list">
                                    ${exercisesHtml}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });

            chaptersContainer.innerHTML = chaptersHtml;
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Load textbook on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadTextbook();
        });
    </script>
<?php include "../layouts/script.php"; ?>