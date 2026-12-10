/* =========================================================================
   Column - theme behaviour
   Colour mode, sticky header, drawer and reveal. No dependencies.
   ========================================================================= */
(function () {
    'use strict';

    var doc = document;
    var root = doc.documentElement;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ------------------------------------------------------------ colour mode */
    var modeToggle = doc.querySelector('[data-mode-toggle]');

    function setMode(mode, persist) {
        root.setAttribute('data-mode', mode);
        if (persist) {
            try {
                localStorage.setItem('column-mode', mode);
            } catch (e) {}
        }
        if (modeToggle) {
            modeToggle.setAttribute('aria-pressed', mode === 'dark' ? 'true' : 'false');
            modeToggle.setAttribute('aria-label', mode === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
        }
    }

    if (modeToggle) {
        setMode(root.getAttribute('data-mode') === 'dark' ? 'dark' : 'light', false);
        modeToggle.addEventListener('click', function () {
            setMode(root.getAttribute('data-mode') === 'dark' ? 'light' : 'dark', true);
        });
    }

    /* ----------------------------------------------------------------- header */
    var head = doc.querySelector('[data-head]');
    var toTop = doc.querySelector('[data-to-top]');

    function onScroll() {
        var y = window.scrollY || window.pageYOffset;
        if (head) {
            head.classList.toggle('is-stuck', y > 24);
        }
        if (toTop) {
            toTop.classList.toggle('is-visible', y > 700);
        }
    }

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (toTop) {
        toTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }

    /* ----------------------------------------------------------------- drawer */
    var drawer = doc.querySelector('[data-drawer]');
    var openBtn = doc.querySelector('[data-drawer-open]');
    var closeBtn = drawer ? drawer.querySelector('[data-drawer-close]') : null;
    var lastFocus = null;

    function focusables(el) {
        return Array.prototype.slice.call(
            el.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])')
        ).filter(function (item) {
            return item.offsetParent !== null;
        });
    }

    function openDrawer() {
        if (!drawer) return;
        lastFocus = doc.activeElement;
        drawer.hidden = false;
        requestAnimationFrame(function () {
            drawer.classList.add('is-open');
        });
        doc.body.classList.add('drawer-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
        if (closeBtn) closeBtn.focus();
    }

    function closeDrawer() {
        if (!drawer || drawer.hidden) return;
        drawer.classList.remove('is-open');
        doc.body.classList.remove('drawer-open');
        if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
        window.setTimeout(function () {
            drawer.hidden = true;
            if (lastFocus && lastFocus.focus) lastFocus.focus();
        }, 260);
    }

    if (drawer && openBtn) {
        openBtn.addEventListener('click', openDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        drawer.addEventListener('click', function (event) {
            if (event.target === drawer) closeDrawer();
        });
        doc.addEventListener('keydown', function (event) {
            if (drawer.hidden) return;
            if (event.key === 'Escape') {
                closeDrawer();
                return;
            }
            if (event.key === 'Tab') {
                var items = focusables(drawer);
                if (!items.length) return;
                var first = items[0];
                var last = items[items.length - 1];
                if (event.shiftKey && doc.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && doc.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    }

    /* Submenu toggles inside the drawer. */
    Array.prototype.forEach.call(doc.querySelectorAll('[data-drawer] .nav__sub-toggle'), function (button) {
        button.addEventListener('click', function () {
            var item = button.closest('.has-children');
            var sub = item ? item.querySelector('.nav__sub') : null;
            if (!sub) return;
            var open = sub.classList.toggle('is-open');
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });

    if (drawer) {
        Array.prototype.forEach.call(drawer.querySelectorAll('a[href]'), function (link) {
            link.addEventListener('click', function () {
                closeDrawer();
            });
        });
    }

    /* ----------------------------------------------------------------- reveal */
    var revealItems = Array.prototype.slice.call(doc.querySelectorAll('[data-reveal]'));

    if (!reduceMotion && 'IntersectionObserver' in window && revealItems.length) {
        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-in');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
        );
        revealItems.forEach(function (item) {
            observer.observe(item);
        });
    } else {
        revealItems.forEach(function (item) {
            item.classList.add('is-in');
        });
    }
})();
