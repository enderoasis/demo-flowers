(function () {
    var SWIPE_THRESHOLD = 40;
    var TAP_ZONE_RATIO = 0.33;

    function updateDots(root, index) {
        var dots = root.querySelectorAll('.product-card-slider__dot');
        for (var i = 0; i < dots.length; i++) {
            dots[i].classList.toggle('is-active', i === index);
        }
    }

    function setTrackPosition(track, index, slideCount, dragPx, animate) {
        var pct = slideCount > 0 ? (index * 100) / slideCount : 0;
        track.style.transition = animate === false ? 'none' : 'transform 0.28s ease';
        if (dragPx) {
            track.style.transform = 'translate3d(calc(-' + pct + '% + ' + dragPx + 'px), 0, 0)';
        } else {
            track.style.transform = 'translate3d(-' + pct + '%, 0, 0)';
        }
    }

    function initProductSlider(root) {
        var track = root.querySelector('.product-card-slider__track');
        var slides = root.querySelectorAll('.product-card-slider__slide');
        if (!track || slides.length <= 1) {
            return;
        }

        var slideCount = slides.length;
        var index = 0;
        var startX = 0;
        var startY = 0;
        var currentX = 0;
        var dragging = false;
        var moved = false;
        var axisLock = null;

        var viewport = root.querySelector('.product-card-slider__viewport');
        viewport.style.touchAction = 'none';

        function goTo(nextIndex, animate) {
            index = Math.max(0, Math.min(slideCount - 1, nextIndex));
            setTrackPosition(track, index, slideCount, 0, animate);
            updateDots(root, index);
        }

        function onPointerDown(event) {
            if (event.pointerType === 'mouse' && event.button !== 0) {
                return;
            }
            dragging = true;
            moved = false;
            axisLock = null;
            startX = event.clientX;
            startY = event.clientY;
            currentX = event.clientX;
            track.style.transition = 'none';
            try {
                viewport.setPointerCapture(event.pointerId);
            } catch (e) {}
        }

        function onPointerMove(event) {
            if (!dragging) {
                return;
            }

            var dx = event.clientX - startX;
            var dy = event.clientY - startY;

            if (axisLock === null && (Math.abs(dx) > 6 || Math.abs(dy) > 6)) {
                axisLock = Math.abs(dx) >= Math.abs(dy) ? 'x' : 'y';
            }

            if (axisLock === 'y') {
                dragging = false;
                try {
                    viewport.releasePointerCapture(event.pointerId);
                } catch (e) {}
                goTo(index, true);
                return;
            }

            if (axisLock === 'x') {
                if (event.cancelable) {
                    event.preventDefault();
                }
                currentX = event.clientX;
                dx = currentX - startX;
                if (Math.abs(dx) > 4) {
                    moved = true;
                }
                setTrackPosition(track, index, slideCount, dx, false);
            }
        }

        function onPointerEnd() {
            if (!dragging) {
                return;
            }
            dragging = false;

            var dx = currentX - startX;
            var viewportWidth = viewport.getBoundingClientRect().width;
            var navigateLink = root.closest('.product-collection__media-link');

            if (!moved && viewportWidth > 0) {
                var ratio = (startX - viewport.getBoundingClientRect().left) / viewportWidth;
                if (navigateLink && navigateLink.href && ratio >= TAP_ZONE_RATIO && ratio <= 1 - TAP_ZONE_RATIO) {
                    window.location.href = navigateLink.href;
                    return;
                }
                if (ratio < TAP_ZONE_RATIO) {
                    goTo(index - 1, true);
                    return;
                }
                if (ratio > 1 - TAP_ZONE_RATIO) {
                    goTo(index + 1, true);
                    return;
                }
            }

            if (dx <= -SWIPE_THRESHOLD) {
                goTo(index + 1, true);
            } else if (dx >= SWIPE_THRESHOLD) {
                goTo(index - 1, true);
            } else {
                goTo(index, true);
            }
        }

        viewport.addEventListener('pointerdown', onPointerDown);
        viewport.addEventListener('pointermove', onPointerMove, { passive: false });
        viewport.addEventListener('pointerup', onPointerEnd);
        viewport.addEventListener('pointercancel', onPointerEnd);

        root.addEventListener('click', function (event) {
            if (moved) {
                event.preventDefault();
                event.stopPropagation();
                moved = false;
            }
        }, true);

        goTo(0, false);
        syncDetailViewportHeight(root);
    }

    function syncDetailViewportHeight(root) {
        if (!root.hasAttribute('data-product-slider-detail')) {
            return;
        }

        var viewport = root.querySelector('.product-card-slider__viewport');
        var track = root.querySelector('.product-card-slider__track');
        var imgs = root.querySelectorAll('.product-card-slider__slide img');
        if (!viewport || !track || !imgs.length) {
            return;
        }

        function apply() {
            var viewportWidth = viewport.clientWidth;
            if (viewportWidth <= 0) {
                return;
            }

            var maxHeight = 0;
            for (var i = 0; i < imgs.length; i++) {
                var img = imgs[i];
                if (!img.naturalWidth || !img.naturalHeight) {
                    continue;
                }
                var scaled = Math.round(viewportWidth * (img.naturalHeight / img.naturalWidth));
                var capped = Math.min(scaled, img.naturalHeight, Math.floor(window.innerHeight * 0.78));
                maxHeight = Math.max(maxHeight, capped);
            }

            if (maxHeight > 0) {
                viewport.style.height = maxHeight + 'px';
                track.style.height = maxHeight + 'px';
            }
        }

        var pending = imgs.length;
        function onReady() {
            pending -= 1;
            if (pending <= 0) {
                apply();
            }
        }

        for (var j = 0; j < imgs.length; j++) {
            if (imgs[j].complete) {
                onReady();
            } else {
                imgs[j].addEventListener('load', onReady);
                imgs[j].addEventListener('error', onReady);
            }
        }

        window.addEventListener('resize', apply);
    }

    function boot() {
        var nodes = document.querySelectorAll('[data-product-slider]');
        for (var i = 0; i < nodes.length; i++) {
            initProductSlider(nodes[i]);
        }

        var detailNodes = document.querySelectorAll('[data-product-slider-detail]:not([data-product-slider])');
        for (var d = 0; d < detailNodes.length; d++) {
            syncDetailViewportHeight(detailNodes[d]);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
