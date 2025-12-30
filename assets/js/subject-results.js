// Subject Results Page JavaScript

// Redirect if URL contains .html
if (window.location.href.includes('subject-results.html')) {
    const newUrl = window.location.href.replace('subject-results.html', 'subject-results.php');
    window.location.replace(newUrl);
}

// Filter by category
window.filterByCategory = function (category) {
    // Update active category
    document.querySelectorAll('.subject-category').forEach(btn => {
        btn.classList.remove('active');
        if (btn.textContent.trim() === category) {
            btn.classList.add('active');
        }
    });
    // Filter flashcards (in a real app, this would filter the data)
    console.log('Filtering by:', category);
};

// Preview flashcard
window.previewFlashcard = function (title) {
    // Navigate to flashcard preview page
    window.location.href = `flashcard-view.php?title=${encodeURIComponent(title)}`;
};

