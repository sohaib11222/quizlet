<?php 
// Load path configuration first
require_once "view/website/config/paths.php";
include "view/website/layouts/head.php"; 
?>


<?php include "view/website/layouts/navbar.php";?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="hero-content text-center">
            <h1 class="hero-title">How do you want to study?</h1>
            <p class="hero-description">Master whatever you're learning with Quizyall's interactive flashcards,
                practice tests, and study activities.</p>
            <a href="/quizyall/signup" class="btn btn-primary btn-signup rounded-pill text-decoration-none">Sign up for free</a>
            <div class="mt-3">
                <a href="/quizyall/teachers" class="teacher-link">I'm a teacher</a>
            </div>
        </div>
    </div>
</section>

<!-- Study Cards Section -->
<section class="study-cards-section py-5">
    <div class="cards-container">
        <div class="cards-wrapper" id="cardsWrapper">
            <div class="cards-slider" id="cardsSlider">
                <a href="#" class="study-card-link">
                    <div class="study-card" style="background: #423ED8;">
                        <p class="card-title" style="color: white;">Flashcards</p>
                        <img src="<?php echo image_url('ZpFuUR5LeNNTxHxc_2Flashcards@2x.avif'); ?>" alt="Flashcards" class="me-2">
                    </div>
                </a>

                <a href="#" class="study-card-link">
                    <div class="study-card" style="background: #FFC38C;">
                        <p class="card-title" style="color: black;">Practice Tests</p>
                        <img src="<?php echo image_url('ZpFuYB5LeNNTxHxd_3PracticeTests@2x.avif'); ?>"
                            alt="Practice Tests" style="margin-right: 20px">
                    </div>
                </a>

                <a href="#" class="study-card-link">
                    <div class="study-card" style="background: #98F1D1;">
                        <p class="card-title" style="color: black;">Expert Solutions</p>
                        <img src="<?php echo image_url('ZpWg2x5LeNNTxK_n_5Expertsolutions@2x.avif'); ?>"
                            alt="Expert Solutions" class="me-2">
                    </div>
                </a>

                <a href="#" class="study-card-link">
                    <div class="study-card" style="background: #98E3FF;">
                        <p class="card-title" style="color: black;">Learn</p>
                        <img src="<?php echo image_url('ZpFubx5LeNNTxHxg_4Learn@2x.avif'); ?>" alt="Learn" class="me-2">
                    </div>
                </a>

                <a href="#" class="study-card-link">
                    <div class="study-card" style="background: #d0b3ff;">
                        <p class="card-title" style="color: black;">Study Guides</p>
                        <img src="<?php echo image_url('ZpFuOB5LeNNTxHxU_1SG@2x.avif'); ?>" alt="Study Guides" class="me-2">
                    </div>
                </a>
            </div>
        </div>

        <button type="button" class="arrow-btn left-arrow" id="prevBtn">
            <i class="bi bi-chevron-left"></i>
        </button>
        <button type="button" class="arrow-btn right-arrow" id="nextBtn">
            <i class="bi bi-chevron-right"></i>
        </button>
    </div>
</section>

<!-- Study Guides Section -->
<section class="py-5">
    <div class="container-fluid section-container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="p-4 d-flex align-items-center justify-content-center">
                    <img src="<?php echo image_url('ZpWfEh5LeNNTxK_T_study-guides-image.avif'); ?>" alt="Study Guides"
                        class="img-fluid study-guides-img me-2">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 p-lg-5 bg-white rounded-3 h-100 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-dark mb-4 fs-1">Make class material instantly studiable</h2>
                    <p class="text-secondary mb-4 fs-5">Turn your slides, videos, and notes into flashcard sets,
                        practice tests, and study guides.</p>
                    <a href="/quizyall/signup" class="btn btn-primary rounded-pill px-4 align-self-start study-guides-btn text-decoration-none">Try it
                        out</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Test Prep Section -->
<section class="py-5">
    <div class="container-fluid section-container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-2 order-lg-1">
                <div class="p-4 p-lg-5 bg-white rounded-3 h-100 d-flex flex-column justify-content-center">
                    <h2 class="fw-bold text-dark mb-4 fs-1">Test prep for any subject</h2>
                    <p class="text-secondary mb-4 fs-5">Memorize anything with personalized practice tests and study
                        sessions in Learn. 98% of students say Quizyall has improved their understanding.</p>
                    <a href="/quizyall/signup" class="btn btn-primary rounded-pill px-4 align-self-start test-prep-btn text-decoration-none">Get
                        started</a>
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2">
                <div class="p-4 d-flex align-items-center justify-content-center">
                    <img src="<?php echo image_url('ZpWfEx5LeNNTxK_U_learn-image.avif'); ?>" alt="Test Prep"
                        class="img-fluid test-prep-img me-2">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Teachers Section -->
<section class="py-5" style="background: #decef8;">
    <div class="container-fluid section-container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-2 order-lg-1">
                <div class="p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                    <span class="small fw-bold text-dark text-uppercase mb-2">TEACHERS</span>
                    <h2 class="fw-bold text-dark mb-4 fs-1">Empower your students</h2>
                    <p class="text-dark mb-4 fs-5">Help every student confidently learn anything. With free
                        flashcard sets, study modes, and in-class games like Quizyall Live, you can instantly create
                        a more engaged classroom.</p>
                    <a href="/quizyall/signup" class="btn btn-primary rounded-pill px-4 align-self-start mb-3 teachers-btn text-decoration-none">Sign up as
                        a
                        teacher</a>
                    <a href="/quizyall/signup" class="text-primary text-decoration-none fw-medium">See how teachers use Quizyall</a>
                </div>
            </div>
            <div class="col-lg-6 order-1 order-lg-2">
                <div class="p-4 d-flex align-items-center justify-content-center">
                    <img src="<?php echo image_url('ZpFqjB5LeNNTxHvk_teacher-image-LOH.avif'); ?>" alt="Teachers"
                        class="img-fluid rounded-3 teachers-img me-2">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Popular Flashcard Sets Section -->
