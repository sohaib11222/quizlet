<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
// Redirect .html requests to .php
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
if (strpos($requestUri, 'class-view.html') !== false) {
    $queryString = $_SERVER['QUERY_STRING'] ?? '';
    $redirectUrl = str_replace('class-view.html', 'class-view.php', $requestUri);
    if ($queryString && strpos($redirectUrl, '?') === false) {
        $redirectUrl .= '?' . $queryString;
    }
    header('Location: ' . $redirectUrl, true, 301);
    exit;
}
?>
<?php include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="class-main">
                <!-- Banner -->
                <div class="class-banner" id="classBanner">
                    <div class="class-banner-text">
                        <strong>Invite students to join this class</strong> Students get free access to activities and materials you add to your class.
                    </div>
                    <button class="class-banner-close" onclick="hideBanner()">
                        <i class="bi bi-x"></i>
                    </button>
                </div>

                <!-- Class Header -->
                <div class="class-header">
                    <h1 class="class-name" id="className">helo</h1>
                    <div class="class-school">
                        <i class="bi bi-building"></i>
                        <span id="classSchool">Cathedral High Scool • Lahore</span>
                    </div>
                </div>

                <!-- Class Actions -->
                <div class="class-actions">
                    <button class="class-action-btn">
                        <i class="bi bi-plus-lg"></i>
                    </button>
                    <div style="position: relative;">
                        <button class="class-action-btn" onclick="toggleContextMenu()">
                            <i class="bi bi-three-dots"></i>
                        </button>
                        <div class="class-context-menu" id="contextMenu">
                            <button class="class-context-item">
                                <i class="bi bi-pencil"></i>
                                <span>Edit</span>
                            </button>
                            <button class="class-context-item">
                                <i class="bi bi-person-plus"></i>
                                <span>Invite</span>
                            </button>
                            <button class="class-context-item">
                                <i class="bi bi-bell"></i>
                                <span>Notifications</span>
                            </button>
                            <button class="class-context-item">
                                <i class="bi bi-pin-angle"></i>
                                <span>Unpin from sidebar</span>
                            </button>
                            <button class="class-context-item">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span>Report</span>
                            </button>
                            <button class="class-context-item danger">
                                <i class="bi bi-trash"></i>
                                <span>Delete</span>
                            </button>
                            <button class="class-context-item danger">
                                <i class="bi bi-x-circle"></i>
                                <span>Remove all members</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <div class="class-tabs">
                    <button class="class-tab">Material</button>
                    <button class="class-tab active">Members</button>
                </div>

                <!-- Invite Section -->
                <div class="invite-section">
                    <div class="invite-methods">
                        <div class="invite-method">
                            <div class="invite-method-title">Invite using your LMS</div>
                            <button class="invite-google-btn">
                                <div class="google-icon">G</div>
                                <span>Invite using Google</span>
                            </button>
                        </div>
                        <div class="invite-method">
                            <div class="invite-method-title">Invite using a link</div>
                            <button class="copy-link-btn" onclick="copyLink()">
                                <i class="bi bi-link-45deg"></i>
                                <span>Copy link</span>
                            </button>
                        </div>
                    </div>
                    <div class="invite-method">
                        <div class="invite-method-title">Invite using email</div>
                        <div class="invite-email-group">
                            <textarea class="invite-email-input" id="emailInput" placeholder="Enter usernames or email addresses, separated by commas or line breaks."></textarea>
                            <div class="invite-email-limit">200 email limit</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Send Invitations Button -->
    <button class="send-invitations-btn" id="sendInvitationsBtn" onclick="sendInvitations()">
        <i class="bi bi-send"></i>
        <span>Send Invitations</span>
    </button>

<?php include "../layouts/script.php"; ?>

