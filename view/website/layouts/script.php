<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php
// Load path configuration if not already loaded
if (!function_exists('js_url')) {
    require_once __DIR__ . '/../config/paths.php';
}
?>
<script src="<?php echo js_url('script.js'); ?>?v=<?php echo time(); ?>"></script>
<script>
// Subjects dropdown functionality
document.addEventListener('DOMContentLoaded', function() {
    const categoryItems = document.querySelectorAll('.subject-category-item');
    const itemLists = document.querySelectorAll('.subject-items-list');

    categoryItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            const category = this.getAttribute('data-category');

            // Remove active class from all items
            categoryItems.forEach(cat => cat.classList.remove('active'));

            // Add active class to hovered item
            this.classList.add('active');

            // Hide all item lists
            itemLists.forEach(list => {
                list.style.display = 'none';
            });

            // Show the corresponding item list
            const targetList = document.getElementById(category + 'Items');
            if (targetList) {
                targetList.style.display = 'flex';
            }
        });
    });

    // Initialize with exams selected
    const examsCategory = document.querySelector('[data-category="exams"]');
    if (examsCategory) {
        examsCategory.classList.add('active');
    }
});
</script>
</body>

</html>