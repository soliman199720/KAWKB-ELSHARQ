<?php
require_once __DIR__ . '/includes/config.php';

$page_meta = [
    'title' => 'تسليك مجاري في الكويت ' . PHONE_DISPLAY . ' | كوكب الشرق لتركيب الأدوات الصحية 24 ساعة',
    'description' => 'اتصل الآن ' . PHONE_DISPLAY . ' — تسليك مجاري في الكويت 24 ساعة بدون تكسير مع تسليك مجاري الكويت - كوكب الشرق لتركيب الأدوات الصحية. نصل لجميع محافظات الكويت خلال 30 دقيقة بأحدث مكائن الضغط وكشف الانسداد بالكاميرا وفني صحي محترف.',
    'keywords' => 'تسليك مجاري في الكويت, تسليك مجاري الكويت, شركة تسليك مجاري الكويت, فني تسليك مجاري الكويت, تسليك بلاعات الكويت, تسليك مجاري بالضغط, تنظيف جورة السرداب, كوكب الشرق لتركيب الأدوات الصحية, تركيب ادوات صحية الكويت, فني صحي الكويت, سباك صحي الكويت, تسليك مجاري حولي, تسليك مجاري الجهراء, تسليك مجاري الفروانية, تسليك مجاري الأحمدي, تسليك مجاري العاصمة, تسليك مجاري مبارك الكبير',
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
            <h1 class="hero-anim-title">أفضل شركة <span>تسليك مجاري في الكويت</span> وتركيب الأدوات الصحية بدون تكسير</h1>
            <p class="hero-desc hero-anim-desc">
                مع <strong class="desc-highlight"><?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></strong> يصلك أمهر فني تسليك مجاري وفني صحي في جميع محافظات الكويت <strong class="desc-highlight">خلال 30 دقيقة</strong> بأحدث مكائن الضغط وكاميرات الفحص مع ضمان شامل.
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
                <span class="section-tag">حلول شاملة لتسليك المجاري والأدوات الصحية</span>
                <h2>خدمات تسليك المجاري في الكويت وتركيب الأدوات الصحية</h2>
                <p>نقدم أحدث تكنولوجيا تسليك المجاري ومعالجة مشاكل الصرف الصحي، إلى جانب تركيب وصيانة جميع الأدوات الصحية في المنازل، الفلل، السراديب، والمطاعم.</p>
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
                        <div class="coverage-card-links">
                            <a href="capital.php" class="service-link">تسليك مجاري العاصمة &larr;</a>
                            <a href="hawalli.php" class="service-link">تسليك مجاري حولي &larr;</a>
                        </div>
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
                        <div class="coverage-card-links">
                            <a href="farwaniya.php" class="service-link">تسليك مجاري الفروانية &larr;</a>
                            <a href="jahra.php" class="service-link">تسليك مجاري الجهراء &larr;</a>
                        </div>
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
                        <div class="coverage-card-links">
                            <a href="ahmadi.php" class="service-link">تسليك مجاري الأحمدي &larr;</a>
                            <a href="mubarak.php" class="service-link">تسليك مجاري مبارك الكبير &larr;</a>
                        </div>
                    </div>
                </article>
            </div>

            <!-- تبويبات جميع محافظات ومناطق الكويت للسيو المحلي -->
            <div class="gov-tabs-wrap reveal">
                <div class="gov-tabs" role="tablist" aria-label="محافظات الكويت">
                    <?php foreach ($kuwait_governorates as $idx => $gov): ?>
                        <button type="button" class="gov-tab <?= $idx === 0 ? 'active' : '' ?>" data-gov="<?= htmlspecialchars($gov['id'], ENT_QUOTES, 'UTF-8') ?>" role="tab">
                            <?= htmlspecialchars($gov['name'], ENT_QUOTES, 'UTF-8') ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($kuwait_governorates as $idx => $gov): ?>
                    <?php $g_short = str_replace('محافظة ', '', $gov['name']); ?>
                    <div class="gov-panel <?= $idx === 0 ? 'active' : '' ?>" id="gov-<?= htmlspecialchars($gov['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="gov-panel-head">
                            <h3>خدمات تسليك المجاري والأدوات الصحية في <?= htmlspecialchars($gov['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <a href="<?= htmlspecialchars($gov['id'], ENT_QUOTES, 'UTF-8') ?>.php" class="btn btn-cta gov-panel-btn">صفحة <?= htmlspecialchars($g_short, ENT_QUOTES, 'UTF-8') ?> &larr;</a>
                        </div>
                        <div class="areas-chips-grid">
                            <?php foreach ($gov['areas'] as $area): ?>
                                <a href="<?= htmlspecialchars($gov['id'], ENT_QUOTES, 'UTF-8') ?>.php" class="area-chip">تسليك مجاري <?= htmlspecialchars($area, ENT_QUOTES, 'UTF-8') ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- قسم إرشادي: علامات انسداد المجاري ومتى تحتاج فني طوارئ -->
    <section class="section section-dark" id="signs">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">دليل سريع لأهالي الكويت</span>
                <h2>متى تحتاج فني تسليك مجاري طارئ فوراً؟</h2>
                <p>التدخل المبكر باستخدام ماكينة السبرنج أو ضغط الماء والهواء يحميك من طفح البواليع وتكاليف التكسير.</p>
            </div>

            <div class="signs-grid">
                <article class="sign-card reveal">
                    <span class="sign-num">01</span>
                    <h3>بطء تصريف المياه</h3>
                    <p>تجمع المياه في مغسلة المطبخ أو بالوعة الحمام والشاور دليل مباشر على تراكم الدهون والرواسب داخل البايب.</p>
                </article>
                <article class="sign-card reveal">
                    <span class="sign-num">02</span>
                    <h3>أصوات غرغرة في البواليع</h3>
                    <p>سماع صوت فقاعات أو غرغرة عند سحب السيفون يعني وجود انسداد جزئي في الخط الرئيسي للصرف الصحي.</p>
                </article>
                <article class="sign-card reveal">
                    <span class="sign-num">03</span>
                    <h3>روائح كريهة مستمرة</h3>
                    <p>انبعاث روائح مزعجة من الصفايات أو السرداب يستدعي فحص وشفط وتنظيف جورة السرداب والبيارات وتعقيمها.</p>
                </article>
                <article class="sign-card reveal">
                    <span class="sign-num">04</span>
                    <h3>ارتداد أو طفح المياه</h3>
                    <p>خروج المياه من بالوعة الأرضية عند تشغيل الغسالة يعني حالة طوارئ تتطلب فني تسليك مجاري بالضغط فوراً.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- قسم الأسئلة الشائعة -->
    <section class="section" id="faq">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">إجابات واضحة وسريعة</span>
                <h2>الأسئلة الشائعة حول تسليك المجاري في الكويت وتركيب الأدوات الصحية</h2>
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
                    <h2>هل تحتاج فني تسليك مجاري أو تركيب أدوات صحية طارئ في الكويت؟</h2>
                    <p>لا تنتظر تفاقم المشكلة! تواصل مع <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?> الآن ليصلك أقرب فني تسليك مجاري وفني صحي في الكويت خلال دقائق.</p>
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
