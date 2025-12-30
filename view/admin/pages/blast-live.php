<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>

<body class="dashboard-body">
    <!-- Top Header Bar -->
    <header class="blast-live-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="blast-live-logo">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M12 3L9 9L12 12L15 9L12 3Z" fill="#ffffff" />
                                <path d="M9 9L9 15L12 18L15 15L15 9L12 12L9 9Z" fill="#ffffff" />
                                <path d="M12 18L12 21L15 19.5L15 18L12 18Z" fill="#ffffff" />
                                <circle cx="12" cy="12" r="1.5" fill="#3b82f6" />
                            </svg>
                        </div>
                        <span class="blast-live-logo-text">Blast</span>
                    </div>
                </div>
                <div class="col-4 text-center">
                    <p class="blast-live-set-name mb-0" id="blastLiveSetName">AECL 366 Exam 3</p>
                </div>
                <div class="col-4">
                    <div class="d-flex justify-content-end align-items-center gap-3">
                        <button class="blast-live-icon-btn" id="blastLiveMuteBtn">
                            <i class="bi bi-volume-up"></i>
                        </button>
                        <button class="blast-live-icon-btn" id="blastLiveGearBtn">
                            <i class="bi bi-gear"></i>
                        </button>
                        <button class="blast-live-icon-btn" onclick="window.location.href='dashboard.php'">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="blast-live-main">
        <div class="container-fluid h-100">
            <div class="row h-100">
                <!-- Left Sidebar -->
                <div class="col-md-4 blast-live-sidebar">
                    <div class="blast-live-join-section">
                        <div class="blast-live-join-item mb-4">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="blast-live-join-title">On a computer?</span>
                                <i class="bi bi-eye"></i>
                            </div>
                            <div class="blast-live-website">www.quizlet.live</div>
                            <div class="blast-live-code-box">
                                <span class="blast-live-code" id="blastLiveCode">R81-E9X</span>
                            </div>
                        </div>

                        <div class="blast-live-join-item mb-4">
                            <div class="blast-live-join-title mb-3">On a mobile device?</div>
                            <div class="blast-live-mobile-text mb-3">Open the Quizyall app</div>
                            <div class="blast-live-qr-code">
                                <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                                    <rect width="200" height="200" fill="#ffffff" />
                                    <rect x="10" y="10" width="180" height="180" fill="#000000" />
                                    <rect x="20" y="20" width="40" height="40" fill="#ffffff" />
                                    <rect x="70" y="20" width="40" height="40" fill="#ffffff" />
                                    <rect x="140" y="20" width="40" height="40" fill="#ffffff" />
                                    <rect x="20" y="70" width="40" height="40" fill="#ffffff" />
                                    <rect x="140" y="70" width="40" height="40" fill="#ffffff" />
                                    <rect x="20" y="140" width="40" height="40" fill="#ffffff" />
                                    <rect x="70" y="140" width="40" height="40" fill="#ffffff" />
                                    <rect x="140" y="140" width="40" height="40" fill="#ffffff" />
                                </svg>
                            </div>
                        </div>

                        <div class="blast-live-share-section">
                            <div class="blast-live-share-title mb-3">Share with students</div>
                            <button class="blast-live-copy-link-btn" id="blastLiveCopyLinkBtn">
                                <i class="bi bi-link-45deg"></i>
                                <span>Copy link</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Main Section -->
                <div class="col-md-8 blast-live-main-section">
                    <div class="blast-live-content">
                        <div class="blast-live-status mb-4">
                            <span class="blast-live-status-text">Waiting for students</span>
                        </div>

                        <div class="blast-live-actions">
                            <button class="blast-live-action-btn" id="blastLiveSwitchGameBtn">
                                <i class="bi bi-arrow-left-right"></i>
                                <span>Switch game</span>
                            </button>
                            <button class="blast-live-action-btn" id="blastLiveChooseSetBtn">
                                <i class="bi bi-plus-lg"></i>
                                <span>Choose a set</span>
                            </button>
                            <button class="blast-live-action-btn blast-live-action-btn-disabled" id="blastLiveCreateGameBtn" disabled>
                                <span>Create game</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

<?php include "../layouts/script.php"; ?>
</body>

</html>

