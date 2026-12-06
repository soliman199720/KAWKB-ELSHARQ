<?php
require_once __DIR__ . '/includes/config.php';

$page_meta = [
    'title' => 'شركة كوكب الشرق لتركيب الأدوات الصحية وتسليك المجاري في الكويت | خدمة 24 ساعة',
    'description' => 'شركة كوكب الشرق لتركيب الأدوات الصحية وتسليك المجاري في الكويت 24 ساعة. فني صحي لتركيب الأدوات الصحية وتسليك البلاعات بالضغط وكشف الانسداد بالكاميرا بدون تكسير في جميع مناطق الكويت.',
    'keywords' => 'شركة تركيب ادوات صحية الكويت, تركيب ادوات صحية الكويت, فني صحي الكويت, سباك صحي الكويت, شركة تسليك مجاري الكويت, تسليك مجاري الكويت, تسليك بلاعات الكويت, فني تسليك مجاري الكويت, تسليك مجاري بالضغط, تنظيف جورة السرداب, تسليك مجاري حولي, تسليك مجاري الجهراء, تسليك مجاري الفروانية, تسليك مجاري الأحمدي, تركيب ادوات صحية حولي, تركيب ادوات صحية الفروانية',
    'path' => '/',
    'faqs' => $faqs_list,
];

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <!-- قسم الهيرو الرئيسي بخلفية صورة حقيقية -->
    <section class="hero">
        <div class="hero-photo-bg" aria-hidden="true">
            <img src="assets/images/hero-bg.jpg" alt="" class="hero-bg-img">
            <div class="hero-bg-overlay"></div>
        </div>

        <div class="container hero-centered">
            <div class="hero-badge hero-anim-badge">
                <span class="pulse-dot" aria-hidden="true"></span>
                <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?> — خدمة 24 ساعة في الكويت
            </div>
            <h1 class="hero-anim-title">أفضل شركة <span>تركيب أدوات صحية وتسليك مجاري</span> في الكويت بدون تكسير</h1>
            <p class="hero-desc hero-anim-desc">
                في <strong class="desc-highlight"><?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></strong> نوفر لك أمهر فني صحي لتركيب جميع الأدوات الصحية وتسليك المجاري والبلاعات في دولة الكويت <strong class="desc-highlight">خلال 30 دقيقة</strong> بأحدث مكائن الضغط وكاميرات الفحص مع ضمان شامل.
            </p>
            <div class="hero-actions hero-actions-centered">
                <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta">اتصل الآن: <?= PHONE_DISPLAY ?></a>
                <a href="<?= htmlspecialchars(whatsapp_url(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">اطلب فني عبر واتساب</a>
                <a href="services.php" class="btn btn-outline-light">استكشف خدماتنا</a>
            </div>
            <div class="hero-trust hero-trust-centered">
                <span><strong>✓</strong> وصول خلال 30 دقيقة</span>
                <span><strong>✓</strong> أحدث مكائن الضغط</span>
                <span><strong>✓</strong> ضمان حقيقي بدون تكسير</span>
            </div>
        </div>

        <div class="hero-wave" aria-hidden="true">
            <svg viewBox="0 0 1440 80" preserveAspectRatio="none">
                <path fill="#F8FBFF" d="M0,32 C320,88 1120,-16 1440,42 L1440,80 L0,80 Z"></path>
            </svg>
        </div>
    </section>

    <!-- شريط الإحصائيات المتحركة -->
    <section class="stats-section" aria-label="إحصائيات الشركة">
        <div class="container stats-grid">
            <div class="stat-card reveal">
                <div class="stat-number" data-count="15" data-suffix="+">0</div>
                <div class="stat-label">سنة خبرة في الكويت</div>
            </div>
            <div class="stat-card reveal">
                <div class="stat-number" data-count="6" data-suffix="">0</div>
                <div class="stat-label">محافظات نغطيها بالكامل</div>
            </div>
            <div class="stat-card reveal">
                <div class="stat-number" data-count="100" data-suffix="%">0</div>
                <div class="stat-label">عمل نظيف بدون تكسير</div>
            </div>
            <div class="stat-card reveal">
                <div class="stat-number" data-count="24" data-suffix="/7">0</div>
                <div class="stat-label">طوارئ على مدار الساعة</div>
            </div>
        </div>
    </section>

    <!-- قسم الخدمات الرئيسية -->
    <section class="section" id="services">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">حلول شاملة للأدوات الصحية والصرف الصحي</span>
                <h2>خدمات تركيب الأدوات الصحية وتسليك المجاري في الكويت</h2>
                <p>نجمع بين تركيب وصيانة الأدوات الصحية وأحدث تكنولوجيا تسليك المجاري ومعالجة مشاكل الصرف الصحي في المنازل، الفلل، السراديب، والمطاعم.</p>
            </div>

            <div class="services-grid">
                <?php foreach ($services_list as $service): ?>
                    <article class="service-card reveal">
                        <div class="service-media">
                            <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['title'] . ' في الكويت', ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                            <span class="service-badge"><?= htmlspecialchars($service['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="service-body">
                            <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($service['short_desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            <a href="services.php#<?= htmlspecialchars($service['id'], ENT_QUOTES, 'UTF-8') ?>" class="service-link">
                                تفاصيل الخدمة &larr;
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- قسم لماذا نحن (تصميم داكن فاخر) -->
    <section class="section section-dark">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">لماذا يثق بنا أهالي الكويت؟</span>
                <h2>جودة عالية وسرعة استجابة لا مثيل لها</h2>
                <p>نجمع بين الخبرة الميدانية الطويلة وأحدث المعدات لنقدم لك خدمة نظيفة ومضمونة من المرة الأولى.</p>
            </div>

            <div class="features-grid">
                <div class="feature-box reveal">
                    <div class="feature-media">
                        <img src="assets/images/feature-response.jpg" alt="استجابة فورية 24 ساعة في الكويت" loading="lazy">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                        </div>
                    </div>
                    <div class="feature-body">
                        <h3>استجابة فورية 24 ساعة</h3>
                        <p>سيارات مجهزة وفنيين جاهزين للتحرك فوراً في أي وقت ليلًا أو نهاراً وحتى في العطلات الرسمية.</p>
                    </div>
                </div>

                <div class="feature-box reveal">
                    <div class="feature-media">
                        <img src="assets/images/feature-pressure.jpg" alt="مكائن ضغط وكاميرا بدون تكسير" loading="lazy">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                        </div>
                    </div>
                    <div class="feature-body">
                        <h3>مكائن ضغط بدون تكسير</h3>
                        <p>نفتح أصعب الانسدادات وتكتلات الدهون بضغط الماء والهواء والسبرنج الكهربائي دون إتلاف السيراميك.</p>
                    </div>
                </div>

                <div class="feature-box reveal">
                    <div class="feature-media">
                        <img src="assets/images/feature-guarantee.jpg" alt="ضمان حقيقي ونظافة تامة" loading="lazy">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                    </div>
                    <div class="feature-body">
                        <h3>ضمان حقيقي ونظافة تامة</h3>
                        <p>نترك المكان نظيفاً ومعقماً بالكامل بعد انتهاء العمل مع ضمان فعلي على عدم تكرار الانسداد.</p>
                    </div>
                </div>

                <div class="feature-box reveal">
                    <div class="feature-media">
                        <img src="assets/images/feature-kuwait.jpg" alt="تغطية شاملة لدولة الكويت" loading="lazy">
                        <div class="feature-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        </div>
                    </div>
                    <div class="feature-body">
                        <h3>تغطية شاملة لدولة الكويت</h3>
                        <p>نخدم جميع المناطق من الجهراء والمطلاع شمالاً حتى الفحيحيل والوفرة والخيران جنوباً.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم تغطية الكويت المختصر بالصور -->
    <section class="section" id="areas">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">نصل إليك أينما كنت</span>
                <h2>تغطية سريعة في جميع أنحاء الكويت</h2>
                <p>سياراتنا المجهزة موزعة في كافة قطاعات دولة الكويت لضمان وصول الفني خلال دقائق.</p>
            </div>

            <div class="coverage-grid">
                <article class="coverage-card reveal">
                    <div class="coverage-media">
                        <img src="assets/images/coverage-capital.jpg" alt="تسليك مجاري العاصمة وحولي في الكويت" loading="lazy">
                        <span class="coverage-pill">وصول خلال 20 دقيقة</span>
                    </div>
                    <div class="coverage-body">
                        <h3>العاصمة وحولي</h3>
                        <p>خدمة فورية للفلل، الشقق، والمجمعات السكنية والتجارية بأحدث معدات الضغط بدون تكسير.</p>
                    </div>
                </article>

                <article class="coverage-card reveal">
                    <div class="coverage-media">
                        <img src="assets/images/coverage-hamra.jpg" alt="تسليك مجاري الفروانية والجهراء في الكويت" loading="lazy">
                        <span class="coverage-pill">فنيون متواجدون 24/7</span>
                    </div>
                    <div class="coverage-body">
                        <h3>الفروانية والجهراء</h3>
                        <p>فحص بالكاميرا وتسليك البلاعات والمناهيل الرئيسية بسرعة فائقة وعلى مدار الساعة.</p>
                    </div>
                </article>

                <article class="coverage-card reveal">
                    <div class="coverage-media">
                        <img src="assets/images/coverage-salmiya.jpg" alt="تسليك مجاري الأحمدي ومبارك الكبير في الكويت" loading="lazy">
                        <span class="coverage-pill">تغطية كاملة للجنوب</span>
                    </div>
                    <div class="coverage-body">
                        <h3>الأحمدي ومبارك الكبير</h3>
                        <p>تنظيف جورة السرداب، صيانة المضخات، وفتح بواليع المطابخ والحمامات بضمان شامل.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- قسم الأسئلة الشائعة -->
    <section class="section" id="faq">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">إجابات واضحة وسريعة</span>
                <h2>الأسئلة الشائعة حول تركيب الأدوات الصحية وتسليك المجاري في الكويت</h2>
                <p>كل ما تحتاج معرفته عن خدماتنا، سرعة الوصول، والأسعار.</p>
            </div>

            <div class="faq-layout">
                <div class="faq-list reveal">
                    <?php foreach ($faqs_list as $faq): ?>
                        <div class="faq-item">
                            <button type="button" class="faq-question" aria-expanded="false">
                                <span><?= htmlspecialchars($faq['q'], ENT_QUOTES, 'UTF-8') ?></span>
                                <span class="faq-icon" aria-hidden="true">+</span>
                            </button>
                            <div class="faq-answer">
                                <p><?= htmlspecialchars($faq['a'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="faq-visual-stack reveal">
                    <div class="faq-photo-card">
                        <img src="assets/images/faq-1.jpg" alt="فحص وتجهيز شبكات الصرف الصحي في الكويت" loading="lazy">
                        <span class="faq-photo-badge">فحص دقيق بدون تكسير</span>
                    </div>
                    <div class="faq-photo-card">
                        <img src="assets/images/faq-2.jpg" alt="أعمال صيانة وتسليك خطوط المياه والمجاري" loading="lazy">
                        <span class="faq-photo-badge">طوارئ 24 ساعة — <?= PHONE_DISPLAY ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم معرض الأعمال والمعدات الميدانية (تصميم Bento مبهر) -->
    <section class="section section-dark" id="gallery">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">من قلب الميدان</span>
                <h2>لقطات من أعمالنا ومعداتنا الحديثة</h2>
                <p>جولة بصرية في تجهيزاتنا الميدانية، شبكات البايبات الحديثة، وأعمال الصيانة الدقيقة بدون تكسير.</p>
            </div>

            <div class="bento-gallery">
                <figure class="bento-item bento-featured reveal">
                    <img src="assets/images/gallery-1.jpg" alt="تمديدات وشبكات مواسير الصرف الحديثة في الكويت" loading="lazy">
                    <figcaption class="bento-caption">
                        <span class="bento-tag">تجهيزات احترافية</span>
                        <h3>تمديدات وشبكات الصرف والمياه الحديثة</h3>
                    </figcaption>
                </figure>

                <figure class="bento-item reveal">
                    <img src="assets/images/gallery-2.jpg" alt="صيانة وإصلاح تسريبات الحمامات والمراحيض" loading="lazy">
                    <figcaption class="bento-caption">
                        <span class="bento-tag">بدون تكسير</span>
                        <h3>صيانة فورية للحمامات والصفايات</h3>
                    </figcaption>
                </figure>

                <figure class="bento-item reveal">
                    <img src="assets/images/gallery-3.jpg" alt="فني صيانة وفحص المضخات والسخانات" loading="lazy">
                    <figcaption class="bento-caption">
                        <span class="bento-tag">دقة هندسية</span>
                        <h3>فحص وصيانة المضخات والوصلات</h3>
                    </figcaption>
                </figure>

                <figure class="bento-item bento-wide reveal">
                    <img src="assets/images/gallery-4.jpg" alt="أعمال صيانة خطوط الصرف والمياه الرئيسية" loading="lazy">
                    <figcaption class="bento-caption">
                        <span class="bento-tag">جاهزية 24/7</span>
                        <h3>معالجة خطوط الصرف الرئيسية والمناهيل</h3>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- بانر الدعوة لاتخاذ إجراء -->
    <section class="section">
        <div class="container">
            <div class="cta-banner reveal">
                <div>
                    <h2>هل تحتاج فني أدوات صحية أو تسليك مجاري طارئ في الكويت؟</h2>
                    <p>لا تنتظر تفاقم المشكلة! تواصل مع <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?> الآن ليصلك أقرب فني صحي وتسليك مجاري في الكويت خلال دقائق.</p>
                </div>
                <div class="cta-banner-actions">
                    <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta">اتصل الآن: <?= PHONE_DISPLAY ?></a>
                    <a href="contact.php" class="btn btn-outline-light">احجز عبر الموقع</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
