<?php
require_once '../../../backend/sessions/session.php';
require_once '../../../backend/database/conn.php';
requireStudent();

// Redirect .html requests to .php
$requestUri = $_SERVER['REQUEST_URI'] ?? '';
if (strpos($requestUri, 'search.html') !== false) {
    $queryString = $_SERVER['QUERY_STRING'] ?? '';
    $redirectUrl = str_replace('search.html', 'search.php', $requestUri);
    if ($queryString && strpos($redirectUrl, '?') === false) {
        $redirectUrl .= '?' . $queryString;
    }
    header('Location: ' . $redirectUrl, true, 301);
    exit;
}

// Fetch categories from database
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
                'name' => htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'),
                'icon' => htmlspecialchars($row['icon'], ENT_QUOTES, 'UTF-8'),
                'color' => htmlspecialchars($row['color'], ENT_QUOTES, 'UTF-8'),
                'description' => htmlspecialchars($row['description'] ?? '', ENT_QUOTES, 'UTF-8')
            ];
        }
    }
}

// Function to map icon name to Bootstrap icon class
function getIconClass($iconName) {
    $iconMap = [
        'flask' => 'bi-flask',
        'calculator' => 'bi-calculator',
        'chat-dots' => 'bi-chat-dots',
        'globe' => 'bi-globe',
        'building' => 'bi-building',
        'grid' => 'bi-grid'
    ];
    return $iconMap[$iconName] ?? 'bi-grid';
}
?>
<?php include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="search-main">
                <h1 class="search-title">Search Quizyall</h1>
                <p class="search-subtitle">Find flashcard sets, classes, users and more.</p>

                <div class="search-bar-container">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="search-bar" placeholder="Search by subject or keyword" id="searchInput">
                </div>

                <div class="browse-section">
                    <h2 class="browse-title">Browse by subject</h2>
                    <div class="subjects-grid" id="categoriesGrid">
                        <?php if (count($categories) > 0): ?>
                            <?php foreach ($categories as $category): ?>
                                <div class="subject-card" 
                                     style="background: linear-gradient(135deg, <?php echo $category['color']; ?>15 0%, <?php echo $category['color']; ?>05 100%); border-color: <?php echo $category['color']; ?>30; cursor: pointer;"
                                     onclick="window.location.href='subject-results.php?category_id=<?php echo $category['id']; ?>&subject=<?php echo urlencode($category['name']); ?>'">
                                    <div class="subject-icon">
                                        <div class="subject-icon-custom" style="background: <?php echo $category['color']; ?>; color: white; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px;">
                                            <i class="bi <?php echo getIconClass($category['icon']); ?>"></i>
                                        </div>
                                    </div>
                                    <div class="subject-name"><?php echo $category['name']; ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- Fallback to default subjects if no categories in database -->
                            <div class="subject-card science" onclick="window.location.href='subject-results.php?subject=Science'">
                                <div class="subject-icon">
                                    <div class="subject-icon-science"></div>
                                </div>
                                <div class="subject-name">Science</div>
                            </div>
                            <div class="subject-card languages" onclick="window.location.href='subject-results.php?subject=Languages'">
                                <div class="subject-icon">
                                    <div class="subject-icon-languages">スA</div>
                                </div>
                                <div class="subject-name">Languages</div>
                            </div>
                            <div class="subject-card arts" onclick="window.location.href='subject-results.php?subject=Arts and Humanities'">
                                <div class="subject-icon">
                                    <div class="subject-icon-arts">
                                        <i class="bi bi-pencil"></i>
                                    </div>
                                </div>
                                <div class="subject-name">Arts and Humanities</div>
                            </div>
                            <div class="subject-card maths" onclick="window.location.href='subject-results.php?subject=Maths'">
                                <div class="subject-icon">
                                    <div class="subject-icon-maths">
                                        <i class="bi bi-rulers"></i>
                                    </div>
                                </div>
                                <div class="subject-name">Maths</div>
                            </div>
                            <div class="subject-card social" onclick="window.location.href='subject-results.php?subject=Social Science'">
                                <div class="subject-icon">
                                    <div class="subject-icon-social">
                                        <i class="bi bi-globe"></i>
                                    </div>
                                </div>
                                <div class="subject-name">Social Science</div>
                            </div>
                            <div class="subject-card other" onclick="window.location.href='subject-results.php?subject=Other'">
                                <div class="subject-icon">
                                    <div class="subject-icon-other">
                                        <i class="bi bi-display"></i>
                                    </div>
                                </div>
                                <div class="subject-name">Other</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

<?php include "../layouts/script.php"; ?>

