<body>
    <?php
    // Detect if we're in root (index.php) or in pages directory
    $current_file = $_SERVER['PHP_SELF'];
    $is_root = (basename($current_file) == 'index.php');
    $base_path = $is_root ? '' : '../';
    $home_path = '/quizyall/'; // Always use absolute path (clean URL)
    $pages_path = $is_root ? 'view/website/pages/' : '';
    ?>
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4 shadow-sm">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand fw-bold" href="<?php echo $home_path; ?>" style="color: #1a56db; font-size: 1.5rem;">
            Quizyall
            </a>

            <!-- Navbar Toggler for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Items -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto align-items-center">
                    <!-- Subjects Dropdown -->
                    <li class="nav-item dropdown subjects-dropdown-wrapper">
                        <a class="nav-link dropdown-toggle text-dark fw-normal" href="#" id="subjectsDropdown"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Subjects
                        </a>
                        <div class="dropdown-menu subjects-mega-menu" aria-labelledby="subjectsDropdown">
                            <!-- Two Column Layout -->
                            <div class="subjects-menu-content">
                                <!-- Left Column - Categories -->
                                <div class="subjects-categories-column">
                                    <div class="subject-category-item active" data-category="exams">
                                        <div class="subject-category-icon exams-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor"
                                                    stroke-width="2" fill="none" />
                                                <text x="12" y="16" text-anchor="middle" font-size="10"
                                                    font-weight="bold" fill="currentColor">EN</text>
                                                <path d="M8 8h8M8 12h8M8 16h4" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Exams</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="subject-category-item" data-category="literature">
                                        <div class="subject-category-icon literature-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" />
                                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"
                                                    stroke="currentColor" stroke-width="2" />
                                                <path d="M8 7h8M8 11h8" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Literature</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="subject-category-item" data-category="arts">
                                        <div class="subject-category-icon arts-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M12 2L2 7l10 5 10-5-10-5z" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Arts and Humanities</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="subject-category-item" data-category="languages">
                                        <div class="subject-category-icon languages-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" />
                                                <path d="M8 12h8M12 8v8" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Languages</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="subject-category-item" data-category="math">
                                        <div class="subject-category-icon math-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path d="M12 2L2 12l10 10 10-10L12 2z" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M8 8h8M8 12h8M8 16h8" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Math</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="subject-category-item" data-category="science">
                                        <div class="subject-category-icon science-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path
                                                    d="M9 2v6M15 2v6M5 10h14M4 10h16v10a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V10z"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Science</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="subject-category-item" data-category="social">
                                        <div class="subject-category-icon social-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor"
                                                    stroke-width="2" />
                                                <path d="M3 9h18M9 3v18" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Social Science</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="subject-category-item" data-category="other">
                                        <div class="subject-category-icon other-icon">
                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor"
                                                    stroke-width="2" />
                                                <path d="M8 8h8M8 12h8M8 16h4" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" />
                                            </svg>
                                        </div>
                                        <span class="subject-category-name">Other</span>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                </div>
                                <!-- Right Column - Sub-items -->
                                <div class="subjects-items-column">
                                    <div class="subject-items-list" id="examsItems">
                                        <a href="/quizyall/exam-prep?exam=IELTS" class="subject-item-link">IELTS®</a>
                                        <a href="/quizyall/exam-prep?exam=TOEFL" class="subject-item-link">TOEFL®</a>
                                        <a href="/quizyall/exam-prep?exam=TOEIC" class="subject-item-link">TOEIC®</a>
                                    </div>
                                    <div class="subject-items-list" id="literatureItems" style="display: none;">
                                        <a href="/quizyall/literature?type=novels" class="subject-item-link">Novels</a>
                                        <a href="/quizyall/literature?type=poems" class="subject-item-link">Poems</a>
                                        <a href="/quizyall/literature?type=plays" class="subject-item-link">Plays</a>
                                    </div>
                                    <div class="subject-items-list" id="artsItems" style="display: none;">
                                        <a href="/quizyall/book-flashcards?book=Philosophy"
                                            class="subject-item-link">Philosophy</a>
                                        <a href="/quizyall/book-flashcards?book=History"
                                            class="subject-item-link">History</a>
                                        <a href="/quizyall/book-flashcards?book=English"
                                            class="subject-item-link">English</a>
                                        <a href="/quizyall/book-flashcards?book=Film and TV" class="subject-item-link">Film
                                            and TV</a>
                                        <a href="/quizyall/book-flashcards?book=Music" class="subject-item-link">Music</a>
                                        <a href="/quizyall/book-flashcards?book=Dance" class="subject-item-link">Dance</a>
                                        <a href="/quizyall/book-flashcards?book=Theater"
                                            class="subject-item-link">Theater</a>
                                        <a href="/quizyall/book-flashcards?book=Arts and Humanities"
                                            class="subject-item-link">View all</a>
                                    </div>
                                    <div class="subject-items-list" id="languagesItems" style="display: none;">
                                        <a href="/quizyall/book-flashcards?book=French" class="subject-item-link">French</a>
                                        <a href="/quizyall/book-flashcards?book=Spanish"
                                            class="subject-item-link">Spanish</a>
                                        <a href="/quizyall/book-flashcards?book=German" class="subject-item-link">German</a>
                                        <a href="/quizyall/book-flashcards?book=Latin" class="subject-item-link">Latin</a>
                                        <a href="/quizyall/book-flashcards?book=English Language"
                                            class="subject-item-link">English</a>
                                        <a href="/quizyall/book-flashcards?book=Languages" class="subject-item-link">View
                                            all</a>
                                    </div>
                                    <div class="subject-items-list" id="mathItems" style="display: none;">
                                        <a href="/quizyall/book-flashcards?book=Arithmetic"
                                            class="subject-item-link">Arithmetic</a>
                                        <a href="/quizyall/book-flashcards?book=Geometry"
                                            class="subject-item-link">Geometry</a>
                                        <a href="/quizyall/book-flashcards?book=Algebra"
                                            class="subject-item-link">Algebra</a>
                                        <a href="/quizyall/book-flashcards?book=Statistics"
                                            class="subject-item-link">Statistics</a>
                                        <a href="/quizyall/book-flashcards?book=Calculus"
                                            class="subject-item-link">Calculus</a>
                                        <a href="/quizyall/book-flashcards?book=Math Foundations"
                                            class="subject-item-link">Math Foundations</a>
                                        <a href="/quizyall/book-flashcards?book=Probability"
                                            class="subject-item-link">Probability</a>
                                        <a href="/quizyall/book-flashcards?book=Math" class="subject-item-link">View all</a>
                                    </div>
                                    <div class="subject-items-list" id="scienceItems" style="display: none;">
                                        <a href="/quizyall/book-flashcards?book=Biology"
                                            class="subject-item-link">Biology</a>
                                        <a href="/quizyall/book-flashcards?book=Chemistry"
                                            class="subject-item-link">Chemistry</a>
                                        <a href="/quizyall/book-flashcards?book=Physics"
                                            class="subject-item-link">Physics</a>
                                        <a href="/quizyall/book-flashcards?book=Medicine"
                                            class="subject-item-link">Medicine</a>
                                        <a href="/quizyall/book-flashcards?book=Computer Science"
                                            class="subject-item-link">Computer Science</a>
                                        <a href="/quizyall/book-flashcards?book=Engineering"
                                            class="subject-item-link">Engineering</a>
                                        <a href="/quizyall/book-flashcards?book=Earth Science"
                                            class="subject-item-link">Earth Science</a>
                                        <a href="/quizyall/book-flashcards?book=Science" class="subject-item-link">View
                                            all</a>
                                    </div>
                                    <div class="subject-items-list" id="socialItems" style="display: none;">
                                        <a href="/quizyall/book-flashcards?book=Psychology"
                                            class="subject-item-link">Psychology</a>
                                        <a href="/quizyall/book-flashcards?book=Business"
                                            class="subject-item-link">Business</a>
                                        <a href="/quizyall/book-flashcards?book=Sociology"
                                            class="subject-item-link">Sociology</a>
                                        <a href="/quizyall/book-flashcards?book=Economics"
                                            class="subject-item-link">Economics</a>
                                        <a href="/quizyall/book-flashcards?book=Law" class="subject-item-link">Law</a>
                                        <a href="/quizyall/book-flashcards?book=Human Geography"
                                            class="subject-item-link">Human Geography</a>
                                        <a href="/quizyall/book-flashcards?book=Political Science"
                                            class="subject-item-link">Political Science</a>
                                        <a href="/quizyall/book-flashcards?book=Social Science"
                                            class="subject-item-link">View all</a>
                                    </div>
                                    <div class="subject-items-list" id="otherItems" style="display: none;">
                                        <a href="/quizyall/book-flashcards?book=Hobbies"
                                            class="subject-item-link">Hobbies</a>
                                        <a href="/quizyall/book-flashcards?book=Sports" class="subject-item-link">Sports</a>
                                        <a href="/quizyall/book-flashcards?book=Computer Skills"
                                            class="subject-item-link">Computer Skills</a>
                                        <a href="/quizyall/book-flashcards?book=Other" class="subject-item-link">View all</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>

                <!-- Search Bar -->
                <div class="search-container mx-auto">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-secondary"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" placeholder="Search for flashcards"
                            aria-label="Search for flashcards">
                    </div>
                </div>

                <!-- Right Side Actions -->
                <div class="d-flex align-items-center ms-auto">
                    <a href="/quizyall/signup" class="text-decoration-none me-4 fw-normal" style="color: #1a56db;">
                        <i class="bi bi-plus-circle me-1"></i>Create
                    </a>
                    <a href="/quizyall/login" class="btn btn-primary rounded-pill px-4 text-decoration-none">
                        Log in
                    </a>
                </div>
            </div>
        </div>
    </nav>