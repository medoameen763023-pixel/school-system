/**
 * Sidebar keyboard controls - runs when DOM is ready
 * Shortcuts: Ctrl+Shift+S = toggle sidebar, Escape = close, Arrows = navigate menu
 */
(function() {
    'use strict';

    function init() {
        var sidebar = document.getElementById('sidebar');
        var overlay = document.getElementById('sidebar-overlay');
        var nav = document.getElementById('sidebar-nav');
        var notifDropdown = document.getElementById('notification-dropdown');

        if (!sidebar || !overlay) return;

        /* Toggle sidebar and focus first link when opening */
        window.toggleSidebar = function() {
            var isOpening = !sidebar.classList.contains('open');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('active');
            if (isOpening) {
                var first = nav ? nav.querySelector('a.sidebar-nav-link') : null;
                if (first) setTimeout(function() { first.focus(); }, 120);
            }
        };

        overlay.addEventListener('click', window.toggleSidebar);

        /* Notifications: toggle on bell click, close on outside click */
        var bell = document.getElementById('notification-bell');
        if (bell && notifDropdown) {
            bell.addEventListener('click', function(ev) {
                ev.stopPropagation();
                notifDropdown.classList.toggle('show');
            });
            document.addEventListener('click', function() {
                notifDropdown.classList.remove('show');
            });
        }

        /* Global keydown: Escape + Ctrl+Shift+S (use capture and keyCode for compatibility) */
        function onKeyDown(e) {
            var key = e.key;
            var code = e.keyCode || e.which;

            /* Escape = 27 */
            if (key === 'Escape' || code === 27) {
                if (sidebar.classList.contains('open')) {
                    e.preventDefault();
                    sidebar.classList.remove('open');
                    overlay.classList.remove('active');
                }
                if (notifDropdown && notifDropdown.classList.contains('show')) notifDropdown.classList.remove('show');
                return;
            }

            /* Ctrl+Shift+S = 83 */
            if ((e.ctrlKey || e.metaKey) && e.shiftKey && (key === 'S' || key === 's' || code === 83)) {
                e.preventDefault();
                e.stopPropagation();
                window.toggleSidebar();
            }
        }

        document.addEventListener('keydown', onKeyDown, true);
        window.addEventListener('keydown', onKeyDown, true);

        /* Arrow key navigation when focus is on a sidebar link */
        if (nav) {
            var links = nav.querySelectorAll('a.sidebar-nav-link');
            nav.addEventListener('keydown', function(e) {
                var el = e.target;
                if (!el || !el.classList || !el.classList.contains('sidebar-nav-link')) return;

                var key = e.key;
                var code = e.keyCode || e.which;
                var idx = -1;
                for (var i = 0; i < links.length; i++) {
                    if (links[i] === el) { idx = i; break; }
                }
                if (idx < 0) return;

                /* ArrowDown = 40, ArrowUp = 38, Home = 36, End = 35 */
                if (key === 'ArrowDown' || code === 40) {
                    e.preventDefault();
                    if (idx < links.length - 1) links[idx + 1].focus();
                    return;
                }
                if (key === 'ArrowUp' || code === 38) {
                    e.preventDefault();
                    if (idx > 0) links[idx - 1].focus();
                    return;
                }
                if (key === 'Home' || code === 36) {
                    e.preventDefault();
                    links[0].focus();
                    return;
                }
                if (key === 'End' || code === 35) {
                    e.preventDefault();
                    links[links.length - 1].focus();
                    return;
                }
                if (key === ' ' || code === 32) {
                    e.preventDefault();
                    el.click();
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
