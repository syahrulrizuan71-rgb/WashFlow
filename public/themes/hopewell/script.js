document.addEventListener('DOMContentLoaded', function () {
    /* ---------- AOS INIT ---------- */
    if (typeof AOS !== 'undefined') {
        AOS.init({ duration: 750, easing: 'ease-out-cubic', once: true, offset: 60 });
    }

    /* ---------- SCROLL TO TOP + PROGRESS RING + MOBILE DOCK ---------- */
    var scrollTopBtn = document.getElementById('scrollTop');
    var mobileDonateBar = document.querySelector('.mobile-donate-bar');
    var progressCircle = scrollTopBtn ? scrollTopBtn.querySelector('.progress') : null;
    var circumference = 0;

    if (scrollTopBtn && progressCircle) {
        var radius = 23;
        circumference = 2 * Math.PI * radius;
        progressCircle.style.strokeDasharray = circumference;
        progressCircle.style.strokeDashoffset = circumference;

        function scrollToTopHandler() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        scrollTopBtn.addEventListener('click', scrollToTopHandler);
        scrollTopBtn.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                scrollToTopHandler();
            }
        });
    }

    function updateScrollProgress() {
        var scrollTop = window.scrollY;
        var showTop = scrollTop > 400;

        if (scrollTopBtn && progressCircle) {
            var docHeight = document.documentElement.scrollHeight - window.innerHeight;
            var pct = docHeight > 0 ? scrollTop / docHeight : 0;
            progressCircle.style.strokeDashoffset = circumference - pct * circumference;
            if (showTop) scrollTopBtn.classList.add('show');
            else scrollTopBtn.classList.remove('show');
        }

        if (mobileDonateBar) {
            mobileDonateBar.classList.toggle('is-visible', scrollTop > 220);
            mobileDonateBar.classList.toggle('has-scroll-top', showTop);
        }
    }

    /* ---------- NAVBAR, MOBILE COLLAPSE & ACTIVE SCROLLSPY ---------- */
    var nav = document.getElementById('mainNav');
    var collapseEl = document.getElementById('navMenu');
    var navSectionTargets = Array.prototype.slice.call(
        document.querySelectorAll('#mainNav [data-nav-section]')
    );

    var hashAliasMap = {
        home: 'home',
        tracking: 'tracking',
        'tracking-result': 'tracking',
        layanan: 'layanan',
        harga: 'layanan',
        tentang: 'tentang',
        membership: 'membership',
        loyalty: 'membership',
        booking: 'booking',
        kontak: 'kontak'
    };

    var trackedOrder = ['home', 'tracking', 'layanan', 'tentang', 'membership', 'booking', 'kontak'];
    var pageSections = trackedOrder
        .map(function (id) { return document.getElementById(id); })
        .filter(Boolean);

    var activeSectionId = null;
    var scrollSpyLockUntil = 0;

    function closeMobileMenu() {
        if (collapseEl && collapseEl.classList.contains('show') && typeof bootstrap !== 'undefined') {
            bootstrap.Collapse.getOrCreateInstance(collapseEl).hide();
        }
    }

    function setActiveNav(sectionId) {
        if (!sectionId || sectionId === activeSectionId) return;
        activeSectionId = sectionId;
        navSectionTargets.forEach(function (el) {
            if (el.getAttribute('data-nav-section') === sectionId) {
                el.classList.add('active');
            } else {
                el.classList.remove('active');
            }
        });
    }

    function computeScrollSection() {
        if (pageSections.length === 0) return null;

        if (window.scrollY < 40) {
            return pageSections[0].id;
        }

        if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 40) {
            return pageSections[pageSections.length - 1].id;
        }

        var navHeight = nav ? nav.offsetHeight : 74;
        var probeY = window.scrollY + navHeight + Math.min(140, Math.round(window.innerHeight * 0.22));
        var currentId = pageSections[0].id;

        for (var i = 0; i < pageSections.length; i++) {
            var sec = pageSections[i];
            var secTop = sec.getBoundingClientRect().top + window.scrollY;
            if (secTop <= probeY) {
                currentId = sec.id;
            } else {
                break;
            }
        }

        return currentId;
    }

    function activatePriceTab() {
        var priceTabBtn = document.getElementById('tab-harga-btn');
        if (priceTabBtn && typeof bootstrap !== 'undefined') {
            bootstrap.Tab.getOrCreateInstance(priceTabBtn).show();
        }
    }

    function handleHashTabs() {
        if (window.location.hash === '#harga') {
            activatePriceTab();
        }
    }

    function syncFromHash() {
        var rawHash = window.location.hash ? window.location.hash.slice(1) : '';
        handleHashTabs();
        if (rawHash && hashAliasMap[rawHash] && pageSections.length > 0) {
            setActiveNav(hashAliasMap[rawHash]);
            scrollSpyLockUntil = Date.now() + 900;
            return true;
        }
        return false;
    }

    /* Collapse mobile menu on outside click or Escape */
    document.addEventListener('click', function (e) {
        if (nav && !nav.contains(e.target)) {
            closeMobileMenu();
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeMobileMenu();
    });

    /* Release scrollspy lock immediately on manual user scroll interaction */
    function releaseScrollLock() {
        scrollSpyLockUntil = 0;
    }
    window.addEventListener('wheel', releaseScrollLock, { passive: true });
    window.addEventListener('touchstart', releaseScrollLock, { passive: true });
    window.addEventListener('keydown', function (e) {
        var keys = ['ArrowUp', 'ArrowDown', 'PageUp', 'PageDown', 'Home', 'End', ' '];
        if (keys.indexOf(e.key) !== -1) releaseScrollLock();
    });

    /* Smooth anchor clicks + immediate active underline feedback */
    document.addEventListener('click', function (e) {
        var link = e.target.closest ? e.target.closest('a[href]') : null;
        if (!link) return;

        if (collapseEl && collapseEl.contains(link)) {
            closeMobileMenu();
        }

        var hrefAttr = link.getAttribute('href');
        if (!hrefAttr || hrefAttr === '#') return;

        var parsedUrl;
        try {
            parsedUrl = new URL(link.href, window.location.origin);
        } catch (err) {
            return;
        }

        var currentPath = window.location.pathname.replace(/\/+$/, '');
        var targetPath = parsedUrl.pathname.replace(/\/+$/, '');
        var rawHash = parsedUrl.hash ? parsedUrl.hash.slice(1) : '';

        if (!rawHash || parsedUrl.origin !== window.location.origin || targetPath !== currentPath) {
            return;
        }

        var targetEl = document.getElementById(rawHash);
        if (!targetEl) return;

        e.preventDefault();

        if (rawHash === 'harga') {
            activatePriceTab();
        }

        if (hashAliasMap[rawHash]) {
            setActiveNav(hashAliasMap[rawHash]);
            scrollSpyLockUntil = Date.now() + 900;
        }

        if (window.location.hash !== '#' + rawHash && window.history && window.history.pushState) {
            window.history.pushState(null, '', '#' + rawHash);
        }

        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    /* ---------- SCROLL & RESIZE LISTENERS ---------- */
    var scrollRafPending = false;
    function runScrollFrame() {
        scrollRafPending = false;
        if (nav) {
            if (window.scrollY > 30) nav.classList.add('scrolled');
            else nav.classList.remove('scrolled');
        }
        updateScrollProgress();

        if (pageSections.length > 0 && Date.now() >= scrollSpyLockUntil) {
            setActiveNav(computeScrollSection());
        }
    }

    function requestScrollFrame() {
        if (!scrollRafPending) {
            scrollRafPending = true;
            window.requestAnimationFrame(runScrollFrame);
        }
    }

    window.addEventListener('scroll', requestScrollFrame, { passive: true });
    window.addEventListener('resize', requestScrollFrame, { passive: true });
    window.addEventListener('hashchange', syncFromHash);
    window.addEventListener('popstate', syncFromHash);

    if (!syncFromHash() && pageSections.length > 0) {
        setActiveNav(computeScrollSection());
    }
    runScrollFrame();

    window.addEventListener('load', function () {
        if (pageSections.length > 0 && Date.now() >= scrollSpyLockUntil) {
            setActiveNav(computeScrollSection());
        }
    });

    /* ---------- ANIMATED COUNTERS ---------- */
    var counters = document.querySelectorAll('.counter');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        var counted = new WeakSet();
        function animateCounter(el) {
            var target = parseInt(el.getAttribute('data-target'), 10);
            if (isNaN(target)) return;
            var duration = 1400;
            var startTime = null;
            function step(ts) {
                if (!startTime) startTime = ts;
                var progress = Math.min((ts - startTime) / duration, 1);
                var eased = 1 - Math.pow(1 - progress, 3);
                var value = Math.floor(eased * target);
                el.textContent = value.toLocaleString('id-ID');
                if (progress < 1) requestAnimationFrame(step);
                else el.textContent = target.toLocaleString('id-ID');
            }
            requestAnimationFrame(step);
        }
        var counterObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting && !counted.has(entry.target)) {
                    counted.add(entry.target);
                    animateCounter(entry.target);
                }
            });
        }, { threshold: 0.35 });
        counters.forEach(function (c) { counterObserver.observe(c); });
    }

    /* ---------- PROGRESS BARS ---------- */
    var progressBars = document.querySelectorAll('.cause-progress-fill');
    if (progressBars.length > 0 && 'IntersectionObserver' in window) {
        var progressObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    var el = entry.target;
                    el.style.width = el.getAttribute('data-progress') + '%';
                    progressObserver.unobserve(el);
                }
            });
        }, { threshold: 0.2 });
        progressBars.forEach(function (bar) { progressObserver.observe(bar); });
    }

    /* ---------- MOUSE-FOLLOW GLOW IN HERO ---------- */
    var heroGlow = document.querySelector('.hero-glow');
    var heroSection = document.querySelector('.hero');
    if (heroGlow && heroSection && window.matchMedia('(pointer:fine)').matches) {
        heroSection.addEventListener('mousemove', function (e) {
            var rect = heroSection.getBoundingClientRect();
            var x = e.clientX - rect.left;
            var y = e.clientY - rect.top;
            heroGlow.style.transform = 'translate(' + (x - 260) * 0.15 + 'px,' + (y - 260) * 0.15 + 'px)';
        });
    }
});