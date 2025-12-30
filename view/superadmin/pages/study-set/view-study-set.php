<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
require_once '../../../../backend/database/conn.php';

// Get set_id from URL
$set_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Initialize variables
$set = null;
$flashcards = [];
$creator_username = 'Unknown';
$card_count = 0;
$status = 'pending';

// Fetch flashcard set data
if ($set_id > 0) {
    // Get flashcard set with creator info
    $sql = "SELECT fs.*, 
            u.username as creator_username,
            (SELECT COUNT(*) FROM flashcards WHERE set_id = fs.id) as card_count
            FROM flashcard_sets fs
            LEFT JOIN users u ON fs.user_id = u.id
            WHERE fs.id = '$set_id'";
    
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $set = mysqli_fetch_assoc($result);
        $creator_username = $set['creator_username'] ?? 'Unknown';
        $card_count = intval($set['card_count'] ?? 0);
        $status = $set['status'] ?? 'pending';
        
        // Get flashcards for this set
        // Check which columns exist
        $check_columns = mysqli_query($conn, "SHOW COLUMNS FROM flashcards");
        $existing_columns = [];
        while ($col = mysqli_fetch_assoc($check_columns)) {
            $existing_columns[] = $col['Field'];
        }
        
        $has_image = in_array('image', $existing_columns);
        $has_image_path = in_array('image_path', $existing_columns);
        $has_card_order = in_array('card_order', $existing_columns);
        $has_order_index = in_array('order_index', $existing_columns);
        
        // Build SELECT query with image column
        $image_column = $has_image ? 'image' : ($has_image_path ? 'image_path' : null);
        $select_fields = 'id, term, definition';
        if ($image_column) {
            $select_fields .= ', ' . $image_column;
        }
        
        // Determine order column
        if ($has_card_order) {
            $sql_cards = "SELECT $select_fields FROM flashcards WHERE set_id = '$set_id' ORDER BY card_order ASC, id ASC";
        } elseif ($has_order_index) {
            $sql_cards = "SELECT $select_fields FROM flashcards WHERE set_id = '$set_id' ORDER BY order_index ASC, id ASC";
        } else {
            $sql_cards = "SELECT $select_fields FROM flashcards WHERE set_id = '$set_id' ORDER BY id ASC";
        }
        
        $result_cards = mysqli_query($conn, $sql_cards);
        
        if ($result_cards) {
            while ($card = mysqli_fetch_assoc($result_cards)) {
                // Get image path from either column
                $image_path = null;
                if ($has_image && isset($card['image'])) {
                    $image_path = $card['image'];
                } elseif ($has_image_path && isset($card['image_path'])) {
                    $image_path = $card['image_path'];
                }
                
                $flashcards[] = [
                    'id' => $card['id'],
                    'term' => htmlspecialchars($card['term'] ?? '', ENT_QUOTES, 'UTF-8'),
                    'definition' => htmlspecialchars($card['definition'] ?? '', ENT_QUOTES, 'UTF-8'),
                    'image' => $image_path
                ];
            }
        }
    } else {
        // Set not found
        header('Location: /quizyall/study-set-management');
        exit();
    }
} else {
    // Invalid set_id
    header('Location: study-set-management.php');
    exit();
}

