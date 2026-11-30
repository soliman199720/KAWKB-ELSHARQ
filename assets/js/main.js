/**
 * الكويت كلين - التفاعلات والأنيميشن الخفيف (60fps)
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. تأثير الهيدر عند التمرير
    const header = document.getElementById('siteHeader');
    window.addEventListener('scroll', () => {
        if (!header) return;
        header.classList.toggle('scrolled', window.scrollY > 30);
    }, { passive: true });

    // 2. قائمة الموبايل
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            const isOpen = mainNav.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // 3. أنيميشن الظهور عند التمرير (IntersectionObserver)
    const revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealEls.forEach((el) => revealObserver.observe(el));
    } else {
        revealEls.forEach((el) => el.classList.add('visible'));
    }

    // 4. عدادات الأرقام المتحركة
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length && 'IntersectionObserver' in window) {
        const countObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.count, 10);
                const suffix = el.dataset.suffix || '';
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 40));

                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        el.textContent = target + suffix;
                        clearInterval(timer);
                    } else {
                        el.textContent = current + suffix;
                    }
                }, 28);

                observer.unobserve(el);
            });
        }, { threshold: 0.4 });

        counters.forEach((c) => countObserver.observe(c));
    }

    // 5. تبويبات محافظات الكويت التفاعلية
    const govTabs = document.querySelectorAll('.gov-tab');
    const govPanels = document.querySelectorAll('.gov-panel');
    govTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const targetId = tab.dataset.gov;
            govTabs.forEach((t) => t.classList.remove('active'));
            govPanels.forEach((p) => p.classList.remove('active'));
            tab.classList.add('active');
            const activePanel = document.getElementById('gov-' + targetId);
            if (activePanel) activePanel.classList.add('active');
        });
    });

    // 6. أكورديون الأسئلة الشائعة
    const faqButtons = document.querySelectorAll('.faq-question');
    faqButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq-item');
            const answer = item.querySelector('.faq-answer');
            const isOpen = item.classList.toggle('open');
            btn.setAttribute('aria-expanded', String(isOpen));
            answer.style.maxHeight = isOpen ? answer.scrollHeight + 'px' : null;
        });
    });

    // 7. تأثير النجوم المتلألئة أثناء حركة الماوس أو السكرول على الموبايل
    initStarTrail();
});

function initStarTrail() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const canvas = document.createElement('canvas');
    canvas.id = 'starTrailCanvas';
    canvas.setAttribute('aria-hidden', 'true');
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    const colors = ['#0EA5E9', '#38BDF8', '#7DD3FC', '#0284C7', '#FFFFFF'];
    const stars = [];
    let animRunning = false;
    let lastMouseTime = 0;
    let lastScrollTime = 0;

    function resize() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    function spawnStar(x, y, count = 1) {
        for (let i = 0; i < count; i++) {
            if (stars.length > 75) stars.shift();
            stars.push({
                x: x + (Math.random() - 0.5) * 24,
                y: y + (Math.random() - 0.5) * 24,
                vx: (Math.random() - 0.5) * 1.4,
                vy: (Math.random() - 0.5) * 1.4 - 0.4,
                size: 4 + Math.random() * 6,
                alpha: 1,
                rotation: Math.random() * Math.PI,
                spin: (Math.random() - 0.5) * 0.08,
                color: colors[Math.floor(Math.random() * colors.length)],
            });
        }
        if (!animRunning) {
            animRunning = true;
            requestAnimationFrame(renderStars);
        }
    }

    function drawFourPointStar(cx, cy, outerR, rot, color, alpha) {
        const innerR = outerR * 0.36;
        ctx.save();
        ctx.translate(cx, cy);
        ctx.rotate(rot);
        ctx.globalAlpha = Math.max(0, alpha);
        ctx.fillStyle = color;
        ctx.shadowColor = '#38BDF8';
        ctx.shadowBlur = 8;
        ctx.beginPath();
        for (let i = 0; i < 8; i++) {
            const r = i % 2 === 0 ? outerR : innerR;
            const angle = (i * Math.PI) / 4;
            const px = Math.cos(angle) * r;
            const py = Math.sin(angle) * r;
            if (i === 0) ctx.moveTo(px, py);
            else ctx.lineTo(px, py);
        }
        ctx.closePath();
        ctx.fill();
        ctx.restore();
    }

    function renderStars() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        for (let i = stars.length - 1; i >= 0; i--) {
            const s = stars[i];
            s.x += s.vx;
            s.y += s.vy;
            s.rotation += s.spin;
            s.alpha -= 0.022;
            s.size *= 0.985;
            if (s.alpha <= 0.02) {
                stars.splice(i, 1);
            } else {
                drawFourPointStar(s.x, s.y, s.size, s.rotation, s.color, s.alpha);
            }
        }
        if (stars.length > 0) {
            requestAnimationFrame(renderStars);
        } else {
            animRunning = false;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }
    }

    window.addEventListener('mousemove', (e) => {
        const now = performance.now();
        if (now - lastMouseTime < 28) return;
        lastMouseTime = now;
        spawnStar(e.clientX, e.clientY, 1);
    }, { passive: true });

    window.addEventListener('touchmove', (e) => {
        const now = performance.now();
        if (now - lastMouseTime < 35 || !e.touches.length) return;
        lastMouseTime = now;
        const t = e.touches[0];
        spawnStar(t.clientX, t.clientY, 2);
    }, { passive: true });

    window.addEventListener('scroll', () => {
        const now = performance.now();
        if (now - lastScrollTime < 65) return;
        lastScrollTime = now;
        const rx = Math.random() * window.innerWidth;
        const ry = Math.random() * window.innerHeight;
        spawnStar(rx, ry, 2);
    }, { passive: true });
}
