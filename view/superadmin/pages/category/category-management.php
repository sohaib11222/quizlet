<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Category & Subject Management</h1>
                    <div class="admin-page-actions">
                        <a href="/quizyall/create-category" class="admin-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="bi bi-plus-lg"></i>
                            Add Category
                        </a>
                    </div>
                </div>

                <!-- Categories Grid -->
                <div class="admin-categories-grid" id="categoriesGrid">
                    <div style="text-align: center; padding: 2rem;">
                        <i class="bi bi-hourglass-split" style="font-size: 2rem; color: #9ca3af;"></i>
                        <p style="color: #9ca3af; margin-top: 1rem;">Loading categories...</p>
                    </div>
                </div>

                <script>
                // Function to format number with commas
                function formatNumber(num) {
                    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                }

                // Function to get icon class from icon name
                function getIconClass(iconName) {
                    const iconMap = {
                        'flask': 'bi-flask',
                        'calculator': 'bi-calculator',
                        'chat-dots': 'bi-chat-dots',
                        'globe': 'bi-globe',
                        'building': 'bi-building',
                        'grid': 'bi-grid'
                    };
                    return iconMap[iconName] || 'bi-grid';
                }

                // Function to delete category
                async function deleteCategory(categoryId, categoryName) {
                    if (!confirm(`Are you sure you want to delete "${categoryName}"? This action cannot be undone.`)) {
                        return;
                    }

                    const formData = new FormData();
                    formData.append('id', categoryId);

                    try {
                        const response = await fetch('/quizyall/backend/categories/delete_category.php', {
                            method: 'POST',
                            body: formData
                        });

                        const data = await response.json();

                        if (data.success) {
                            alert(data.message);
                            loadCategories();
                        } else {
                            alert(data.message || 'Failed to delete category');
                        }
                    } catch (error) {
                        alert('An error occurred. Please try again.');
                        console.error('Error:', error);
                    }
                }

                // Function to load categories
                async function loadCategories() {
                    const categoriesGrid = document.getElementById('categoriesGrid');
                    
                    try {
                        const response = await fetch('/quizyall/backend/categories/get_categories.php');
                        const data = await response.json();

                        if (data.success) {
                            if (data.categories.length === 0) {
                                categoriesGrid.innerHTML = `
                                    <div style="text-align: center; padding: 3rem; grid-column: 1 / -1;">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                        <p style="color: #9ca3af; margin-top: 1rem; font-size: 1.1rem;">No categories found</p>
                                        <a href="/quizyall/create-category" class="admin-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 1rem;">
                                            <i class="bi bi-plus-lg"></i>
                                            Create First Category
                                        </a>
                                    </div>
                                `;
                            } else {
                                categoriesGrid.innerHTML = data.categories.map(category => `
                                    <div class="admin-category-card">
                                        <div class="category-header">
                                            <div class="category-icon" style="background: ${category.color};">
                                                <i class="bi ${getIconClass(category.icon)}"></i>
                                            </div>
                                            <div class="category-info">
                                                <h3>${category.name}</h3>
                                                <span class="category-count">${formatNumber(category.set_count || 0)} sets</span>
                                            </div>
                                        </div>
                                        <div class="category-actions">
                                            <a href="/quizyall/edit-category?id=${category.id}" class="table-action-btn" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button class="table-action-btn text-danger" onclick="deleteCategory(${category.id}, '${category.name.replace(/'/g, "\\'")}')" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                `).join('');
                            }
                        } else {
                            categoriesGrid.innerHTML = `
                                <div style="text-align: center; padding: 2rem; grid-column: 1 / -1; color: #ef4444;">
                                    <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                                    <p style="margin-top: 1rem;">${data.message || 'Failed to load categories'}</p>
                                </div>
                            `;
                        }
                    } catch (error) {
                        categoriesGrid.innerHTML = `
                            <div style="text-align: center; padding: 2rem; grid-column: 1 / -1; color: #ef4444;">
                                <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                                <p style="margin-top: 1rem;">An error occurred. Please refresh the page.</p>
                            </div>
                        `;
                        console.error('Error:', error);
                    }
                }

                // Load categories on page load
                document.addEventListener('DOMContentLoaded', loadCategories);
                </script>
            </div>
        </main>
    </div>

  <?php include "../../layouts/script.php"; ?>