include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <div>
                        <a href="/quizyall/study-set-management" class="back-link" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                            <i class="bi bi-arrow-left"></i>
                            Back to Study Set Management
                        </a>
                        <h1 class="admin-page-title">View: <?php echo htmlspecialchars($set['title'] ?? 'Untitled', ENT_QUOTES, 'UTF-8'); ?></h1>
                    </div>
                </div>

                <!-- Study Set Details -->
                <div class="admin-form-container">
                    <div class="admin-section" style="margin-bottom: 2rem;">
                        <div class="admin-form-group">
                            <label class="admin-form-label">Study Set Title</label>
                            <div id="studySetTitle" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 1rem; font-weight: 600;">
                                <?php echo htmlspecialchars($set['title'] ?? 'Untitled', ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Creator</label>
                            <div id="studySetCreator" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                <?php echo htmlspecialchars($creator_username, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>

                        <?php if (isset($set['description']) && !empty($set['description'])): ?>
                        <div class="admin-form-group">
                            <label class="admin-form-label">Description</label>
                            <div style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                <?php echo htmlspecialchars($set['description'], ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Status</label>
                            <div id="studySetStatus">
                                <?php 
                                $status_class = 'badge-warning';
                                if ($status === 'approved') {
                                    $status_class = 'badge-success';
                                } elseif ($status === 'rejected') {
                                    $status_class = 'badge-danger';
                                }
                                ?>
                                <span class="table-badge <?php echo $status_class; ?>">
                                    <?php echo ucfirst($status); ?>
                                </span>
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Number of Cards</label>
                            <div id="studySetCards" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                <?php echo $card_count; ?> card<?php echo $card_count != 1 ? 's' : ''; ?>
                            </div>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Created Date</label>
                            <div id="studySetCreated" style="padding: 0.75rem 1rem; background: #0A092D; border: 1px solid #586380; border-radius: 8px; color: #ffffff; font-size: 0.875rem;">
                                <?php echo isset($set['created_at']) ? date('Y-m-d', strtotime($set['created_at'])) : 'N/A'; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Flashcards List -->
                    <div class="admin-section">
                        <h2 class="admin-section-title">Flashcards (<?php echo count($flashcards); ?>)</h2>
                        <div class="flashcards-list">
                            <?php if (count($flashcards) > 0): ?>
                                <?php foreach ($flashcards as $index => $card): ?>
                            <div class="flashcard-item" style="background: #0A092D; border: 1px solid #586380; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
                                <div style="display: flex; gap: 1rem; align-items: flex-start;">
                                    <div style="flex: 1;">
                                        <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">Term <?php echo $index + 1; ?></div>
                                        <div style="color: #ffffff; font-weight: 600; margin-bottom: 0.75rem;"><?php echo $card['term']; ?></div>
                                        <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">Definition</div>
                                        <div style="color: #ffffff; margin-bottom: 0.75rem;"><?php echo $card['definition']; ?></div>
                                        
                                        <?php if (!empty($card['image'])): ?>
                                            <div style="margin-top: 1rem;">
                                                <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.5rem;">Image</div>
                                                <?php 
                                                $image_url = $card['image'];
                                                // If path doesn't start with http or /, prepend the project path
                                                if (!preg_match('/^(https?:\/\/|\/)/', $image_url)) {
                                                    $image_url = '/quizyall/' . ltrim($image_url, '/');
                                                }
                                                ?>
                                                <div style="max-width: 400px; border-radius: 8px; overflow: hidden;">
                                                    <img src="<?php echo htmlspecialchars($image_url, ENT_QUOTES, 'UTF-8'); ?>" 
                                                         alt="Flashcard image" 
                                                         style="width: 100%; height: auto; display: block; border-radius: 8px;"
                                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                                    <div style="display: none; padding: 1rem; background: #1a1a2e; border: 1px solid #586380; border-radius: 8px; color: #9ca3af; text-align: center; font-size: 0.875rem;">
                                                        <i class="bi bi-image"></i> Image not found
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div style="padding: 2rem; text-align: center; color: #9ca3af;">
                                    <p>No flashcards found in this set.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="admin-form-actions">
                        <a href="/quizyall/study-set-management" class="admin-btn-cancel">Back</a>
                        
                        <?php if ($status === 'pending' || $status === 'rejected'): ?>
                            <a href="/quizyall/approve-set?id=<?php echo $set_id; ?>" 
                               class="admin-btn-primary" 
                               style="background: #10b981; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; color: white;"
                               onclick="return confirm('Are you sure you want to approve this study set?')">
                            <i class="bi bi-check-circle"></i>
                            Approve
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($status === 'pending' || $status === 'approved'): ?>
                            <a href="/quizyall/reject-set?id=<?php echo $set_id; ?>" 
                               class="admin-btn-primary" 
                               style="background: #ef4444; border: none; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; color: white;"
                               onclick="return confirm('Are you sure you want to reject this study set?')">
                            <i class="bi bi-x-circle"></i>
                            Reject
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

<?php include "../../layouts/script.php"; ?>

