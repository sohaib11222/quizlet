<?php 
// Load path configuration first
require_once "../config/paths.php";
include "../layouts/head.php"; 
?>


<?php include "../layouts/navbar.php";?>

    <div class="literature-page">
        <!-- Breadcrumb -->
        <div class="literature-breadcrumb">
            <div class="container" style="max-width: 80%; margin: 0 auto;">
                <p class="literature-breadcrumb-text" id="literatureBreadcrumb">Literature / Novels and Short Stories
                </p>
            </div>
        </div>

        <!-- Hero Section -->
        <section class="literature-hero">
            <!-- Left Panel -->
            <div class="literature-hero-left">
                <div class="literature-hero-left-content">
                    <div class="literature-verified-badge">VERIFIED CONTENT</div>
                    <h1 class="literature-title" id="literatureTitle">Novels and Short Stories</h1>
                    <h2 class="literature-subtitle">Literature Guides</h2>
                    <p class="literature-description" id="literatureDescription">
                        Explore your favorite novels and short stories on Quizyall! Access comprehensive summaries and
                        analyses, curated flashcards, discussion questions, and AI quizzes for enhanced understanding
                        and
                        exam prep.
                    </p>
                </div>
            </div>

            <!-- Right Panel -->
            <div class="literature-hero-right">
                <div class="literature-shape literature-shape-1"></div>
                <div class="literature-shape literature-shape-2"></div>
                <div class="literature-shape literature-shape-3"></div>
                <div class="literature-sparkle">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M20 5L22 15L30 18L22 21L20 31L18 21L10 18L18 15Z" fill="currentColor" />
                        <circle cx="20" cy="18" r="2" fill="currentColor" />
                    </svg>
                </div>
                <div class="literature-image-wrapper">
                    <img src="<?php echo image_url('Zs6RM0aF0TcGJcpR_Photo.svg'); ?>" alt="Student studying"
                        class="literature-image">
                </div>
            </div>
        </section>

        <!-- Books Section -->
        <section class="literature-books-section">
            <div class="literature-books-content">
                <div class="literature-books-header">
                    <h2 class="literature-books-title">Explore your Favorite Novels and Short Stories</h2>
                    <h3 class="literature-books-subtitle">14 - 17th Century Fiction</h3>
                </div>
                <div class="literature-books-grid">
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('ZtWtnEaF0TcGJq6r_Group11095-1-.avif'); ?>" alt="Don Quixote"
                            class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">Don Quixote</div>
                            <div class="literature-book-author">Miguel de Cervantes</div>
                        </div>
                    </div>
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('ZziyC68jQArT08Fn_AnimalFarm-Cover-3-.avif'); ?>"
                            alt="The Canterbury Tales" class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">The Canterbury Tales</div>
                            <div class="literature-book-author">Chaucer</div>
                        </div>
                    </div>
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('ZtW6i0aF0TcGJrDI_81ONqQ0HpcL._SL1444_.avif'); ?>"
                            alt="The Decameron" class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">The Decameron</div>
                            <div class="literature-book-author">Giovanni Boccaccio</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 19th Century Fiction Section -->
        <section class="literature-19th-section">
            <div class="literature-19th-content">
                <div class="literature-19th-header">
                    <h2 class="literature-19th-title">19th Century Fiction</h2>
                </div>
                <div class="literature-19th-grid">
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('111.f9dd73353feb908.jpg'); ?>" alt="The Yellow Wallpaper"
                            class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">The Yellow Wallpaper</div>
                            <div class="literature-book-author">Charlotte Perkins Gilman</div>
                        </div>
                    </div>
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('CaDQQYj73AfhEpicYmiwVg_m.jpg'); ?>" alt="Frankenstein"
                            class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">Frankenstein</div>
                            <div class="literature-book-author">Mary Shelley</div>
                        </div>
                    </div>
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('OWqN-Xv7cO2ykHp1HcG-Ww_m.jpg'); ?>"
                            alt="The Fall of the House of Usher" class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">The Fall of the House of Usher</div>
                            <div class="literature-book-author">Edgar Allan Poe</div>
                        </div>
                    </div>
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('jYw9jNGtBOLpHRBHkSK-rw_m.jpg'); ?>" alt="Pride and Prejudice"
                            class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">Pride and Prejudice</div>
                            <div class="literature-book-author">Jane Austen</div>
                        </div>
                    </div>
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('ZpWfEx5LeNNTxK_U_learn-image.avif'); ?>"
                            alt="Adventures of Huckleberry Finn" class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">Adventures of Huckleberry Finn</div>
                            <div class="literature-book-author">Mark Twain</div>
                        </div>
                    </div>
                    <div class="literature-book-card">
                        <img src="<?php echo image_url('ZpWfEh5LeNNTxK_T_study-guides-image.avif'); ?>"
                            alt="Wuthering Heights" class="literature-book-image">
                        <div class="literature-book-overlay">
                            <div class="literature-book-title">Wuthering Heights</div>
                            <div class="literature-book-author">Emily Brontë</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

<?php include "../layouts/script.php";?>