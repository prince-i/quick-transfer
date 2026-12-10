/**
 * Full-page loading overlay controller.
 * Waits for window load (and fonts if available, with a short offline timeout),
 * then triggers a 500ms CSS fade-out and removes the overlay from the DOM.
 */
(function () {
    function hideLoader() {
        const loader = document.getElementById('app-loader');
        if (!loader || loader.dataset.hiding === '1') return;
        loader.dataset.hiding = '1';

        const removeOverlay = () => {
            if (loader.parentNode) {
                loader.parentNode.removeChild(loader);
            }
        };

        loader.addEventListener('transitionend', function onEnd(e) {
            if (e.target === loader && e.propertyName === 'opacity') {
                loader.removeEventListener('transitionend', onEnd);
                removeOverlay();
            }
        });

        // Trigger smooth CSS fade-out on next animation frame
        requestAnimationFrame(() => {
            loader.classList.add('is-hidden');
        });

        // Safety fallback in case transitionend doesn't fire
        setTimeout(removeOverlay, 650);
    }

    function onPageReady() {
        if (document.fonts && document.fonts.ready) {
            const timeout = new Promise(resolve => setTimeout(resolve, 600));
            Promise.race([document.fonts.ready, timeout]).then(hideLoader);
        } else {
            hideLoader();
        }
    }

    if (document.readyState === 'complete') {
        onPageReady();
    } else {
        window.addEventListener('load', onPageReady, { once: true });
    }
})();
