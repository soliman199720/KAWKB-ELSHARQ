<?php
require_once __DIR__ . '/includes/config.php';

$page_meta = [
    'title' => 'خدمات تسليك المجاري والبلاعات في الكويت | مكائن ضغط وكاميرا فحص - ' . SITE_SHORT_NAME,
    'description' => 'تعرف على خدماتنا المتكاملة في تسليك مجاري الكويت: تسليك بالضغط العالي، كشف الانسداد بالكاميرا، تنظيف جورة السرداب، تسليك الحمامات والمطابخ، وبواليع الأمطار.',
    'keywords' => 'خدمات تسليك مجاري الكويت, ماكينة تسليك مجاري, تنظيف جورة السرداب الكويت, كشف خرير وانسداد بالكاميرا, تسليك بواليع الأمطار, تركيب مضخات السرداب الكويت',
    'path' => '/services.php',
];

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <!-- بانر الصفحة -->
    <section class="page-banner">
        <div class="container">
            <span class="section-tag">أحدث معدات الصرف الصحي في الكويت</span>
            <h1>خدماتنا المتخصصة في تسليك المجاري والبلاعات</h1>
            <p>نقدم حلولاً هندسية متكاملة لمعالجة انسداد البايبات والمناهيل وسحب وتنظيف جورة السرداب في جميع محافظات الكويت الست على مدار 24 ساعة.</p>
        </div>
    </section>

    <!-- تفاصيل الخدمات -->
    <section class="section">
        <div class="container">
            <div class="service-detail-list">
                <?php foreach ($services_list as $service): ?>
                    <article class="service-detail-card reveal" id="<?= htmlspecialchars($service['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="service-detail-media">
                            <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['title'] . ' في الكويت', ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                            <span class="service-badge"><?= htmlspecialchars($service['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="service-detail-content">
                            <h2><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p><?= htmlspecialchars($service['full_desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            <ul class="check-list">
                                <?php foreach ($service['features'] as $feat): ?>
                                    <li><?= htmlspecialchars($feat, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <div class="hero-actions" style="margin-bottom: 0;">
                                <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta">اطلب الخدمة الآن</a>
                                <a href="<?= htmlspecialchars(whatsapp_url('السلام عليكم، أرغب في طلب خدمة: ' . $service['title']), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">استفسار واتساب</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- بانر ختامي -->
    <section class="section">
        <div class="container">
            <div class="cta-banner reveal">
                <div>
                    <h2>نخدم جميع مناطق الكويت بدون استثناء</h2>
                    <p>العاصمة، حولي، الفروانية، الأحمدي، الجهراء، ومبارك الكبير - فنيونا جاهزون لخدمتك الآن.</p>
                </div>
                <div class="cta-banner-actions">
                    <a href="contact.php" class="btn btn-cta">اطلب فني الآن</a>
                    <a href="<?= htmlspecialchars(whatsapp_url(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">واتساب مباشر</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
