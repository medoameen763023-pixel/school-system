/**
 * Dark Mode Toggle
 */
(function () {
    // Check saved preference immediately (before DOM ready)
    const savedMode = localStorage.getItem('darkMode');
    if (savedMode === 'true') {
        document.body.classList.add('dark-mode');
    }

    // Exported to window for inline onclick
    window.toggleDarkMode = function () {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        localStorage.setItem('darkMode', isDark);
        // Update all toggle icons on page
        document.querySelectorAll('.dark-mode-toggle i, #dark-mode-icon').forEach(function (icon) {
            icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
        });
    };

    // On DOM ready, sync icon state
    document.addEventListener('DOMContentLoaded', function () {
        const isDark = document.body.classList.contains('dark-mode');
        document.querySelectorAll('.dark-mode-toggle i, #dark-mode-icon').forEach(function (icon) {
            icon.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
        });
    });
})();
