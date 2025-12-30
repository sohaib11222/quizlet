<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();

// Get category ID from URL
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($category_id <= 0) {
    header('Location: /quizyall/category-management');
    exit();
}

include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <div>
                        <a href="/quizyall/category-management" class="back-link" style="color: #9ca3af; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                            <i class="bi bi-arrow-left"></i>
                            Back to Category Management
                        </a>
                        <h1 class="admin-page-title">Edit Category</h1>
                    </div>
                </div>

                <!-- Edit Category Form -->
                <div class="admin-form-container">
                    <form class="admin-form" id="editCategoryForm">
                        <div id="formMessage" style="display: none; padding: 1rem; margin-bottom: 1rem; border-radius: 0.5rem;"></div>
                        
                        <input type="hidden" name="id" id="categoryId" value="<?php echo $category_id; ?>">
                        
                        <div class="admin-form-group">
                            <label class="admin-form-label">Category Name</label>
                            <input type="text" name="name" id="categoryName" class="admin-form-input" placeholder="Enter category name" required>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Icon</label>
                            <select name="icon" id="categoryIcon" class="admin-form-input" required>
                                <option value="">Select an icon</option>
                                <option value="flask">Flask (Science)</option>
                                <option value="calculator">Calculator (Maths)</option>
                                <option value="chat-dots">Chat (Languages)</option>
                                <option value="globe">Globe (Social Sciences)</option>
                                <option value="building">Building (Arts)</option>
                                <option value="grid">Grid (Other)</option>
                            </select>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Color</label>
                            <select name="color" id="categoryColor" class="admin-form-input" required>
                                <option value="">Select a color</option>
                                <option value="#3b82f6">Blue</option>
                                <option value="#f59e0b">Orange</option>
                                <option value="#a855f7">Purple</option>
                                <option value="#14b8a6">Teal</option>
                                <option value="#ec4899">Pink</option>
                                <option value="#60a5fa">Light Blue</option>
                                <option value="#10b981">Green</option>
                                <option value="#ef4444">Red</option>
                            </select>
                        </div>

                        <div class="admin-form-group">
                            <label class="admin-form-label">Description</label>
                            <textarea name="description" id="categoryDescription" class="admin-form-input" rows="4" placeholder="Enter category description (optional)"></textarea>
                        </div>

                        <div class="admin-form-actions">
                            <a href="/quizyall/category-management" class="admin-btn-cancel">Cancel</a>
                            <button type="submit" class="admin-btn-primary" id="submitBtn">
                                <i class="bi bi-check-lg"></i>
                                Update Category
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
    const categoryId = <?php echo $category_id; ?>;

    // Load category data
    async function loadCategory() {
        try {
            const response = await fetch(`/quizyall/backend/categories/get_category.php?id=${categoryId}`);
            const data = await response.json();

            if (data.success && data.category) {
                const category = data.category;
                document.getElementById('categoryName').value = category.name;
                document.getElementById('categoryIcon').value = category.icon;
                document.getElementById('categoryColor').value = category.color;
                document.getElementById('categoryDescription').value = category.description || '';
            } else {
                alert(data.message || 'Category not found');
                window.location.href = '/quizyall/category-management';
            }
        } catch (error) {
            alert('Failed to load category data');
            console.error('Error:', error);
            window.location.href = 'category-management.php';
        }
    }

    // Form submission
    document.getElementById('editCategoryForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formMessage = document.getElementById('formMessage');
        const submitBtn = document.getElementById('submitBtn');
        const originalBtnText = submitBtn.innerHTML;
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Updating...';
        
        // Get form data
        const formData = new FormData(this);
        
        try {
            const response = await fetch('/quizyall/backend/categories/update_category.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            if (data.success) {
                formMessage.style.display = 'block';
                formMessage.style.backgroundColor = '#10b981';
                formMessage.style.color = 'white';
                formMessage.textContent = data.message;
                
                // Redirect after 1.5 seconds
                setTimeout(() => {
                    window.location.href = '/quizyall/category-management';
                }, 1500);
            } else {
                formMessage.style.display = 'block';
                formMessage.style.backgroundColor = '#ef4444';
                formMessage.style.color = 'white';
                formMessage.textContent = data.message || 'Failed to update category';
            }
        } catch (error) {
            formMessage.style.display = 'block';
            formMessage.style.backgroundColor = '#ef4444';
            formMessage.style.color = 'white';
            formMessage.textContent = 'An error occurred. Please try again.';
            console.error('Error:', error);
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;
        }
    });

    // Load category on page load
    document.addEventListener('DOMContentLoaded', loadCategory);
    </script>

  <?php include "../../layouts/script.php"; ?>
