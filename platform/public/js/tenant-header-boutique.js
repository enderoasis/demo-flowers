/**
 * Premium boutique header: scroll shadow on main bar.
 */
(function () {
    'use strict';

    function initHeaderScroll() {
        var header = document.getElementById('header-v1');
        if (!header || !header.classList.contains('tenant-header-boutique')) {
            return;
        }

        var threshold = 8;

        var mainNav = header.querySelector('.tenant-header-boutique__nav');
        if (mainNav) {
            mainNav.style.display = '';
        }

        function updateScrollState() {
            if (window.scrollY > threshold) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        }

        updateScrollState();
        window.addEventListener('scroll', updateScrollState, { passive: true });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeaderScroll);
    } else {
        initHeaderScroll();
    }
})();
