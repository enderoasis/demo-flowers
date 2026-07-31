(function () {
    var canShowPicker = typeof HTMLInputElement !== 'undefined'
        && typeof HTMLInputElement.prototype.showPicker === 'function';

    function openPicker(input) {
        if (!canShowPicker || !input) {
            return;
        }

        try {
            input.showPicker();
        } catch (e) {
            // Some browsers throw if not triggered by user gesture; ignore.
        }
    }

    function initCheckoutDate(input) {
        if (!input || input.dataset.checkoutDateInit === '1') {
            return;
        }

        input.dataset.checkoutDateInit = '1';

        var opening = false;

        function handleOpen() {
            if (opening) {
                return;
            }
            opening = true;
            openPicker(input);
            window.setTimeout(function () {
                opening = false;
            }, 300);
        }

        input.addEventListener('click', handleOpen);
        input.addEventListener('focus', handleOpen);
    }

    function boot() {
        var nodes = document.querySelectorAll('[data-checkout-date]');
        for (var i = 0; i < nodes.length; i++) {
            initCheckoutDate(nodes[i]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
