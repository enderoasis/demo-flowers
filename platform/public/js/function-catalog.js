(function () {
    function ready(fn) {
        if (document.readyState !== 'loading') {
            fn();
        } else {
            document.addEventListener('DOMContentLoaded', fn);
        }
    }

    ready(function () {
        var grid = document.querySelector('[data-catalog-grid]');
        var viewButtons = document.querySelectorAll('[data-catalog-view]');
        viewButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var mode = btn.getAttribute('data-catalog-view');
                viewButtons.forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                });
                if (grid) {
                    grid.classList.toggle('is-list', mode === 'list');
                }
            });
        });

        document.querySelectorAll('[data-catalog-auto-submit]').forEach(function (form) {
            form.querySelectorAll('select').forEach(function (select) {
                select.addEventListener('change', function () {
                    form.submit();
                });
            });
        });
        var filtersToggle = document.querySelector('[data-catalog-filters-toggle]');
        var sidebar = document.getElementById('tenant-catalog-sidebar');
        if (filtersToggle && sidebar) {
            filtersToggle.addEventListener('click', function () {
                var open = sidebar.classList.toggle('is-open');
                filtersToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }
    });
})();
