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

    // 7. تأثير الفقاعات المائية عند حركة الماوس أو اللمس بالإصبع
    initBubbleTrail();
});

function initBubbleTrail() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const canvas = document.createElement('canvas');
    canvas.id = 'bubbleScrollCanvas';
    canvas.setAttribute('aria-hidden', 'true');
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    const bubbles = [];
    const MAX_BUBBLES = 18;
    let animRunning = false;
    let lastPointerTime = 0;
    let dpr = Math.min(window.devicePixelRatio || 1, 2);

    function resize() {
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(window.innerWidth * dpr);
        canvas.height = Math.floor(window.innerHeight * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    function spawnBubblesAt(x, y, count = 1) {
        for (let i = 0; i < count; i++) {
            if (bubbles.length >= MAX_BUBBLES) bubbles.shift();
            const radius = 10 + Math.random() * 16;

            bubbles.push({
                x: x + (Math.random() - 0.5) * 18,
                y: y + (Math.random() - 0.5) * 18,
                radius,
                vy: -(0.9 + Math.random() * 1.4),
                vxDrift: (Math.random() - 0.5) * 0.45,
                wobblePhase: Math.random() * Math.PI * 2,
                wobbleSpeed: 0.03 + Math.random() * 0.04,
                wobbleAmp: 0.4 + Math.random() * 0.7,
                alpha: 0.45 + Math.random() * 0.2,
                fadeRate: 0.012 + Math.random() * 0.006,
            });
        }

        if (!animRunning) {
            animRunning = true;
            requestAnimationFrame(renderBubbles);
        }
    }

    function drawBubble(b) {
        const { x, y, radius: r, alpha } = b;
        ctx.save();
        ctx.globalAlpha = Math.max(0, alpha);

        // تدرج داخلي شفاف يمنح إحساس الفقاعة المائية
        const grad = ctx.createRadialGradient(
            x - r * 0.32, y - r * 0.32, r * 0.08,
            x, y, r
        );
        grad.addColorStop(0, 'rgba(255, 255, 255, 0.55)');
        grad.addColorStop(0.45, 'rgba(125, 211, 252, 0.16)');
        grad.addColorStop(0.85, 'rgba(14, 165, 233, 0.24)');
        grad.addColorStop(1, 'rgba(2, 132, 199, 0.42)');

        ctx.beginPath();
        ctx.arc(x, y, r, 0, Math.PI * 2);
        ctx.fillStyle = grad;
        ctx.fill();

        // إطار خارجي ناعم
        ctx.lineWidth = 1.25;
        ctx.strokeStyle = 'rgba(125, 211, 252, 0.7)';
        ctx.stroke();

        // لمعة انعكاس الضوء أعلى يسار الفقاعة
        ctx.beginPath();
        ctx.arc(x - r * 0.34, y - r * 0.34, Math.max(1.8, r * 0.22), 0, Math.PI * 2);
        ctx.fillStyle = 'rgba(255, 255, 255, 0.88)';
        ctx.fill();

        ctx.restore();
    }

    function renderBubbles() {
        ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);

        for (let i = bubbles.length - 1; i >= 0; i--) {
            const b = bubbles[i];
            b.wobblePhase += b.wobbleSpeed;
            b.x += b.vxDrift + Math.sin(b.wobblePhase) * b.wobbleAmp;
            b.y += b.vy;
            b.alpha -= b.fadeRate;

            if (b.alpha <= 0.02 || b.y + b.radius < -15) {
                bubbles.splice(i, 1);
            } else {
                drawBubble(b);
            }
        }

        if (bubbles.length > 0) {
            requestAnimationFrame(renderBubbles);
        } else {
            animRunning = false;
            ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);
        }
    }

    window.addEventListener('mousemove', (e) => {
        const now = performance.now();
        if (now - lastPointerTime < 100) return;
        lastPointerTime = now;
        spawnBubblesAt(e.clientX, e.clientY, 1);
    }, { passive: true });

    window.addEventListener('touchstart', (e) => {
        if (!e.touches.length) return;
        const t = e.touches[0];
        spawnBubblesAt(t.clientX, t.clientY, 1);
    }, { passive: true });

    window.addEventListener('touchmove', (e) => {
        const now = performance.now();
        if (now - lastPointerTime < 110 || !e.touches.length) return;
        lastPointerTime = now;
        const t = e.touches[0];
        spawnBubblesAt(t.clientX, t.clientY, 1);
    }, { passive: true });
}
