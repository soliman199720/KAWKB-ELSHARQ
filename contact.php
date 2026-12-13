<?php
require_once __DIR__ . '/includes/config.php';

$page_meta = [
    'title' => 'رقم تسليك مجاري في الكويت ' . PHONE_DISPLAY . ' | طوارئ 24 ساعة - كوكب الشرق',
    'description' => 'اتصل الآن ' . PHONE_DISPLAY . ' — تواصل مع تسليك مجاري الكويت - كوكب الشرق لتركيب الأدوات الصحية على مدار 24 ساعة عبر الاتصال أو واتساب في جميع محافظات الكويت.',
    'keywords' => 'رقم تسليك مجاري في الكويت, رقم تسليك مجاري الكويت, رقم فني تسليك مجاري, طوارئ تسليك مجاري 24 ساعة, رقم فني صحي الكويت, رقم تركيب ادوات صحية الكويت, سباك تسليك بلاعات الكويت',
    'path' => '/contact.php',
    'breadcrumbs' => [
        ['name' => 'الرئيسية', 'path' => '/'],
        ['name' => 'تواصل معنا', 'path' => '/contact.php'],
    ],
];

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <!-- بانر الصفحة -->
    <section class="page-banner">
        <div class="container">
            <span class="section-tag">طوارئ 24 ساعة - جميع مناطق الكويت</span>
            <h1>تواصل مع <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>اتصل بنا مباشرة أو راسلنا عبر واتساب ليصلك فني تسليك المجاري أو الأدوات الصحية المختص إلى باب منزلك في أسرع وقت.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <!-- بطاقة التواصل المباشر -->
            <div class="contact-card contact-solo reveal">
                <h2>بيانات التواصل المباشر</h2>
                <p style="color: var(--text-muted); margin-top: 6px;">فريق خدمة العملاء والطوارئ في <?= htmlspecialchars(SITE_SHORT_NAME, ENT_QUOTES, 'UTF-8') ?> جاهز للرد عليك فوراً طوال أيام الأسبوع.</p>

                <div class="contact-info-list">
                    <div class="contact-info-item">
                        <div>
                            <strong>رقم الطوارئ والاتصال المباشر</strong>
                            <a href="tel:<?= PHONE_RAW ?>"><?= PHONE_DISPLAY ?></a>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div>
                            <strong>واتساب الحجز السريع</strong>
                            <a href="<?= htmlspecialchars(whatsapp_url(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">مراسلة فورية على <?= PHONE_DISPLAY ?></a>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div>
                            <strong>نطاق الخدمة</strong>
                            <span>جميع محافظات دولة الكويت (العاصمة، حولي، الفروانية، الأحمدي، الجهراء، مبارك الكبير)</span>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div>
                            <strong>ساعات العمل</strong>
                            <span>24 ساعة يومياً / 7 أيام في الأسبوع (شامل العطلات الرسمية)</span>
                        </div>
                    </div>
                </div>

                <div class="contact-solo-actions">
                    <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta">اتصال هاتفي فوري: <?= PHONE_DISPLAY ?></a>
                    <a href="<?= htmlspecialchars(whatsapp_url(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">تواصل عبر واتساب</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
