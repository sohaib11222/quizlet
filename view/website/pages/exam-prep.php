<?php include "../layouts/head.php"; ?>


<?php include "../layouts/navbar.php";?>

    <div class="exam-prep-page">
        <!-- Header -->
        <header class="exam-prep-header">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-3">
                        <a href="/quizyall/" style="text-decoration: none; color: inherit;">
                            <div class="exam-prep-logo">Q</div>
                        </a>
                        <h1 class="exam-prep-title" id="examTitle">Exam Prep for TOEFL iBT®</h1>
                    </div>
                    <div class="exam-prep-actions">
                        <button class="exam-prep-action-btn">
                            <i class="bi bi-bookmark"></i>
                            <span>Save</span>
                        </button>
                        <button class="exam-prep-action-btn">
                            <i class="bi bi-upload"></i>
                        </button>
                        <button class="exam-prep-action-btn">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="exam-prep-content">
            <div class="container">
                <!-- Recommended Badge -->
                <p class="exam-prep-recommended">Recommended by Quizyall</p>

                <!-- Description -->
                <p class="exam-prep-description" id="examDescription">
                    Thousands of expert-verified TOEFL iBT® practice questions and digital flashcards - all designed to help you feel ready for test day.
                </p>

                <!-- Filters -->
                <div class="exam-prep-filters">
                    <button class="exam-prep-filter-btn active">All</button>
                    <button class="exam-prep-filter-btn">Beginner Vocabulary</button>
                    <button class="exam-prep-filter-btn">Intermediate Vocabulary</button>
                    <button class="exam-prep-filter-btn">Advanced Vocabulary</button>
                    <button class="exam-prep-filter-btn">Word and Sentence Basics</button>
                    <button class="exam-prep-filter-btn">Phrases and...</button>
                </div>

                <!-- Content List -->
                <div class="exam-prep-section-title">For you</div>
                <ul class="exam-prep-set-list" id="examPrepSetList">
                    <li class="exam-prep-set-item">
                        <div class="exam-prep-set-icon">
                            <i class="bi bi-card-text"></i>
                        </div>
                        <div class="exam-prep-set-content">
                            <div class="exam-prep-set-title">TOEFL: Beginner Activities and Hobbies Vocabulary Set 1</div>
                            <div class="exam-prep-set-meta">47 cards • by Quizyall</div>
                        </div>
                    </li>
                    <li class="exam-prep-set-item">
                        <div class="exam-prep-set-icon">
                            <i class="bi bi-card-text"></i>
                        </div>
                        <div class="exam-prep-set-content">
                            <div class="exam-prep-set-title">TOEFL: Beginner Activities and Hobbies Vocabulary Set 2</div>
                            <div class="exam-prep-set-meta">44 cards • by Quizyall</div>
                        </div>
                    </li>
                    <li class="exam-prep-set-item">
                        <div class="exam-prep-set-icon">
                            <i class="bi bi-card-text"></i>
                        </div>
                        <div class="exam-prep-set-content">
                            <div class="exam-prep-set-title">TOEFL: Beginner Anatomy, Health, and Beauty Vocabulary Set 1</div>
                            <div class="exam-prep-set-meta">55 cards • by Quizyall</div>
                        </div>
                    </li>
                </ul>

                <!-- Sign-up Banner -->
                <div class="exam-prep-signup-banner">
                    <h2 class="exam-prep-signup-title">Sign up to view this course content. It's free!</h2>
                    <p class="exam-prep-signup-text">
                        By signing up, you accept Quizyall's <a href="#" class="exam-prep-signup-links">Terms of Service</a> and <a href="#" class="exam-prep-signup-links">Privacy Policy</a>
                    </p>
                    <div class="exam-prep-signup-buttons">
                        <button class="exam-prep-signup-btn exam-prep-signup-btn-google">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M19.6 10.2273C19.6 9.51818 19.5364 8.83636 19.4182 8.18182H10V12.05H15.3818C15.15 13.3 14.4455 14.3591 13.3864 15.0682V17.5773H16.6182C18.5091 15.8364 19.6 13.2727 19.6 10.2273Z" fill="#4285F4"/>
                                <path d="M10 20C12.7 20 14.9636 19.1045 16.6182 17.5773L13.3864 15.0682C12.4909 15.6682 11.3455 16.0227 10 16.0227C7.39545 16.0227 5.19091 14.2636 4.40455 11.9H1.06364V14.4909C2.70909 17.7591 6.09091 20 10 20Z" fill="#34A853"/>
                                <path d="M4.40455 11.9C4.20455 11.3 4.09091 10.6591 4.09091 10C4.09091 9.34091 4.20455 8.7 4.40455 8.1V5.50909H1.06364C0.386364 6.85909 0 8.38636 0 10C0 11.6136 0.386364 13.1409 1.06364 14.4909L4.40455 11.9Z" fill="#FBBC05"/>
                                <path d="M10 3.97727C11.4682 3.97727 12.7864 4.48182 13.8227 5.47273L16.6909 2.60455C14.9591 0.990909 12.6955 0 10 0C6.09091 0 2.70909 2.24091 1.06364 5.50909L4.40455 8.1C5.19091 5.73636 7.39545 3.97727 10 3.97727Z" fill="#EA4335"/>
                            </svg>
                            <span>Continue with Google</span>
                        </button>
                        <button class="exam-prep-signup-btn exam-prep-signup-btn-email">
                            <i class="bi bi-envelope"></i>
                            <span>Sign up with email</span>
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>

<?php include "../layouts/script.php";?>

