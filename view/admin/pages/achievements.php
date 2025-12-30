<?php
require_once '../../../backend/sessions/session.php';
requireStudent();
include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

<main class="dashboard-main">
    <div class="achievements-main">
        <div class="achievements-header">
            <h1 class="achievements-title">Achievements</h1>
            <p class="achievements-subtitle">Recent activity</p>
        </div>

        <div class="achievements-content">
            <!-- Recently Earned Section -->
            <div class="achievements-section">
                <h2 class="section-title">Recently earned</h2>
                <div class="recently-earned-item">Match maker</div>
                <div class="achievement-badge"></div>
            </div>

            <!-- Calendar Section -->
            <div class="achievements-section calendar-section">
                <div class="calendar-header">
                    <div class="calendar-month">December 2025</div>
                    <div class="calendar-nav">
                        <button class="calendar-nav-btn" type="button">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button class="calendar-nav-btn" type="button">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                </div>
                <div class="calendar-weekdays">
                    <div class="calendar-weekday">S</div>
                    <div class="calendar-weekday">M</div>
                    <div class="calendar-weekday">T</div>
                    <div class="calendar-weekday">W</div>
                    <div class="calendar-weekday">T</div>
                    <div class="calendar-weekday">F</div>
                    <div class="calendar-weekday">S</div>
                </div>
                <div class="calendar-days">
                    <!-- Previous month (November) -->
                    <div class="calendar-day other-month">30</div>
                    <!-- December days -->
                    <div class="calendar-day current-month">1</div>
                    <div class="calendar-day current-month">2</div>
                    <div class="calendar-day current-month">3</div>
                    <div class="calendar-day current-month">4</div>
                    <div class="calendar-day current-month">5</div>
                    <div class="calendar-day current-month">6</div>
                    <div class="calendar-day current-month">7</div>
                    <div class="calendar-day current-month">8</div>
                    <div class="calendar-day current-month">9</div>
                    <div class="calendar-day current-month">10</div>
                    <div class="calendar-day current-month">11</div>
                    <div class="calendar-day current-month">12</div>
                    <div class="calendar-day current-month">13</div>
                    <div class="calendar-day current-month active">14</div>
                    <div class="calendar-day current-month active">15</div>
                    <div class="calendar-day current-month active">16</div>
                    <div class="calendar-day current-month streak">17</div>
                    <div class="calendar-day current-month streak">18</div>
                    <div class="calendar-day current-month streak current-day">19</div>
                    <div class="calendar-day current-month active">20</div>
                    <div class="calendar-day current-month">21</div>
                    <div class="calendar-day current-month">22</div>
                    <div class="calendar-day current-month">23</div>
                    <div class="calendar-day current-month">24</div>
                    <div class="calendar-day current-month">25</div>
                    <div class="calendar-day current-month">26</div>
                    <div class="calendar-day current-month">27</div>
                    <div class="calendar-day current-month">28</div>
                    <div class="calendar-day current-month">29</div>
                    <div class="calendar-day current-month">30</div>
                    <div class="calendar-day current-month">31</div>
                    <!-- Next month (January) -->
                    <div class="calendar-day other-month">1</div>
                    <div class="calendar-day other-month">2</div>
                    <div class="calendar-day other-month">3</div>
                    <div class="calendar-day other-month">4</div>
                </div>
            </div>

            <!-- Current Streak Section -->
            <div class="achievements-section streak-section">
                <h2 class="section-title">Current streak</h2>
                <div class="streak-days">3-day</div>
                <div class="streak-visual">
                    <div class="streak-flame partial"></div>
                    <div class="streak-flame"></div>
                    <div class="streak-flame"></div>
                    <div class="streak-flame"></div>
                </div>
            </div>
        </div>

        <!-- Studying Achievements Section -->
        <div class="achievements-category">
            <h2 class="achievements-category-title">Studying</h2>
            <div class="achievements-badges-grid">
                <div class="achievement-badge-item earned">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/badge-StudiedWithLearn.svg" alt="Flashcard whiz"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Flashcard whiz</div>
                    <div class="achievement-badge-date">Earned 17/12/25</div>
                </div>
                <div class="achievement-badge-item earned">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/badge-StudiedWithLearn.svg" alt="Active learner"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Active learner</div>
                    <div class="achievement-badge-date">Earned 17/12/25</div>
                </div>
                <div class="achievement-badge-item locked">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/locked-badge-ReachedEndOfLearn.svg"
                            alt="Committed learner" class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Committed learner</div>
                </div>
                <div class="achievement-badge-item earned">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/badge-StudiedWithTest.svg" alt="Match whiz"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Match whiz</div>
                    <div class="achievement-badge-date">Earned 18/12/25</div>
                </div>
                <div class="achievement-badge-item earned">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/badge-StudiedWithLearn.svg" alt="Night owl"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Night owl</div>
                    <div class="achievement-badge-date">Earned 17/12/25</div>
                </div>
                <div class="achievement-badge-item locked">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/locked-badge-ReachedEndOfLearn.svg" alt="Early bird"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Early bird</div>
                </div>
                <div class="achievement-badge-item earned">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/badge-StudiedWithTest.svg" alt="Test acer"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Test acer</div>
                    <div class="achievement-badge-date">Earned 17/12/25</div>
                </div>
                <div class="achievement-badge-item earned">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/badge-StudiedWithLearn.svg" alt="Set builder"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Set builder</div>
                    <div class="achievement-badge-date">Earned 17/12/25</div>
                </div>
                <div class="achievement-badge-item earned">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/badge-StudiedWithTest.svg" alt="Match maker"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Match maker</div>
                    <div class="achievement-badge-date">Earned 18/12/25</div>
                </div>
                <div class="achievement-badge-item locked">
                    <div class="achievement-badge-hex">
                        <img src="/quizyall/assets/admin/images/locked-badge-ReachedEndOfLearn.svg" alt="Exam ready"
                            class="badge-icon">
                    </div>
                    <div class="achievement-badge-name">Exam ready</div>
                </div>
            </div>
        </div>

        <!-- Streaks Section -->
        <div class="achievements-category">
            <h2 class="achievements-category-title">Streaks</h2>

            <!-- Daily Streaks -->
            <div class="achievements-subsection">
                <h3 class="subsection-title">Daily streaks</h3>
                <div class="streaks-badges-grid">
                    <div class="streak-badge-item earned">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">3</div>
                        </div>
                        <div class="streak-badge-name">3-day streak</div>
                        <div class="streak-badge-date">Earned 19/12/25</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">5</div>
                        </div>
                        <div class="streak-badge-name">5-day streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">7</div>
                        </div>
                        <div class="streak-badge-name">7-day streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">10</div>
                        </div>
                        <div class="streak-badge-name">10-day streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">20</div>
                        </div>
                        <div class="streak-badge-name">20-day streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">30</div>
                        </div>
                        <div class="streak-badge-name">30-day streak</div>
                    </div>
                </div>
                <button class="view-all-btn">View all</button>
            </div>

            <!-- Weekly Streaks -->
            <div class="achievements-subsection">
                <h3 class="subsection-title">Weekly streaks</h3>
                <div class="streaks-badges-grid">
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">3</div>
                        </div>
                        <div class="streak-badge-name">3-week streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">5</div>
                        </div>
                        <div class="streak-badge-name">5-week streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">10</div>
                        </div>
                        <div class="streak-badge-name">10-week streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">20</div>
                        </div>
                        <div class="streak-badge-name">20-week streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">30</div>
                        </div>
                        <div class="streak-badge-name">30-week streak</div>
                    </div>
                    <div class="streak-badge-item locked">
                        <div class="streak-badge-circle">
                            <div class="streak-badge-number">40</div>
                        </div>
                        <div class="streak-badge-name">40-week streak</div>
                    </div>
                </div>
                <button class="view-all-btn">View all</button>
            </div>
        </div>

        <!-- Lifetime Section -->
        <div class="achievements-category">
            <h2 class="achievements-category-title">Lifetime</h2>

            <!-- Sets Studied -->
            <div class="achievements-subsection">
                <h3 class="subsection-title">Sets studied</h3>
                <div class="lifetime-badges-grid">
                    <div class="lifetime-badge-item earned">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">1</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">Studied first set</div>
                        <div class="lifetime-badge-date">Earned 17/12/25</div>
                    </div>
                    <div class="lifetime-badge-item earned">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">3</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">3 sets studied</div>
                        <div class="lifetime-badge-date">Earned 17/12/25</div>
                    </div>
                    <div class="lifetime-badge-item earned">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">5</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">5 sets studied</div>
                        <div class="lifetime-badge-date">Earned 18/12/25</div>
                    </div>
                    <div class="lifetime-badge-item earned">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">10</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">10 sets studied</div>
                        <div class="lifetime-badge-date">Earned 18/12/25</div>
                    </div>
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">25</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">25 sets studied</div>
                    </div>
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">50</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">50 sets studied</div>
                    </div>
                </div>
                <button class="view-all-btn">View all</button>
            </div>

            <!-- Rounds Studied -->
            <div class="achievements-subsection">
                <h3 class="subsection-title">Rounds studied</h3>
                <div class="lifetime-badges-grid">
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">1</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">Studied first round</div>
                    </div>
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">3</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">3 rounds studied</div>
                    </div>
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">5</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">5 rounds studied</div>
                    </div>
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">10</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">10 rounds studied</div>
                    </div>
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">25</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">25 rounds studied</div>
                    </div>
                    <div class="lifetime-badge-item locked">
                        <div class="lifetime-badge-shield">
                            <div class="lifetime-badge-number">50</div>
                            <div class="lifetime-badge-plus">+</div>
                        </div>
                        <div class="lifetime-badge-name">50 rounds studied</div>
                    </div>
                </div>
                <button class="view-all-btn">View all</button>
            </div>
        </div>
    </div>
</main>
</div>

<?php include "../layouts/script.php"; ?>