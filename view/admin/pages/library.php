<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>


<?php include "../layouts/navbar.php"; ?>


<?php include "../layouts/sidebar.php"; ?>
        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="library-main">
                <!-- Library Header -->
                <div class="library-header">
                    <h1 class="library-title">Your library</h1>
                    
                    <!-- Navigation Tabs -->
                    <div class="library-tabs">
                        <button class="library-tab active">Flashcards</button>
                        <button class="library-tab">Classes</button>
                        <button class="library-tab">Folders</button>
                        <button class="library-tab">Practice Tests</button>
                        <button class="library-tab">Expert solutions</button>
                    </div>

                    <!-- Controls -->
                    <div class="library-controls">
                        <div class="recent-dropdown">
                            <button class="recent-btn" id="recentBtn">
                                <span id="recentBtnText">Recent</span>
                                <i class="bi bi-chevron-down"></i>
                            </button>
                            <div class="recent-dropdown-menu" id="recentDropdownMenu">
                                <button class="recent-dropdown-item" data-sort="created">Created</button>
                                <button class="recent-dropdown-item active" data-sort="recent">Recent</button>
                                <button class="recent-dropdown-item" data-sort="studied">Studied</button>
                            </div>
                        </div>
                        <div class="library-search">
                            <i class="bi bi-search library-search-icon"></i>
                            <input type="text" class="library-search-input" placeholder="Search flashcards" id="librarySearchInput">
                        </div>
                    </div>
                </div>

                <!-- Tab Contents -->
                <!-- Flashcards Tab -->
                <div class="library-tab-content active" id="flashcardsTab">
                    <div class="library-content">
                        <div class="library-section-title" id="sectionTitle">TODAY</div>
                        <div class="library-sets-grid" id="librarySetsGrid">
                            <!-- Flashcard sets will be loaded here -->
                        </div>
                    </div>
                </div>

                <!-- Classes Tab -->
                <div class="library-tab-content" id="classesTab">
                    <div class="classes-empty-state" id="classesEmptyState">
                        <div class="classes-illustration">
                            <div class="classes-card-stack">
                                <div class="classes-card">
                                    <div class="classes-card-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div class="classes-card-line"></div>
                                    <div class="classes-card-checkmarks">
                                        <div class="classes-checkmark"></div>
                                        <div class="classes-checkmark checked"></div>
                                        <div class="classes-checkmark"></div>
                                    </div>
                                </div>
                                <div class="classes-card">
                                    <div class="classes-card-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div class="classes-card-line"></div>
                                    <div class="classes-card-checkmarks">
                                        <div class="classes-checkmark checked"></div>
                                        <div class="classes-checkmark"></div>
                                        <div class="classes-checkmark"></div>
                                    </div>
                                </div>
                                <div class="classes-card">
                                    <div class="classes-card-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div class="classes-card-line"></div>
                                    <div class="classes-card-checkmarks">
                                        <div class="classes-checkmark"></div>
                                        <div class="classes-checkmark"></div>
                                        <div class="classes-checkmark checked"></div>
                                    </div>
                                </div>
                                <div class="classes-card">
                                    <div class="classes-card-icon">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div class="classes-card-line"></div>
                                    <div class="classes-card-checkmarks">
                                        <div class="classes-checkmark checked"></div>
                                        <div class="classes-checkmark"></div>
                                        <div class="classes-checkmark"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="classes-empty-title">You haven't created or joined</div>
                        <div class="classes-empty-subtitle">any classes</div>
                        <div class="classes-empty-description">
                            Create a class to help organise your sets and share them with your classmates
                        </div>
                        <button class="classes-create-btn" onclick="showCreateClassModal()">Join or create a class</button>
                    </div>
                    <div class="library-sets-grid" id="libraryClassesGrid" style="display: none;">
                        <!-- Classes will be loaded here -->
                    </div>
                </div>

                <!-- Folders Tab -->
                <div class="library-tab-content" id="foldersTab">
                    <div class="folders-empty-state" id="foldersEmptyState">
                        <div class="folders-illustration">
                            <div class="folders-icon-stack">
                                <i class="bi bi-folder folders-icon"></i>
                                <i class="bi bi-folder folders-icon"></i>
                                <i class="bi bi-folder folders-icon"></i>
                                <i class="bi bi-folder folders-icon"></i>
                            </div>
                        </div>
                        <div class="folders-empty-title">You haven't created</div>
                        <div class="folders-empty-subtitle">any folders</div>
                        <div class="folders-empty-description">
                            Create a folder to help organise your sets and keep them together
                        </div>
                        <button class="folders-create-btn" onclick="showNewFolderModal(event)">Create a folder</button>
                    </div>
                    <div class="library-folders-grid" id="libraryFoldersGrid" style="display: none;">
                        <!-- Folders will be loaded here -->
                    </div>
                </div>

                <!-- Practice Tests Tab -->
                <div class="library-tab-content" id="practiceTestsTab">
                    <div class="practice-tests-empty-state">
                        <div class="practice-tests-illustration">
                            <div class="practice-tests-icon-stack">
                                <i class="bi bi-file-earmark-text practice-tests-icon"></i>
                                <i class="bi bi-file-earmark-text practice-tests-icon"></i>
                                <i class="bi bi-file-earmark-text practice-tests-icon"></i>
                                <i class="bi bi-file-earmark-text practice-tests-icon"></i>
                            </div>
                        </div>
                        <div class="practice-tests-empty-title">You haven't created</div>
                        <div class="practice-tests-empty-subtitle">any practice tests</div>
                        <div class="practice-tests-empty-description">
                            Create a practice test to help you prepare and assess your knowledge
                        </div>
                        <button class="practice-tests-create-btn" onclick="window.location.href='search.php'">Create a practice test</button>
                    </div>
                </div>

                <!-- Expert Solutions Tab -->
                <div class="library-tab-content" id="expertSolutionsTab">
                    <div class="expert-solutions-empty-state">
                        <div class="expert-solutions-illustration">
                            <div class="expert-solutions-card-stack">
                                <i class="bi bi-arrow-right expert-solutions-arrow"></i>
                                <div class="expert-solution-card">
                                    <span class="expert-solution-number">1</span>
                                    <div class="expert-solution-line"></div>
                                </div>
                                <div class="expert-solution-card">
                                    <span class="expert-solution-number">2</span>
                                    <div class="expert-solution-line"></div>
                                </div>
                                <div class="expert-solution-card">
                                    <span class="expert-solution-number">3</span>
                                    <div class="expert-solution-line"></div>
                                </div>
                            </div>
                        </div>
                        <div class="expert-solutions-empty-title">Find step-by-step expert solutions</div>
                        <button class="expert-solutions-create-btn" onclick="window.location.href='expert-solutions.php'">Learn more</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="dashboard-footer">
        <div class="footer-links">
            <a href="#" class="footer-link">Privacy</a>
            <a href="#" class="footer-link">Terms</a>
        </div>
        <div class="footer-language">
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle language-btn" type="button"
                    id="footerLanguageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    English (USA)
                </button>
                <ul class="dropdown-menu" aria-labelledby="footerLanguageDropdown">
                    <li><a class="dropdown-item" href="#">English (UK)</a></li>
                    <li><a class="dropdown-item" href="#">Español</a></li>
                    <li><a class="dropdown-item" href="#">Français</a></li>
                </ul>
            </div>
        </div>
    </footer>

    <!-- New Folder Modal -->
    <div class="new-folder-modal" id="newFolderModal" style="display: none;">
        <div class="new-folder-modal-overlay" onclick="hideNewFolderModal()"></div>
    <div class="new-folder-modal-content" onclick="event.stopPropagation();">
        <div class="new-folder-icon">
            <i class="bi bi-folder"></i>
        </div>
        <input type="text" class="new-folder-input" id="newFolderInput" placeholder="Name your folder" autocomplete="off">
            <div class="new-folder-buttons">
                <button class="new-folder-btn new-folder-btn-cancel" onclick="hideNewFolderModal()">Cancel</button>
                <button class="new-folder-btn new-folder-btn-create" id="newFolderCreateBtn" onclick="createNewFolder()" disabled>Create</button>
            </div>
        </div>
    </div>

    <!-- Create Class Modal -->
    <div class="create-class-modal" id="createClassModal" style="display: none;">
        <div class="create-class-modal-overlay" onclick="hideCreateClassModal()"></div>
        <div class="create-class-modal-content">
            <button class="create-class-close-btn" onclick="hideCreateClassModal()">
                <i class="bi bi-x"></i>
            </button>
            <div class="create-class-header">
                <div class="create-class-icon">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="24" cy="24" r="24" fill="#60A5FA" fill-opacity="0.2"/>
                        <path d="M24 16C26.2091 16 28 17.7909 28 20C28 22.2091 26.2091 24 24 24C21.7909 24 20 22.2091 20 20C20 17.7909 21.7909 16 24 16Z" fill="#60A5FA"/>
                        <path d="M18 28C18 25.7909 19.7909 24 22 24H26C28.2091 24 30 25.7909 30 28V32H18V28Z" fill="#60A5FA"/>
                        <circle cx="32" cy="20" r="6" fill="#60A5FA"/>
                        <path d="M32 14C33.6569 14 35 15.3431 35 17C35 18.6569 33.6569 20 32 20C30.3431 20 29 18.6569 29 17C29 15.3431 30.3431 14 32 14Z" fill="white"/>
                        <path d="M28 24C28 22.3431 29.3431 21 31 21H33C34.6569 21 36 22.3431 36 24V28H28V24Z" fill="white"/>
                    </svg>
                </div>
                <h2 class="create-class-title">Create your free class</h2>
            </div>
            <div class="create-class-body">
                <p class="create-class-description">Organise your study materials and share them with your classmates.</p>
                <div class="create-class-form">
                    <input type="text" class="create-class-input" id="classNameInput" placeholder="Your new class" autocomplete="off">
                    <div class="create-class-school-group">
                        <label class="create-class-school-label">School</label>
                        <div class="create-class-school-input-wrapper">
                            <input type="text" class="create-class-school-input" id="schoolInput" placeholder="Enter school name" autocomplete="off">
                            <button class="create-class-school-clear" onclick="clearSchoolInput()" style="display: none;" id="schoolClearBtn">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="create-class-footer">
                <button class="create-class-btn" id="createClassBtn" onclick="createClass()" disabled>Create class</button>
            </div>
        </div>
    </div>

<?php include "../layouts/script.php"; ?>


