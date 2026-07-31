(function () {
    var MAX_LOCAL_DIGITS = 10;

    function localDigitsFromInput(value) {
        var digits = String(value || '').replace(/\D/g, '');

        if (digits.indexOf('8') === 0) {
            digits = '7' + digits.slice(1);
        }

        if (digits.indexOf('7') === 0) {
            digits = digits.slice(1);
        }

        return digits.slice(0, MAX_LOCAL_DIGITS);
    }

    function formatLocalDigits(local) {
        var p1 = local.slice(0, 3);
        var p2 = local.slice(3, 6);
        var p3 = local.slice(6, 8);
        var p4 = local.slice(8, 10);

        var out = '+7';

        if (local.length === 0) {
            return out;
        }

        out += ' (' + p1;

        if (local.length <= 3) {
            return out;
        }

        out += ') ' + p2;

        if (local.length <= 6) {
            return out;
        }

        out += '-' + p3;

        if (local.length <= 8) {
            return out;
        }

        return out + '-' + p4;
    }

    function applyMask(input) {
        var local = localDigitsFromInput(input.value);
        input.value = formatLocalDigits(local);
    }

    function initPhoneMask(input) {
        if (!input || input.dataset.phoneMaskKzInit === '1') {
            return;
        }

        input.dataset.phoneMaskKzInit = '1';
        input.setAttribute('inputmode', 'tel');
        input.setAttribute('autocomplete', 'tel');

        input.addEventListener('focus', function () {
            if (!localDigitsFromInput(input.value).length) {
                input.value = '+7 (';
            }
        });

        input.addEventListener('blur', function () {
            if (localDigitsFromInput(input.value).length === 0) {
                input.value = '';
            }
        });

        input.addEventListener('input', function () {
            applyMask(input);
        });

        if (input.value) {
            applyMask(input);
        }
    }

    function boot() {
        var nodes = document.querySelectorAll('[data-phone-mask-kz]');

        for (var i = 0; i < nodes.length; i++) {
            initPhoneMask(nodes[i]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
