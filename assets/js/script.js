document.addEventListener('DOMContentLoaded', () => {
    // Study Cards Slider
    const s = document.getElementById('cardsSlider'), p = document.getElementById('prevBtn'), n = document.getElementById('nextBtn'), c = document.querySelectorAll('.study-card-link');
    if (s && p && n && c.length) {
        let i = 0;
        const v = () => window.innerWidth < 768 ? 2 : 4;
        const w = () => c[0].offsetWidth + 24, u = () => {
            const m = Math.max(0, c.length - v());
            i = Math.min(i, m);
            s.style.transform = `translateX(${-i * w()}px)`;
            p.classList.toggle('disabled', !i);
            n.classList.toggle('disabled', i >= m);
        };
        p.onclick = () => i > 0 && u(--i);
        n.onclick = () => i < Math.max(0, c.length - v()) && u(++i);
        window.onresize = () => setTimeout(u, 250);
        setTimeout(u, 100);
    }

    // Flashcard Sets Pagination
    const fp = document.getElementById('flashcardPrevBtn'), fn = document.getElementById('flashcardNextBtn'), ft = document.getElementById('flashcardPageText'), fc = document.querySelectorAll('.flashcard-sets-row > div');
    if (fp && fn && ft && fc.length) {
        let cp = 0, pp = 6, tp = Math.ceil(fc.length / pp);
        const showPage = (p) => {
            fc.forEach((el, idx) => {
                const card = el.querySelector('.flashcard-card');
                if (idx >= p * pp && idx < (p + 1) * pp) {
                    el.style.display = 'block';
                    if (card) {
                        card.classList.remove('fade-out');
                        card.style.animationDelay = `${(idx % pp) * 0.1}s`;
                    }
                } else {
                    if (card) card.classList.add('fade-out');
                    setTimeout(() => el.style.display = 'none', 300);
                }
            });
            ft.textContent = `${p + 1}/${tp}`;
            fp.classList.toggle('disabled', !p);
            fn.classList.toggle('disabled', p >= tp - 1);
        };
        fp.onclick = () => cp > 0 && showPage(--cp);
        fn.onclick = () => cp < tp - 1 && showPage(++cp);
        showPage(0);
    }

    // Subjects dropdown hover functionality for book-flashcards page
    const categoryItems = document.querySelectorAll('.subject-category-item');
    const itemLists = document.querySelectorAll('.subject-items-list');
    const dropdownToggle = document.querySelector('#subjectsDropdown');
    const subjectsWrapper = document.querySelector('.subjects-dropdown-wrapper');

    // Make dropdown show on hover
    if (dropdownToggle && subjectsWrapper) {
        let dropdownInstance = null;
        let hoverTimeout = null;

        // Show dropdown on hover
        subjectsWrapper.addEventListener('mouseenter', function () {
            clearTimeout(hoverTimeout);
            if (!dropdownInstance) {
                dropdownInstance = new bootstrap.Dropdown(dropdownToggle, {
                    trigger: 'manual'
                });
            }
            dropdownInstance.show();
        });

        // Hide dropdown when mouse leaves
        subjectsWrapper.addEventListener('mouseleave', function () {
            hoverTimeout = setTimeout(function () {
                if (dropdownInstance) {
                    dropdownInstance.hide();
                }
            }, 200);
        });
    }

    // Handle category item hover
    if (categoryItems.length > 0) {
        categoryItems.forEach(item => {
            item.addEventListener('mouseenter', function () {
                const category = this.getAttribute('data-category');

                // Remove active class from all items
                categoryItems.forEach(cat => cat.classList.remove('active'));

                // Add active class to hovered item
                this.classList.add('active');

                // Hide all item lists
                itemLists.forEach(list => {
                    list.style.display = 'none';
                });

                // Show the corresponding item list
                const targetList = document.getElementById(category + 'Items');
                if (targetList) {
                    targetList.style.display = 'flex';
                }
            });
        });

        // Initialize with exams selected
        const examsCategory = document.querySelector('[data-category="exams"]');
        if (examsCategory) {
            examsCategory.classList.add('active');
        }

        // Update exam-prep page content based on exam type from URL parameter
        const examTitle = document.getElementById('examTitle');
        const examDescription = document.getElementById('examDescription');
        const examPrepSetList = document.getElementById('examPrepSetList');
        if (examTitle && examDescription) {
            const urlParams = new URLSearchParams(window.location.search);
            const exam = urlParams.get('exam');

            const examData = {
                'IELTS': {
                    title: 'Exam Prep for IELTS®',
                    description: 'Thousands of expert-verified IELTS® practice questions and digital flashcards - all designed to help you feel ready for test day.',
                    sets: [
                        { title: 'IELTS: Beginner Activities and Hobbies Vocabulary Set 1', cards: 51 },
                        { title: 'IELTS: Beginner Anatomy, Health, and Beauty Vocabulary Set 1', cards: 58 },
                        { title: 'IELTS: Beginner Business Vocabulary Set 1', cards: 47 },
                        { title: 'IELTS: Beginner Cause and Effect Vocabulary Set 1', cards: 66 },
                        { title: 'IELTS: Beginner Communication Vocabulary Set 1', cards: 62 }
                    ]
                },
                'TOEFL': {
                    title: 'Exam Prep for TOEFL iBT®',
                    description: 'Thousands of expert-verified TOEFL iBT® practice questions and digital flashcards - all designed to help you feel ready for test day.',
                    sets: [
                        { title: 'TOEFL: Beginner Activities and Hobbies Vocabulary Set 1', cards: 47 },
                        { title: 'TOEFL: Beginner Activities and Hobbies Vocabulary Set 2', cards: 44 },
                        { title: 'TOEFL: Beginner Anatomy, Health, and Beauty Vocabulary Set 1', cards: 55 }
                    ]
                },
                'TOEIC': {
                    title: 'Exam Prep for TOEIC®',
                    description: 'Thousands of expert-verified TOEIC® practice questions and digital flashcards - all designed to help you feel ready for test day.',
                    sets: [
                        { title: 'TOEIC: Business Vocabulary Set 1', cards: 52 },
                        { title: 'TOEIC: Workplace Communication Set 1', cards: 48 },
                        { title: 'TOEIC: Travel and Transportation Set 1', cards: 45 }
                    ]
                }
            };

            if (exam && examData[exam]) {
                examTitle.textContent = examData[exam].title;
                examDescription.textContent = examData[exam].description;

                // Update the content list
                if (examPrepSetList && examData[exam].sets) {
                    examPrepSetList.innerHTML = examData[exam].sets.map(set => `
                        <li class="exam-prep-set-item">
                            <div class="exam-prep-set-icon">
                                <i class="bi bi-card-text"></i>
                            </div>
                            <div class="exam-prep-set-content">
                                <div class="exam-prep-set-title">${set.title}</div>
                                <div class="exam-prep-set-meta">${set.cards} cards • by Quizyall</div>
                            </div>
                        </li>
                    `).join('');
                }
            }
        }

        // Update literature page content based on type from URL parameter
        const literatureBreadcrumb = document.getElementById('literatureBreadcrumb');
        const literatureTitle = document.getElementById('literatureTitle');
        const literatureDescription = document.getElementById('literatureDescription');
        if (literatureBreadcrumb && literatureTitle && literatureDescription) {
            const urlParams = new URLSearchParams(window.location.search);
            const type = urlParams.get('type');

            const literatureData = {
                'novels': {
                    breadcrumb: 'Literature / Novels and Short Stories',
                    title: 'Novels and Short Stories',
                    description: 'Explore your favorite novels and short stories on Quizyall! Access comprehensive summaries and analyses, curated flashcards, discussion questions, and AI quizzes for enhanced understanding and exam prep.'
                },
                'poems': {
                    breadcrumb: 'Literature / Poems',
                    title: 'Poems',
                    description: 'Explore your favorite poems on Quizyall! Access comprehensive summaries and analyses, curated flashcards, discussion questions, and AI quizzes for enhanced understanding and exam prep.'
                },
                'plays': {
                    breadcrumb: 'Literature / Plays',
                    title: 'Plays',
                    description: 'Explore your favorite plays on Quizyall! Access comprehensive summaries and analyses, curated flashcards, discussion questions, and AI quizzes for enhanced understanding and exam prep.'
                }
            };

            if (type && literatureData[type]) {
                literatureBreadcrumb.textContent = literatureData[type].breadcrumb;
                literatureTitle.textContent = literatureData[type].title;
                literatureDescription.textContent = literatureData[type].description;
            }
        }

        // Login/Signup page functionality - Close button
        const closeBtn = document.getElementById('closeBtn');
        if (closeBtn) {
            closeBtn.onclick = function (e) {
                e.preventDefault();
                e.stopPropagation();
                window.location.href = '/quizyall/index.php';
                return false;
            };
        }

        // Password toggle functionality (login page)
        const togglePassword = document.getElementById('togglePassword');
        if (togglePassword) {
            togglePassword.addEventListener('click', function () {
                const passwordInput = document.getElementById('password');
                const icon = this.querySelector('i');
                if (passwordInput && icon) {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                }
            });
        }

        // Password toggle functionality (signup page)
        const toggleSignupPassword = document.getElementById('toggleSignupPassword');
        if (toggleSignupPassword) {
            toggleSignupPassword.addEventListener('click', function () {
                const passwordInput = document.getElementById('signup-password');
                const icon = this.querySelector('i');
                if (passwordInput && icon) {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                }
            });
        }
    }
});
