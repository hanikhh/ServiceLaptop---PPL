document.addEventListener('DOMContentLoaded', function() {
    const filterToggle = document.getElementById('filterToggle');
    const filterSidebar = document.getElementById('filterSidebar');
    const content = document.querySelector('.content');

    filterToggle.addEventListener('click', function() {
        filterSidebar.classList.toggle('active');
        content.classList.toggle('sidebar-active');
    });

    // Close sidebar when clicking outside
    document.addEventListener('click', function(event) {
        if (!filterSidebar.contains(event.target) && event.target !== filterToggle) {
            filterSidebar.classList.remove('active');
            content.classList.remove('sidebar-active');
        }
    });
    // Add to your existing filter toggle JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const filterToggle = document.getElementById('filterToggle');
    const filterSidebar = document.getElementById('filterSidebar');
    
    filterToggle.addEventListener('click', function() {
        filterSidebar.classList.toggle('active');
        
        // Adjust position of the toggle button when sidebar is active
        if (filterSidebar.classList.contains('active')) {
            filterToggle.style.left = '300px';
        } else {
            filterToggle.style.left = '20px';
        }
    });
});

    // Your existing theme toggle code here
});