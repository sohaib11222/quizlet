<?php
require_once '../../../../backend/sessions/session.php';
requireAdmin();
include "../../layouts/head.php"; ?>

<?php include "../../layouts/navbar.php"; ?>
<?php include "../../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Textbook Management</h1>
                    <div class="admin-page-actions">
                        <a href="/quizyall/create-textbook" class="admin-btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="bi bi-plus-lg"></i>
                            Add Textbook
                        </a>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="mb-4" style="background: #2E3856; padding: 1rem; border-radius: 8px; border: 1px solid #586380;">
                    <label for="subjectFilter" class="text-white mb-2" style="display: block;">Filter by Subject:</label>
                    <select id="subjectFilter" class="form-control" style="background: #1a1a2e; border: 1px solid #586380; color: #fff; max-width: 300px;">
                        <option value="">All Subjects</option>
                    </select>
                </div>

                <!-- Textbooks Table -->
                <div class="card bg-dark border-secondary rounded-3 shadow-sm" style="background: #2E3856 !important; border-color: #586380 !important;">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" style="background: #2E3856; color: #fff;">
                                <thead style="background: #1a1a2e; border-bottom: 2px solid #586380;">
                                    <tr>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">Cover</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">Title</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">Subject</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">Edition</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">ISBN</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">Authors</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">Solutions</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem;">Status</th>
                                        <th style="border-color: #586380; color: #fff; padding: 1rem; text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="textbooksGrid" style="border-color: #586380; background: #2E3856;">
                                    <tr style="background: #2E3856 !important;">
                                        <td colspan="9" style="background: #2E3856 !important; text-align: center; padding: 3rem; color: #9ca3af; border-color: #586380;">
                                            <i class="bi bi-hourglass-split" style="font-size: 2rem;"></i>
                                            <p style="margin-top: 1rem; margin-bottom: 0;">Loading textbooks...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>

    <style>
        .table {
            background: #2E3856 !important;
            color: #fff !important;
        }
        .table thead th {
            background: #1a1a2e !important;
            border-color: #586380 !important;
            color: #fff !important;
            font-weight: 600;
        }
        .table tbody tr {
            background: #2E3856 !important;
            border-color: #586380 !important;
        }
        .table tbody tr:hover {
            background: #3a4a6e !important;
        }
        .table td {
            background: #2E3856 !important;
            border-color: #586380 !important;
            color: #fff !important;
            vertical-align: middle;
        }
        .table tbody tr td {
            background: #2E3856 !important;
        }
        .table tbody tr:hover td {
            background: #3a4a6e !important;
        }
        .table th {
            background: #1a1a2e !important;
            border-color: #586380 !important;
            color: #fff !important;
        }
        .card {
            background: #2E3856 !important;
        }
        .card-body {
            background: #2E3856 !important;
        }
        .table-responsive {
            background: #2E3856 !important;
        }
    </style>

    <script>
        let allTextbooks = [];
        let allSubjects = [];

        // Helper function to format edition numbers
        function getOrdinalSuffix(num) {
            const j = num % 10;
            const k = num % 100;
            if (j === 1 && k !== 11) return num + 'st';
            if (j === 2 && k !== 12) return num + 'nd';
            if (j === 3 && k !== 13) return num + 'rd';
            return num + 'th';
        }

        // Load subjects for filter
        async function loadSubjects() {
            try {
                const response = await fetch('/quizyall/backend/subjects/get_subjects.php');
                const data = await response.json();
                
                if (data.success && data.subjects) {
                    allSubjects = data.subjects;
                    const filterSelect = document.getElementById('subjectFilter');
                    filterSelect.innerHTML = '<option value="">All Subjects</option>';
                    
                    data.subjects.forEach(subject => {
                        const option = document.createElement('option');
                        option.value = subject.id;
                        option.textContent = subject.name;
                        filterSelect.appendChild(option);
                    });
                    
                    filterSelect.addEventListener('change', filterTextbooks);
                }
            } catch (error) {
                console.error('Error loading subjects:', error);
            }
        }

        // Load textbooks
        async function loadTextbooks() {
            try {
                const response = await fetch('/quizyall/backend/textbooks/get_textbooks.php');
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                console.log('Textbooks API response:', data);
                
                if (data.success) {
                    // Check if textbooks array exists (even if empty)
                    if (data.textbooks && Array.isArray(data.textbooks)) {
                        allTextbooks = data.textbooks;
                        if (data.textbooks.length > 0) {
                            displayTextbooks(data.textbooks);
                    } else {
                        document.getElementById('textbooksGrid').innerHTML = `
                            <tr style="background: #2E3856 !important;">
                                <td colspan="9" style="background: #2E3856 !important; text-align: center; padding: 3rem; color: #9ca3af; border-color: #586380;">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p style="margin-top: 1rem; margin-bottom: 0;">No textbooks found</p>
                                </td>
                            </tr>
                        `;
                    }
                    } else {
                        console.error('Textbooks data is not an array:', data);
                        document.getElementById('textbooksGrid').innerHTML = `
                            <div class="col-12">
                                <div style="text-align: center; padding: 3rem; color: #9ca3af;">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p style="margin-top: 1rem; margin-bottom: 0;">No textbooks found</p>
                                </div>
                            </div>
                        `;
                    }
                } else {
                    const errorMsg = data.message || 'No textbooks found';
                    console.error('Error from API:', errorMsg, data);
                    document.getElementById('textbooksGrid').innerHTML = `
                        <tr style="background: #2E3856 !important;">
                            <td colspan="9" style="background: #2E3856 !important; text-align: center; padding: 3rem; color: #9ca3af; border-color: #586380;">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                <p style="margin-top: 1rem; margin-bottom: 0;">${escapeHtml(errorMsg)}</p>
                                ${data.error_code ? `<small style="color: #586380;">Error Code: ${data.error_code}</small>` : ''}
                            </td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Error loading textbooks:', error);
                document.getElementById('textbooksGrid').innerHTML = `
                    <tr style="background: #2E3856 !important;">
                        <td colspan="9" style="background: #2E3856 !important; text-align: center; padding: 3rem; color: #ef4444; border-color: #586380;">
                            <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                            <p style="margin-top: 1rem; margin-bottom: 0;">Error loading textbooks</p>
                            <small style="color: #9ca3af; display: block; margin-top: 0.5rem;">${escapeHtml(error.message)}</small>
                            <small style="color: #586380; display: block; margin-top: 0.5rem;">Check browser console for details</small>
                        </td>
                    </tr>
                `;
            }
        }

        // Display textbooks in table rows
        function displayTextbooks(textbooks) {
            const tbody = document.getElementById('textbooksGrid');
            
            if (textbooks.length === 0) {
                tbody.innerHTML = `
                    <tr style="background: #2E3856 !important;">
                        <td colspan="9" style="background: #2E3856 !important; text-align: center; padding: 3rem; color: #9ca3af; border-color: #586380;">
                            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                            <p style="margin-top: 1rem; margin-bottom: 0;">No textbooks found</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            tbody.innerHTML = textbooks.map(textbook => {
                const coverImg = textbook.cover_image ? 
                    (textbook.cover_image.startsWith('http') ? textbook.cover_image : '/quizyall/' + textbook.cover_image) : 
                    '';
                const statusBadge = textbook.is_active ? 
                    '<span class="badge bg-success">Active</span>' : 
                    '<span class="badge bg-secondary">Inactive</span>';
                
                // Format authors
                let authorsText = 'N/A';
                if (textbook.authors) {
                    try {
                        const authors = JSON.parse(textbook.authors);
                        if (Array.isArray(authors) && authors.length > 0) {
                            authorsText = authors.slice(0, 2).join(', ');
                            if (authors.length > 2) {
                                authorsText += ` (+${authors.length - 2})`;
                            }
                        }
                    } catch (e) {
                        authorsText = textbook.authors.length > 30 ? textbook.authors.substring(0, 30) + '...' : textbook.authors;
                    }
                }
                
                // Format edition
                let editionText = 'N/A';
                if (textbook.edition) {
                    const editionNum = parseInt(textbook.edition);
                    if (!isNaN(editionNum)) {
                        editionText = getOrdinalSuffix(editionNum);
                    } else {
                        editionText = textbook.edition;
                    }
                }
                const isbnText = textbook.isbn || 'N/A';
                const solutionsCount = textbook.solutions_count || 0;
                const subjectName = textbook.subject_name || 'N/A';
                
                return `
                    <tr style="background: #2E3856 !important; border-color: #586380;">
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem;">
                            ${coverImg ? `
                                <img src="${coverImg}" alt="${escapeHtml(textbook.title)}" 
                                     style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px;"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div style="width: 60px; height: 80px; background: #1a1a2e; border-radius: 4px; display: none; align-items: center; justify-content: center;">
                                    <i class="bi bi-book" style="font-size: 1.5rem; color: #586380;"></i>
                                </div>
                            ` : `
                                <div style="width: 60px; height: 80px; background: #1a1a2e; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-book" style="font-size: 1.5rem; color: #586380;"></i>
                                </div>
                            `}
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem; color: #fff; font-weight: 500;">
                            ${escapeHtml(textbook.title)}
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem; color: #9ca3af;">
                            ${escapeHtml(subjectName)}
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem; color: #9ca3af;">
                            ${escapeHtml(editionText)}
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem; color: #9ca3af;">
                            ${escapeHtml(isbnText)}
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem; color: #9ca3af;">
                            ${escapeHtml(authorsText)}
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem; color: #9ca3af;">
                            <span style="background: #3b82f6; color: #fff; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.85rem;">
                                <i class="bi bi-check-circle"></i> ${solutionsCount.toLocaleString()}
                            </span>
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem;">
                            ${statusBadge}
                        </td>
                        <td style="background: #2E3856 !important; border-color: #586380; padding: 1rem; text-align: center;">
                            <div style="display: flex; gap: 0.5rem; justify-content: center;">
                                <a href="/quizyall/manage-chapters?textbook_id=${textbook.id}" 
                                   class="btn btn-sm btn-info" 
                                   style="background: #0dcaf0; border: none; padding: 0.4rem 0.6rem;"
                                   title="Manage Chapters">
                                    <i class="bi bi-list-ul"></i>
                                </a>
                                <a href="/quizyall/edit-textbook?id=${textbook.id}" 
                                   class="btn btn-sm btn-primary" 
                                   style="background: #3b82f6; border: none; padding: 0.4rem 0.6rem;"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button class="btn btn-sm btn-danger" 
                                        onclick="deleteTextbook(${textbook.id}, '${escapeHtml(textbook.title)}')" 
                                        style="background: #ef4444; border: none; padding: 0.4rem 0.6rem;"
                                        title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // Filter textbooks by subject
        function filterTextbooks() {
            const subjectId = document.getElementById('subjectFilter').value;
            
            if (!subjectId) {
                displayTextbooks(allTextbooks);
            } else {
                const filtered = allTextbooks.filter(t => t.subject_id == subjectId);
                displayTextbooks(filtered);
            }
        }

        // Delete textbook
        async function deleteTextbook(id, title) {
            if (!confirm(`Are you sure you want to delete "${title}"? This will also delete all chapters, exercises, and solutions. This action cannot be undone.`)) {
                return;
            }

            try {
                const formData = new FormData();
                formData.append('id', id);

                const response = await fetch('/quizyall/backend/textbooks/delete_textbook.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    alert('Textbook deleted successfully');
                    loadTextbooks();
                } else {
                    alert('Error: ' + (data.message || 'Failed to delete textbook'));
                }
            } catch (error) {
                console.error('Error deleting textbook:', error);
                alert('Error deleting textbook. Please try again.');
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadSubjects();
            loadTextbooks();
        });
    </script>

<?php include "../../layouts/script.php"; ?>

