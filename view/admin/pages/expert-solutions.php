<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>


<?php include "../layouts/navbar.php"; ?>
<?php include "../layouts/sidebar.php"; ?>

        <!-- Main Content -->
        <div class="expert-solutions-container">
            <div class="expert-solutions-content">
                <!-- Left Side -->
                <div class="expert-solutions-left">
                    <h1 class="expert-solutions-headline">Find textbook solutions you can trust</h1>
                    <div class="expert-solutions-features">
                        <div class="feature-item">
                            <div class="feature-icon feature-icon-green">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <span class="feature-text">Step-by-step explanations</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon feature-icon-orange">
                                <i class="bi bi-pencil"></i>
                            </div>
                            <span class="feature-text">Expert-written and verified answers</span>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon feature-icon-purple">
                                <i class="bi bi-journal-text"></i>
                            </div>
                            <span class="feature-text">Millions of solutions from popular textbooks</span>
                        </div>
                    </div>
                </div>

                <!-- Right Side - Phone Screens -->
                <div class="expert-solutions-right">
                    <div class="phone-screen phone-screen-left">
                        <div class="phone-header">
                            <h3 class="phone-title">Exercise 3</h3>
                            <span class="verified-badge">
                                <i class="bi bi-check-circle-fill"></i>
                                Verified
                            </span>
                        </div>
                        <div class="phone-content">
                            <div class="problem-box">
                                <div class="problem-line"></div>
                                <div class="problem-line short"></div>
                                <div class="problem-line"></div>
                            </div>
                            <div class="subject-badge">
                                <div class="subject-icon">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="#60a5fa" />
                                        <path d="M2 17L12 22L22 17M2 12L12 17L22 12" stroke="#60a5fa"
                                            stroke-width="2" />
                                    </svg>
                                </div>
                                <span>Calculus</span>
                            </div>
                        </div>
                    </div>
                    <div class="phone-screen phone-screen-right">
                        <div class="phone-header">
                            <h3 class="phone-title">Solution</h3>
                        </div>
                        <div class="phone-content solution-content">
                            <div class="solution-step">
                                <span class="step-label">Step 1</span>
                                <div class="step-equation">v_f = v_0 + at</div>
                            </div>
                            <div class="solution-step">
                                <span class="step-label">Step 2</span>
                                <div class="step-equation">a = (v_f - v_i) / t</div>
                            </div>
                            <div class="solution-step">
                                <span class="step-label">Step 3</span>
                                <div class="step-equation">a = (15 - 36) / 3</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Search Bar -->
            <div class="expert-solutions-search-bottom">
                <div class="search-container-bottom">
                    <i class="bi bi-search"></i>
                    <input type="text" class="search-input-bottom" placeholder="Search textbooks, ISBNs, questions">
                </div>
            </div>

            <!-- Browse by Subject Section -->
            <div class="browse-by-subject-section">
                <h2 class="browse-title">Browse by subject</h2>

                <!-- Subject Filter Navigation -->
                <div class="subject-filter-nav" id="subjectFilterNav">
                    <div style="text-align: center; padding: 1rem; color: #9ca3af;">
                        <i class="bi bi-hourglass-split"></i>
                        <span style="margin-left: 0.5rem;">Loading subjects...</span>
                    </div>
                </div>

                <!-- Subjects Grid -->
                <div class="textbooks-grid" id="textbooksGrid">
                    <div style="text-align: center; padding: 2rem; color: #9ca3af; grid-column: 1 / -1;">
                        <i class="bi bi-hourglass-split"></i>
                        <span style="margin-left: 0.5rem;">Loading subjects...</span>
                    </div>
                </div>

                <!-- View All Link -->
                <div class="view-all-section">
                    <a href="#" class="view-all-link" id="viewAllLink">
                        View all in <span id="currentSubject">Chemistry</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Step-by-Step Section -->
            <div class="step-by-step-section">
                <div class="step-by-step-content">
                    <!-- Left Side - Steps Visualization -->
                    <div class="step-by-step-visual">
                        <img src="/quizyall/assets/admin/images/step-by-step-night.170f7827.svg"
                            alt="Step-by-step explanations" class="step-by-step-image">
                    </div>

                    <!-- Right Side - Text Content -->
                    <div class="step-by-step-text">
                        <h2 class="step-by-step-title">Step-by-step explanations promote deeper understanding</h2>
                        <p class="step-by-step-description">
                            Step-by-step explanations break down complex concepts into smaller, more manageable pieces.
                            This approach enables you to grasp each step of the topic thoroughly before moving on to the
                            next, reducing the chances of confusion and promoting deeper understanding. Ultimately, you
                            will gain a comprehensive understanding of the subject matter, leading to improved retention
                            and recall for future exams or homework assignments.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Written by Experts Section -->
            <div class="written-by-experts-section">
                <div class="written-by-experts-content">
                    <!-- Left Side - Text Content -->
                    <div class="written-by-experts-text">
                        <h2 class="written-by-experts-title">Written by experts and verified for accuracy</h2>
                        <p class="written-by-experts-description">
                            Textbook solutions are written by subject-matter experts and verified for accuracy to
                            provide you with the best quality homework help for challenging problems. To ensure the
                            highest level of accuracy, the verification process involves a multi-step approach that
                            includes several rounds of review and feedback before any textbook solution is published.
                        </p>
                    </div>

                    <!-- Right Side - Image -->
                    <div class="written-by-experts-visual">
                        <img src="/quizyall/assets/admin/images/written-by-experts-night.e0eefcf7.svg"
                            alt="Written by experts" class="written-by-experts-image">
                    </div>
                </div>
            </div>

            <!-- Millions of Solutions Section -->
            <div class="millions-solutions-section">
                <div class="millions-solutions-content">
                    <!-- Left Side - Image -->
                    <div class="millions-solutions-visual">
                        <img src="/quizyall/assets/admin/images/millions-of-solutions-night.c49b3c70.svg"
                            alt="Millions of solutions" class="millions-solutions-image">
                    </div>

                    <!-- Right Side - Text Content -->
                    <div class="millions-solutions-text">
                        <h2 class="millions-solutions-title">Millions of solutions and counting</h2>
                        <p class="millions-solutions-description">
                            With millions of verified textbook solutions from 14,000 popular textbooks, you can rest
                            assured that our expansive solution library can support you in all of your toughest classes.
                            Our solutions are carefully crafted by expert educators to provide you with accurate and
                            comprehensive support. With our ever-growing library, you can tackle any academic challenge,
                            whether you're stumped on your <strong>biology homework</strong>, or need step-by-step
                            guidance for solving a complex <strong>calculus problem</strong>. From college to university
                            and beyond, our textbook solutions have you covered through every step of your scholastic
                            journey.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Explore Textbooks by Subject Section -->
            <div class="explore-subjects-section">
                <h2 class="explore-subjects-title">Explore our textbooks by subject</h2>
                <div class="subject-categories-grid">
                    <button class="subject-category-btn" data-subject="arts">
                        <div class="subject-category-icon" style="background: #ec4899;">
                            <i class="bi bi-building"></i>
                        </div>
                        <span>Arts and Humanities</span>
                    </button>
                    <button class="subject-category-btn" data-subject="languages">
                        <div class="subject-category-icon" style="background: #a855f7;">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <span>Languages</span>
                    </button>
                    <button class="subject-category-btn" data-subject="maths">
                        <div class="subject-category-icon" style="background: #f59e0b;">
                            <i class="bi bi-calculator"></i>
                        </div>
                        <span>Maths</span>
                    </button>
                    <button class="subject-category-btn" data-subject="science">
                        <div class="subject-category-icon" style="background: #3b82f6;">
                            <i class="bi bi-flask"></i>
                        </div>
                        <span>Science</span>
                    </button>
                    <button class="subject-category-btn" data-subject="social-sciences">
                        <div class="subject-category-icon" style="background: #14b8a6;">
                            <i class="bi bi-globe"></i>
                        </div>
                        <span>Social Sciences</span>
                    </button>
                    <button class="subject-category-btn" data-subject="other">
                        <div class="subject-category-icon" style="background: #60a5fa;">
                            <i class="bi bi-grid"></i>
                        </div>
                        <span>Other</span>
                    </button>
                </div>
            </div>

            <!-- Student Testimonials Section -->
            <div class="testimonials-section">
                <div class="testimonials-header">
                    <div class="tiktok-logo">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
                        </svg>
                    </div>
                    <h2 class="testimonials-title">What students are saying about Quizyall</h2>
                </div>
                <div class="testimonials-grid">
                    <div class="testimonial-card">
                        <p class="testimonial-quote">I got 94% on my biology final thanks to Quizyall 💙</p>
                        <div class="testimonial-user">
                            <div class="testimonial-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <span class="testimonial-username">Alliecat1987</span>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-quote">Quizyall got me through college and the first year of uni. I hope
                            this trend continues! 💪</p>
                        <div class="testimonial-user">
                            <div class="testimonial-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <span class="testimonial-username">Faith_resler</span>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <p class="testimonial-quote">The only way I pass my classes is by using Quizyall</p>
                        <div class="testimonial-user">
                            <div class="testimonial-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <span class="testimonial-username">Makethisacctfamous</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQs Section -->
            <div class="faqs-section">
                <h2 class="faqs-title">FAQs</h2>
                <div class="faqs-list">
                    <div class="faq-item">
                        <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">
                            <span>Are Quizyall textbook solutions good?</span>
                            <i class="bi bi-chevron-up"></i>
                        </button>
                        <div class="collapse show" id="faq1">
                            <div class="faq-answer">
                                <p>Yes! According to student feedback, Quizyall's textbook solutions are regarded as the
                                    highest-quality answers and explanations available. This is because the solutions are
                                    written and verified by subject matter experts. Each solution is broken down into steps
                                    so that students can learn each core concept before moving onto the next, reducing
                                    workload and improving comprehension and confidence. Where marks are at stake, the
                                    reliability of expert-produced solutions becomes key.</p>
                            </div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                            <span>Is Quizyall cheaper than Chegg's textbook solutions?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="collapse" id="faq2">
                            <div class="faq-answer">
                                <p>Yes, Quizyall offers competitive pricing for textbook solutions compared to other
                                    platforms. Our solutions are written and verified by subject matter experts, providing
                                    high-quality answers at an affordable price.</p>
                            </div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                            <span>Are Quizyall's textbook solutions free?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="collapse" id="faq3">
                            <div class="faq-answer">
                                <p>Quizyall offers both free and premium textbook solutions. Free users have access to a
                                    limited number of solutions, while premium subscribers get unlimited access to all
                                    textbook solutions and features.</p>
                            </div>
                        </div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">
                            <span>Where can I find textbook answers?</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="collapse" id="faq4">
                            <div class="faq-answer">
                                <p>You can find textbook answers on Quizyall by searching for your textbook's ISBN, title, or
                                    author. Our extensive library contains solutions from over 14,000 popular textbooks
                                    across various subjects.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- New Folder Modal -->
    <div class="new-folder-modal" id="newFolderModal" style="display: none;">
        <div class="new-folder-modal-overlay" onclick="hideNewFolderModal()"></div>
    <div class="new-folder-modal-content" onclick="event.stopPropagation();">
        <div class="new-folder-icon">
            <i class="bi bi-folder"></i>
        </div>
        <input type="text" class="new-folder-input" id="newFolderInput" placeholder="Name your folder"
            autocomplete="off">
            <div class="new-folder-buttons">
                <button class="new-folder-btn new-folder-btn-cancel" onclick="hideNewFolderModal()">Cancel</button>
                <button class="new-folder-btn new-folder-btn-create" id="newFolderCreateBtn" onclick="createNewFolder()"
                    disabled>Create</button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
   <?php include "../layouts/script.php"; ?>

    <script>
    // Load subjects dynamically
    async function loadSubjects() {
        const subjectFilterNav = document.getElementById('subjectFilterNav');
        const textbooksGrid = document.getElementById('textbooksGrid');
        
        try {
            console.log('Loading subjects...');
            const response = await fetch('/quizyall/backend/subjects/get_subjects.php?is_active=1');
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const text = await response.text();
            console.log('Subjects API response:', text);
            
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('Failed to parse JSON:', e);
                throw new Error('Invalid JSON response from server');
            }
            
            console.log('Parsed subjects data:', data);

            if (data.success && data.subjects && data.subjects.length > 0) {
                console.log(`Loaded ${data.subjects.length} subjects`);
                
                // Update "View all" link with first subject
                const firstSubject = data.subjects[0];
                const currentSubjectSpan = document.getElementById('currentSubject');
                if (currentSubjectSpan && firstSubject) {
                    currentSubjectSpan.textContent = firstSubject.name;
                }
                
                // Load subjects in filter navigation
                let firstSubjectIndex = true;
                if (subjectFilterNav) {
                    subjectFilterNav.innerHTML = data.subjects.map(subject => {
                        const activeClass = firstSubjectIndex ? 'active' : '';
                        firstSubjectIndex = false;
                        return `
                            <button class="subject-filter-btn ${activeClass}" data-subject="${escapeHtml(subject.slug)}" data-subject-id="${subject.id}">
                                ${escapeHtml(subject.name)}
                            </button>
                        `;
                    }).join('');

                    // Add click handlers for filter buttons
                    document.querySelectorAll('.subject-filter-btn').forEach(btn => {
                        btn.addEventListener('click', function() {
                            // Remove active class from all buttons
                            document.querySelectorAll('.subject-filter-btn').forEach(b => b.classList.remove('active'));
                            // Add active class to clicked button
                            this.classList.add('active');
                            
                            // Update "View all" link
                            const subjectName = this.textContent.trim();
                            if (currentSubjectSpan) {
                                currentSubjectSpan.textContent = subjectName;
                            }
                            
                            // Filter textbooks by subject
                            const subjectSlug = this.getAttribute('data-subject');
                            filterTextbooksBySubject(subjectSlug);
                        });
                    });
                }

                // Load textbooks for the first subject initially
                if (textbooksGrid && data.subjects.length > 0) {
                    const firstSubject = data.subjects[0];
                    console.log('First subject:', firstSubject);
                    loadTextbooksForSubject(firstSubject.id, firstSubject.name);
                } else {
                    console.log('No subjects found or textbooksGrid not available');
                }
            } else {
                if (subjectFilterNav) {
                    subjectFilterNav.innerHTML = `
                        <div style="text-align: center; padding: 1rem; color: #9ca3af;">
                            <i class="bi bi-inbox"></i>
                            <span style="margin-left: 0.5rem;">No subjects found</span>
                        </div>
                    `;
                }
                if (textbooksGrid) {
                    textbooksGrid.innerHTML = `
                        <div style="text-align: center; padding: 2rem; color: #9ca3af; grid-column: 1 / -1;">
                            <i class="bi bi-inbox"></i>
                            <span style="margin-left: 0.5rem;">No subjects found</span>
                        </div>
                    `;
                }
            }
        } catch (error) {
            console.error('Error loading subjects:', error);
            if (subjectFilterNav) {
                subjectFilterNav.innerHTML = `
                    <div style="text-align: center; padding: 1rem; color: #ef4444;">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span style="margin-left: 0.5rem;">Error loading subjects</span>
                    </div>
                `;
            }
            if (textbooksGrid) {
                textbooksGrid.innerHTML = `
                    <div style="text-align: center; padding: 2rem; color: #ef4444; grid-column: 1 / -1;">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span style="margin-left: 0.5rem;">Error loading subjects</span>
                    </div>
                `;
            }
        }
    }

    // Escape HTML to prevent XSS
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Load textbooks for a specific subject
    async function loadTextbooksForSubject(subjectId, subjectName) {
        const textbooksGrid = document.getElementById('textbooksGrid');
        
        if (!textbooksGrid) return;
        
        try {
            // Show loading state
            textbooksGrid.innerHTML = `
                <div style="text-align: center; padding: 2rem; color: #9ca3af; grid-column: 1 / -1;">
                    <i class="bi bi-hourglass-split"></i>
                    <span style="margin-left: 0.5rem;">Loading textbooks...</span>
                </div>
            `;
            
            // Fetch textbooks for this subject
            console.log('Loading textbooks for subject ID:', subjectId);
            const response = await fetch(`/quizyall/backend/textbooks/get_textbooks.php?is_active=1&subject_id=${subjectId}`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const text = await response.text();
            console.log('Textbooks API response:', text);
            
            let data;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('Failed to parse JSON:', e);
                throw new Error('Invalid JSON response from server');
            }
            
            console.log('Parsed textbooks data:', data);
            
            if (data.success && data.textbooks && data.textbooks.length > 0) {
                console.log(`Found ${data.textbooks.length} textbooks`);
                const textbooks = data.textbooks;
                
                // Display textbooks in the grid
                textbooksGrid.innerHTML = textbooks.map(textbook => {
                    let coverImg = null;
                    if (textbook.cover_image) {
                        // Handle different path formats
                        if (textbook.cover_image.startsWith('http')) {
                            coverImg = textbook.cover_image;
                        } else if (textbook.cover_image.startsWith('/quizyall/')) {
                            coverImg = textbook.cover_image;
                        } else if (textbook.cover_image.startsWith('assets/')) {
                            coverImg = `/quizyall/${textbook.cover_image}`;
                        } else {
                            coverImg = `/quizyall/${textbook.cover_image}`;
                        }
                    }
                    
                    // Format edition
                    let editionText = '';
                    if (textbook.edition) {
                        const editionNum = parseInt(textbook.edition);
                        if (!isNaN(editionNum)) {
                            const suffix = editionNum === 1 ? 'st' : editionNum === 2 ? 'nd' : editionNum === 3 ? 'rd' : 'th';
                            editionText = `${editionNum}${suffix} Edition`;
                        } else {
                            editionText = `${textbook.edition} Edition`;
                        }
                    }
                    
                    // Format authors
                    let authorsText = '';
                    if (textbook.authors) {
                        try {
                            const authors = JSON.parse(textbook.authors);
                            if (Array.isArray(authors) && authors.length > 0) {
                                authorsText = authors.slice(0, 3).join(', ');
                                if (authors.length > 3) {
                                    authorsText += `, ...`;
                                }
                            }
                        } catch (e) {
                            authorsText = textbook.authors.length > 50 ? textbook.authors.substring(0, 50) + '...' : textbook.authors;
                        }
                    }
                    
                    const isbnText = textbook.isbn || '';
                    const solutionsCount = textbook.solutions_count || 0;
                    const bgColor = '#3b82f6';
                    const iconClass = 'bi-book';
                    
                    return `
                        <a href="/quizyall/textbook-view?isbn=${encodeURIComponent(textbook.isbn)}" class="textbook-card-link" style="text-decoration: none; display: block;">
                            <div class="textbook-card">
                                <div class="textbook-cover">
                                    ${coverImg ? `
                                        <img src="${escapeHtml(coverImg)}" alt="${escapeHtml(textbook.title)}" class="textbook-cover-img" onerror="this.onerror=null; this.parentElement.innerHTML='<div style=\\'width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:${escapeHtml(bgColor)};\\'><i class=\\'bi ${escapeHtml(iconClass)}\\' style=\\'font-size:3rem;color:#fff;\\'></i></div>'">
                                    ` : `
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:${escapeHtml(bgColor)};">
                                            <i class="bi ${escapeHtml(iconClass)}" style="font-size:3rem;color:#fff;"></i>
                                        </div>
                                    `}
                                </div>
                                <div class="textbook-info">
                                    <h3 class="textbook-title">${escapeHtml(textbook.title)}</h3>
                                    ${editionText && isbnText ? `
                                        <div class="textbook-meta" style="margin-bottom: 0.5rem; color: #9ca3af; font-size: 0.875rem;">
                                            ${escapeHtml(editionText)} · ISBN: ${escapeHtml(isbnText)}
                                        </div>
                                    ` : editionText ? `
                                        <div class="textbook-meta" style="margin-bottom: 0.5rem; color: #9ca3af; font-size: 0.875rem;">
                                            ${escapeHtml(editionText)}
                                        </div>
                                    ` : isbnText ? `
                                        <div class="textbook-meta" style="margin-bottom: 0.5rem; color: #9ca3af; font-size: 0.875rem;">
                                            ISBN: ${escapeHtml(isbnText)}
                                        </div>
                                    ` : ''}
                                    ${authorsText ? `
                                        <div class="textbook-authors" style="margin-bottom: 0.75rem; color: #9ca3af; font-size: 0.875rem; line-height: 1.4;">
                                            ${escapeHtml(authorsText)}
                                        </div>
                                    ` : ''}
                                    <button class="textbook-solutions-btn">
                                        <i class="bi bi-check-circle"></i>
                                        ${solutionsCount.toLocaleString()} solutions
                                    </button>
                                </div>
                            </div>
                        </a>
                    `;
                }).join('');
            } else {
                console.log('No textbooks found. Response:', data);
                textbooksGrid.innerHTML = `
                    <div style="text-align: center; padding: 2rem; color: #9ca3af; grid-column: 1 / -1;">
                        <i class="bi bi-inbox"></i>
                        <span style="margin-left: 0.5rem;">No textbooks found for ${escapeHtml(subjectName || 'this subject')}</span>
                        ${data.message ? `<div style="margin-top: 0.5rem; font-size: 0.85rem; color: #586380;">${escapeHtml(data.message)}</div>` : ''}
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error loading textbooks:', error);
            textbooksGrid.innerHTML = `
                <div style="text-align: center; padding: 2rem; color: #ef4444; grid-column: 1 / -1;">
                    <i class="bi bi-exclamation-triangle"></i>
                    <span style="margin-left: 0.5rem;">Error loading textbooks</span>
                </div>
            `;
        }
    }

    // Filter textbooks by subject
    async function filterTextbooksBySubject(subjectSlug) {
        const textbooksGrid = document.getElementById('textbooksGrid');
        const currentSubjectSpan = document.getElementById('currentSubject');
        
        // Find subject by slug and load textbooks for that subject
        try {
            const response = await fetch('/quizyall/backend/subjects/get_subjects.php?is_active=1');
            const data = await response.json();
            
            if (data.success && data.subjects) {
                const selectedSubject = data.subjects.find(s => s.slug === subjectSlug);
                if (selectedSubject) {
                    if (currentSubjectSpan) {
                        currentSubjectSpan.textContent = selectedSubject.name;
                    }
                    // Load textbooks for the selected subject
                    loadTextbooksForSubject(selectedSubject.id, selectedSubject.name);
                }
            }
        } catch (error) {
            console.error('Error loading subjects:', error);
        }
    }

    // Load subjects on page load
    document.addEventListener('DOMContentLoaded', loadSubjects);
    </script>