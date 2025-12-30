<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();

require_once '../../../../backend/database/conn.php';

include "../../layouts/head.php";
include "../../layouts/navbar.php";
include "../../layouts/sidebar.php";

// Get status filter from URL
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Build WHERE clause based on status filter
$where_clause = "";
if ($status_filter !== 'all') {
    $status_filter = mysqli_real_escape_string($conn, $status_filter);
    $where_clause = "WHERE fs.status = '$status_filter'";
}

// Fetch study sets with creator username & card count
$sql = "
    SELECT 
        fs.id,
        fs.title,
        fs.status,
        fs.created_at,
        u.username AS creator_name,
        COUNT(fc.id) AS card_count
    FROM flashcard_sets fs
    INNER JOIN users u ON u.id = fs.user_id
    LEFT JOIN flashcards fc ON fc.set_id = fs.id
    $where_clause
    GROUP BY fs.id
    ORDER BY fs.created_at DESC
";

$result = mysqli_query($conn, $sql);

// Show success/error messages
$success_message = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : '';
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
?>


<main class="dashboard-main">
    <div class="admin-content">

        <div class="admin-page-header">
            <h1 class="admin-page-title">Study Set Management</h1>
            <div class="admin-page-actions">
                <input type="text" class="admin-search-input" placeholder="Search study sets...">
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if ($success_message): ?>
            <div class="alert alert-success" style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="alert alert-danger" style="background: #ef4444; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="admin-filters">
            <a href="?status=all" class="admin-filter-btn <?php echo $status_filter === 'all' ? 'active' : ''; ?>">All Sets</a>
            <a href="?status=pending" class="admin-filter-btn <?php echo $status_filter === 'pending' ? 'active' : ''; ?>">Pending Approval</a>
            <a href="?status=approved" class="admin-filter-btn <?php echo $status_filter === 'approved' ? 'active' : ''; ?>">Approved</a>
            <a href="?status=rejected" class="admin-filter-btn <?php echo $status_filter === 'rejected' ? 'active' : ''; ?>">Rejected</a>
        </div>

        <!-- Study Sets Table -->
        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Study Set</th>
                        <th>Creator</th>
                        <th>Cards</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>

                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($row['title']) ?></strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['creator_name']) ?>
                            </td>

                            <td>
                                <?= (int)$row['card_count'] ?>
                            </td>

                            <td>
                                <?php if ($row['status'] === 'approved'): ?>
                                    <span class="table-badge badge-active">Approved</span>
                                <?php elseif ($row['status'] === 'rejected'): ?>
                                    <span class="table-badge badge-suspended">Rejected</span>
                                <?php else: ?>
                                    <span class="table-badge badge-warning">Pending</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= date('Y-m-d', strtotime($row['created_at'])) ?>
                            </td>

                            <td>
                                <div class="table-actions">

                                    <?php if ($row['status'] === 'pending'): ?>
                                        <a href="/quizyall/approve-set?id=<?= $row['id'] ?>" 
                                           class="table-action-btn text-success" 
                                           title="Approve"
                                           onclick="return confirm('Are you sure you want to approve this study set?')">
                                            <i class="bi bi-check-circle"></i>
                                        </a>

                                        <a href="/quizyall/reject-set?id=<?= $row['id'] ?>" 
                                           class="table-action-btn text-danger" 
                                           title="Reject"
                                           onclick="return confirm('Are you sure you want to reject this study set?')">
                                            <i class="bi bi-x-circle"></i>
                                        </a>
                                    <?php elseif ($row['status'] === 'rejected'): ?>
                                        <a href="/quizyall/approve-set?id=<?= $row['id'] ?>" 
                                           class="table-action-btn text-success" 
                                           title="Approve"
                                           onclick="return confirm('Are you sure you want to approve this study set?')">
                                            <i class="bi bi-check-circle"></i>
                                        </a>
                                    <?php elseif ($row['status'] === 'approved'): ?>
                                        <a href="/quizyall/reject-set?id=<?= $row['id'] ?>" 
                                           class="table-action-btn text-danger" 
                                           title="Reject"
                                           onclick="return confirm('Are you sure you want to reject this study set?')">
                                            <i class="bi bi-x-circle"></i>
                                        </a>
                                    <?php endif; ?>

                                    <a href="/quizyall/edit-flashcard?id=<?= $row['id'] ?>" 
                                       class="table-action-btn" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="/quizyall/view-study-set?id=<?= $row['id'] ?>" 
                                       class="table-action-btn" 
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="/quizyall/delete-set?id=<?= $row['id'] ?>" 
                                       class="table-action-btn text-danger"
                                       onclick="return confirm('Are you sure you want to delete this study set?')"
                                       title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            No study sets found
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>

    </div>
</main>

<?php include "../../layouts/script.php"; ?>