<section class="py-5 flashcard-sets-section">
    <div class="container-fluid flashcard-sets-container">
        <h2 class="fw-bold text-dark mb-4 text-center">Popular flashcard sets</h2>
        <div class="row g-4 flashcard-sets-row">
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">The Call of the Wild Vocabulary</h3>
                        <span class="badge flashcard-badge rounded-pill">35 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">kayselavin</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="flashcard-title flex-grow-1">ZhenBang Level 1 Unit 5 Lesson B 季节</h3>
                            <img src="<?php echo image_url('jYw9jNGtBOLpHRBHkSK-rw_m.jpg'); ?>" alt="Strawberry"
                                class="flashcard-small-image me-2">
                        </div>
                        <span class="badge flashcard-badge rounded-pill">39 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">JaneWang6</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="flashcard-title flex-grow-1">GED Social Studies</h3>
                            <img src="<?php echo image_url('OWqN-Xv7cO2ykHp1HcG-Ww_m.jpg'); ?>" alt="Social Studies"
                                class="flashcard-small-image me-2">
                        </div>
                        <span class="badge flashcard-badge rounded-pill">23 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">jennifer_teknipp</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">ELA Practice Exam</h3>
                        <span class="badge flashcard-badge rounded-pill">112 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">dingmann_hudson</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Ch. 36 Quiz Review</h3>
                        <span class="badge flashcard-badge rounded-pill">20 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">Adamcito12</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="flashcard-title flex-grow-1">Unit 6 Test Review: The Federalist Era</h3>
                            <img src="<?php echo image_url('CaDQQYj73AfhEpicYmiwVg_m.jpg'); ?>" alt="Produce"
                                class="flashcard-small-image me-2">
                        </div>
                        <span class="badge flashcard-badge rounded-pill">34 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">Kellie_Greenfield</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Biology Chapter 5: Cell Structure</h3>
                        <span class="badge flashcard-badge rounded-pill">45 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">sarah_bio123</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="flashcard-title flex-grow-1">World History: Ancient Civilizations</h3>
                            <img src="<?php echo image_url('jYw9jNGtBOLpHRBHkSK-rw_m.jpg'); ?>" alt="History"
                                class="flashcard-small-image me-2">
                        </div>
                        <span class="badge flashcard-badge rounded-pill">67 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">history_teacher</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Spanish Vocabulary: Food & Dining</h3>
                        <span class="badge flashcard-badge rounded-pill">28 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">spanish_learner</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Chemistry: Periodic Table Elements</h3>
                        <span class="badge flashcard-badge rounded-pill">118 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">chem_student</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="flashcard-title flex-grow-1">French Grammar: Verb Conjugations</h3>
                            <img src="<?php echo image_url('OWqN-Xv7cO2ykHp1HcG-Ww_m.jpg'); ?>" alt="French"
                                class="flashcard-small-image me-2">
                        </div>
                        <span class="badge flashcard-badge rounded-pill">52 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">french_tutor</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Physics: Newton's Laws of Motion</h3>
                        <span class="badge flashcard-badge rounded-pill">31 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">physics_pro</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Literature: Shakespeare's Sonnets</h3>
                        <span class="badge flashcard-badge rounded-pill">42 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">lit_enthusiast</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="flashcard-title flex-grow-1">Geography: World Capitals</h3>
                            <img src="<?php echo image_url('CaDQQYj73AfhEpicYmiwVg_m.jpg'); ?>" alt="Geography"
                                class="flashcard-small-image me-2">
                        </div>
                        <span class="badge flashcard-badge rounded-pill">195 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">geo_explorer</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Mathematics: Algebra Basics</h3>
                        <span class="badge flashcard-badge rounded-pill">38 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">math_wizard</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Art History: Renaissance Period</h3>
                        <span class="badge flashcard-badge rounded-pill">56 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">art_lover</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="flashcard-title flex-grow-1">Psychology: Cognitive Development</h3>
                            <img src="<?php echo image_url('jYw9jNGtBOLpHRBHkSK-rw_m.jpg'); ?>" alt="Psychology"
                                class="flashcard-small-image me-2">
                        </div>
                        <span class="badge flashcard-badge rounded-pill">49 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">psych_student</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="flashcard-card">
                    <div class="flashcard-content">
                        <h3 class="flashcard-title">Computer Science: Data Structures</h3>
                        <span class="badge flashcard-badge rounded-pill">63 terms</span>
                        <div class="flashcard-user mt-2">
                            <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="User avatar"
                                class="user-avatar me-2">
                            <span class="user-name">code_master</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-center align-items-center gap-3 mt-4">
            <button class="btn btn-outline-secondary rounded-circle pagination-btn" id="flashcardPrevBtn" type="button">
                <i class="bi bi-chevron-left"></i>
            </button>
            <span class="pagination-text" id="flashcardPageText">1/3</span>
            <button class="btn btn-outline-secondary rounded-circle pagination-btn" id="flashcardNextBtn" type="button">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- Footer -->
<?php include "view/website/layouts/footer.php"; ?>
<!-- Bootstrap JS -->

<?php include "view/website/layouts/script.php"; ?>

