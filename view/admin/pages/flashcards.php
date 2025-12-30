<?php 
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
// Allow both students and admins to create flashcards
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}
include "../layouts/head.php"; 
?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <!-- Main Content -->
        <main class="dashboard-main p-4">
            <div class="container-fluid px-0">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start mb-4 flex-wrap">
                    <div class="flex-grow-1">
                        <h1 class="text-white fw-bold mb-3" data-i18n="createNewSet">Create a new flashcard set</h1>
                        <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2"
                            id="openAccessModal">
                            <i class="bi bi-globe"></i>
                            <span data-i18n="public">Public</span>
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm btn-create-set" data-i18n="create">Create</button>
                        <button class="btn btn-primary btn-sm btn-create-practice" id="createAndPracticeBtnHeader" data-i18n="createAndPractice">Create and practice</button>
                    </div>
                </div>

                <!-- Set Details -->
                <div class="mb-4">
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold" data-i18n="title">Title</label>
                        <input type="text" id="setTitle" class="form-control bg-dark border-secondary text-white"
                            placeholder="Enter title" data-i18n-placeholder="enterTitle">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold"
                            data-i18n="description">Description</label>
                        <textarea id="setDescription" class="form-control bg-dark border-secondary text-white" rows="3"
                            placeholder="Add a description..." data-i18n-placeholder="addDescription"></textarea>
                    </div>
                    <?php
                    // Check if user is admin/superadmin (only admin can assign categories)
                    // In this system, 'admin' role means superadmin
                    $user_role = getUserRole();
                    if ($user_role === 'admin'):
                        // Fetch categories for dropdown
                        require_once '../../../backend/database/conn.php';
                        $categories = [];
                        $check_table = "SHOW TABLES LIKE 'categories'";
                        $table_result = mysqli_query($conn, $check_table);
                        if ($table_result && mysqli_num_rows($table_result) > 0) {
                            $sql = "SELECT * FROM categories ORDER BY name ASC";
                            $result = mysqli_query($conn, $sql);
                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $categories[] = [
                                        'id' => $row['id'],
                                        'name' => htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8')
                                    ];
                                }
                            }
                        }
                    ?>
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-semibold">Category</label>
                        <select id="setCategory" class="form-control bg-dark border-secondary text-white">
                            <option value="">Select a category (optional)</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-secondary">Only superadmin can assign categories to flashcard sets</small>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Tools Section -->
                <div
                    class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-secondary flex-wrap">
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span data-i18n="import">Import</span>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                            <i class="bi bi-plus-lg"></i>
                            <span data-i18n="addDiagram">Add diagram</span>
                            <i class="bi bi-lock-fill text-warning"></i>
                        </button>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <label class="text-white small mb-0" data-i18n="suggestions">Suggestions</label>
                            <div class="toggle-switch active">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-grid-3x3"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>

                <!-- Advertisement Section -->
                <?php
                if (!function_exists('displayAdvertisement')) {
                    require_once '../includes/get_advertisement.php';
                }
                displayAdvertisement('flashcards_banner_1');
                ?>

                <!-- Flashcards List -->
                <div class="flashcards-list" id="flashcardsList">
                    <!-- Flashcard items will be added here dynamically -->
                </div>

                <!-- Add Card Button -->
                <div class="add-card-section">
                    <button class="btn-add-card" id="addCardBtn">
                        <i class="bi bi-plus-lg"></i>
                        <span data-i18n="addCard">Add a card</span>
                    </button>
                </div>

                <!-- Advertisement Section -->
                <?php
                if (!function_exists('displayAdvertisement')) {
                    require_once '../includes/get_advertisement.php';
                }
                displayAdvertisement('flashcards_banner_2');
                ?>

                <!-- Bottom Actions -->
                <div class="flashcards-bottom-actions">
                    <button class="btn-create-set" data-i18n="create">Create</button>
                    <button class="btn-create-practice" id="createAndPracticeBtn" onclick="window.location.href='learn.php'"
                        data-i18n="createAndPractice">Create and practice</button>
                </div>
            </div>
        </main>
    </div>

    <!-- Manage Access Modal -->
    <div class="modal-overlay" id="manageAccessModal">
        <div class="modal-container access-modal">
            <h2 class="modal-title" data-i18n="manageAccess">Manage access</h2>
            <div class="access-form">
                <!-- Visible to Section -->
                <div class="access-section">
                    <label class="access-label" data-i18n="visibleTo">Visible to</label>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle access-dropdown-btn" type="button"
                            id="visibleToDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span data-i18n="everyone" data-value="everyone">Everyone</span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="visibleToDropdown">
                            <li><a class="dropdown-item access-option" href="#" data-value="everyone"
                                    data-i18n="everyone">Everyone</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="classes"
                                    data-i18n="certainClasses">Certain Classes</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="password"
                                    data-i18n="usersWithPassword">Users with a password</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="justme"
                                    data-i18n="justMe">Just me</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Editable by Section -->
                <div class="access-section">
                    <label class="access-label" data-i18n="editableBy">Editable by</label>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle access-dropdown-btn" type="button"
                            id="editableByDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span data-i18n="justMe" data-value="justme">Just me</span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="editableByDropdown">
                            <li><a class="dropdown-item access-option" href="#" data-value="justme"
                                    data-i18n="justMe">Just me</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="everyone"
                                    data-i18n="everyone">Everyone</a></li>
                            <li><a class="dropdown-item access-option" href="#" data-value="classes"
                                    data-i18n="certainClasses">Certain Classes</a></li>
                        </ul>
                    </div>
                    <p class="access-help-text" data-i18n="onlyYouCanEdit">Only you can edit this set</p>
                </div>
            </div>
            <div class="modal-actions">
                <button class="btn-modal-save" id="saveAccessBtn" data-i18n="save">Save</button>
            </div>
        </div>
    </div>

    <!-- Hidden file input for image upload -->
    <input type="file" id="imageUploadInput" accept="image/*" style="display: none;">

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

<?php include "../layouts/script.php"; ?>
    <!-- Flashcards JS -->
