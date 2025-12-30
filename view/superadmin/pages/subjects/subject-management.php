<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>

<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Subject Management</h1>
                    <div class="admin-page-actions">
                        <a href="/quizyall/create-subject" class="admin-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="bi bi-plus-lg"></i>
                            Add Subject
                        </a>
                    </div>
                </div>

                <!-- Subjects Grid -->
                <div class="admin-categories-grid" id="subjectsGrid">
                    <div style="text-align: center; padding: 2rem;">
                        <i class="bi bi-hourglass-split" style="font-size: 2rem; color: #9ca3af;"></i>
                        <p style="color: #9ca3af; margin-top: 1rem;">Loading subjects...</p>
                    </div>
                </div>

                <script>
                // Function to get icon class from icon name
                function getIconClass(iconName) {
                    return iconName || 'bi-grid';
                }

                // Function to delete subject
                async function deleteSubject(subjectId, subjectName) {
                    if (!confirm(`Are you sure you want to delete "${subjectName}"? This action cannot be undone.`)) {
                        return;
                    }

                    const formData = new FormData();
                    formData.append('id', subjectId);

                    try {
                        const response = await fetch('/quizyall/backend/subjects/delete_subject.php', {
                            method: 'POST',
                            body: formData
                        });

                        const data = await response.json();

                        if (data.success) {
                            alert(data.message);
                            loadSubjects();
                        } else {
                            alert(data.message || 'Failed to delete subject');
                        }
                    } catch (error) {
                        alert('An error occurred. Please try again.');
                        console.error('Error:', error);
                    }
                }

                // Function to toggle subject active status
                async function toggleSubjectStatus(subjectId, currentStatus) {
                    const formData = new FormData();
                    formData.append('id', subjectId);
                    formData.append('is_active', currentStatus ? 0 : 1);

                    try {
                        const response = await fetch('/quizyall/backend/subjects/update_subject.php', {
                            method: 'POST',
                            body: formData
                        });

                        const data = await response.json();

                        if (data.success) {
                            loadSubjects();
                        } else {
                            alert(data.message || 'Failed to update subject status');
                        }
                    } catch (error) {
                        alert('An error occurred. Please try again.');
                        console.error('Error:', error);
                    }
                }

                // Function to load subjects
                async function loadSubjects() {
                    const subjectsGrid = document.getElementById('subjectsGrid');
                    
                    try {
                        const response = await fetch('/quizyall/backend/subjects/get_subjects.php?include_inactive=1');
                        const data = await response.json();

                        if (data.success) {
                            if (data.subjects.length === 0) {
                                subjectsGrid.innerHTML = `
                                    <div style="text-align: center; padding: 3rem; grid-column: 1 / -1;">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #9ca3af;"></i>
                                        <p style="color: #9ca3af; margin-top: 1rem; font-size: 1.1rem;">No subjects found</p>
                                        <a href="/quizyall/create-subject" class="admin-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 1rem;">
                                            <i class="bi bi-plus-lg"></i>
                                            Create First Subject
                                        </a>
                                    </div>
                                `;
                            } else {
                                subjectsGrid.innerHTML = data.subjects.map(subject => `
                                    <div class="admin-category-card" style="${!subject.is_active ? 'opacity: 0.6;' : ''}">
                                        <div class="category-header">
                                            <div class="category-icon" style="background: ${subject.color || '#3b82f6'};">
                                                <i class="bi ${getIconClass(subject.icon)}"></i>
                                            </div>
                                            <div class="category-info">
                                                <h3>${subject.name}</h3>
                                                <span class="category-count">${subject.slug}</span>
                                                ${subject.description ? `<p style="color: #9ca3af; font-size: 0.875rem; margin-top: 0.25rem;">${subject.description}</p>` : ''}
                                                ${!subject.is_active ? '<span class="badge bg-secondary" style="margin-top: 0.5rem;">Inactive</span>' : ''}
                                            </div>
                                        </div>
                                        <div class="category-actions">
                                            <button class="table-action-btn ${subject.is_active ? 'text-warning' : 'text-success'}" 
                                                    onclick="toggleSubjectStatus(${subject.id}, ${subject.is_active ? 1 : 0})" 
                                                    title="${subject.is_active ? 'Deactivate' : 'Activate'}">
                                            </button>
                                            <a href="/quizyall/edit-subject?id=${subject.id}" class="table-action-btn" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button class="table-action-btn text-danger" onclick="deleteSubject(${subject.id}, '${subject.name.replace(/'/g, "\\'")}')" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                `).join('');
                            }
                        } else {
                            subjectsGrid.innerHTML = `
                                <div style="text-align: center; padding: 2rem; grid-column: 1 / -1; color: #ef4444;">
                                    <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                                    <p style="margin-top: 1rem;">${data.message || 'Failed to load subjects'}</p>
                                </div>
                            `;
                        }
                    } catch (error) {
                        subjectsGrid.innerHTML = `
                            <div style="text-align: center; padding: 2rem; grid-column: 1 / -1; color: #ef4444;">
                                <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                                <p style="margin-top: 1rem;">An error occurred. Please refresh the page.</p>
                            </div>
                        `;
                        console.error('Error:', error);
                    }
                }

                // Load subjects on page load
                document.addEventListener('DOMContentLoaded', loadSubjects);
                </script>
            </div>
        </main>
    </div>

  <?php include "../../layouts/script.php"; ?>

