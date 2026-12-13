<?php
/**
 * قالب موحد لصفحات المحافظات الست (Local SEO Landing Pages)
 * يستقبل المتغير $gov_id من صفحة المحافظة (مثل: hawalli, capital, farwaniya...)
 */
require_once __DIR__ . '/config.php';

$current_gov = null;
foreach ($kuwait_governorates as $g) {
    if ($g['id'] === $gov_id) {
        $current_gov = $g;
        break;
    }
}

if (!$current_gov) {
    header('Location: index.php');
    exit;
}

$gov_name = $current_gov['name'];
$gov_short = str_replace('محافظة ', '', $gov_name);
$areas_text = implode('، ', $current_gov['areas']);
$top_areas = implode(' و', array_slice($current_gov['areas'], 0, 4));
$page_file = '/' . $gov_id . '.php';

$gov_faqs = [
    [
        'q' => 'كم يستغرق وصول فني تسليك المجاري في ' . $gov_name . '؟',
        'a' => 'لدينا سيارات مجهزة وفنيون متواجدون باستمرار في ' . $gov_name . ' (' . $top_areas . ' وباقي المناطق)، ويصل الفني خلال 20 إلى 30 دقيقة على مدار 24 ساعة.',
    ],
    [
        'q' => 'هل تتوفر خدمة تركيب الأدوات الصحية في ' . $gov_name . '؟',
        'a' => 'نعم، نوفر في ' . SITE_NAME . ' أمهر فني صحي لتركيب وصيانة جميع الأدوات الصحية (مغاسل، مراحيض، خلاطات، سخانات، شاور بوكس، ومضخات) في كافة مناطق ' . $gov_name . '.',
    ],
    [
        'q' => 'هل يتم تسليك المجاري والبلاعات في ' . $gov_short . ' بدون تكسير؟',
        'a' => 'بالتأكيد، نستخدم مكائن ضغط الماء والهواء والسبرنج الكهربائي وكاميرات الفحص لفتح أصعب انسدادات البلاعات والمناهيل وجورة السرداب في ' . $gov_name . ' بدون أي تكسير.',
    ],
];

$page_meta = [
    'title' => 'تسليك مجاري ' . $gov_short . ' ' . PHONE_DISPLAY . ' | فني صحي وتركيب أدوات صحية 24 ساعة',
    'description' => 'اتصل الآن ' . PHONE_DISPLAY . ' — أفضل شركة تسليك مجاري في ' . $gov_name . ' (' . $top_areas . ') خدمة 24 ساعة بدون تكسير. تسليك بلاعات بالضغط، ماكينة سبرنج، تنظيف جورة السرداب، وفني تركيب أدوات صحية.',
    'keywords' => 'تسليك مجاري ' . $gov_short . ', شركة تسليك مجاري ' . $gov_short . ', فني تسليك مجاري ' . $gov_short . ', فني صحي ' . $gov_short . ', تركيب ادوات صحية ' . $gov_short . ', تسليك بلاعات ' . $gov_short . ', ' . implode(', ', array_map(fn($a) => 'تسليك مجاري ' . $a, array_slice($current_gov['areas'], 0, 8))),
    'path' => $page_file,
    'faqs' => $gov_faqs,
    'breadcrumbs' => [
        ['name' => 'الرئيسية', 'path' => '/'],
        ['name' => 'تسليك مجاري ' . $gov_short, 'path' => $page_file],
    ],
];

require_once __DIR__ . '/header.php';
?>

<main>
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb" aria-label="مسار الصفحة">
                <a href="index.php">الرئيسية</a>
                <span aria-hidden="true">/</span>
                <span>تسليك مجاري <?= htmlspecialchars($gov_short, ENT_QUOTES, 'UTF-8') ?></span>
            </nav>
            <span class="section-tag"><?= htmlspecialchars($current_gov['badge'], ENT_QUOTES, 'UTF-8') ?> — خدمة 24 ساعة</span>
            <h1>تسليك مجاري <?= htmlspecialchars($gov_short, ENT_QUOTES, 'UTF-8') ?> وتركيب الأدوات الصحية بدون تكسير</h1>
            <p>
                نصل إليك فوراً في جميع مناطق <?= htmlspecialchars($gov_name, ENT_QUOTES, 'UTF-8') ?> بأحدث مكائن ضغط الماء والهواء والسبرنج الكهربائي، مع فني صحي محترف لتركيب وصيانة الأدوات الصحية بضمان حقيقي.
            </p>
            <div class="hero-actions hero-actions-centered" style="margin-top: 22px;">
                <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta">اتصل الآن: <?= PHONE_DISPLAY ?></a>
                <a href="<?= htmlspecialchars(whatsapp_url('السلام عليكم، أحتاج فني تسليك مجاري أو أدوات صحية في ' . $gov_name), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp">اطلب فني <?= htmlspecialchars($gov_short, ENT_QUOTES, 'UTF-8') ?> عبر واتساب</a>
            </div>
        </div>
    </section>

    <!-- جميع المناطق المخدومة في المحافظة -->
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">تغطية شاملة وسريعة</span>
                <h2>المناطق التي نخدمها في <?= htmlspecialchars($gov_name, ENT_QUOTES, 'UTF-8') ?></h2>
                <p>سياراتنا المجهزة تغطي كافة قطع وشوارع <?= htmlspecialchars($gov_name, ENT_QUOTES, 'UTF-8') ?> للوصول خلال 20–30 دقيقة:</p>
            </div>

            <div class="areas-chips-grid reveal">
                <?php foreach ($current_gov['areas'] as $area): ?>
                    <span class="area-chip">تسليك مجاري <?= htmlspecialchars($area, ENT_QUOTES, 'UTF-8') ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- خدماتنا في المحافظة -->
    <section class="section section-dark">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">خدماتنا في <?= htmlspecialchars($gov_short, ENT_QUOTES, 'UTF-8') ?></span>
                <h2>خدمات تسليك المجاري والأدوات الصحية في <?= htmlspecialchars($gov_name, ENT_QUOTES, 'UTF-8') ?></h2>
                <p>معدات حديثة وفنيون خبراء لمعالجة كافة أعطال الصرف الصحي والسباكة من الزيارة الأولى.</p>
            </div>

            <div class="services-grid">
                <?php foreach ($services_list as $service): ?>
                    <article class="service-card reveal">
                        <div class="service-media">
                            <img src="<?= htmlspecialchars($service['image'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($service['title'] . ' في ' . $gov_name, ENT_QUOTES, 'UTF-8') ?>" loading="lazy">
                            <span class="service-badge"><?= htmlspecialchars($service['badge'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <div class="service-body">
                            <h3><?= htmlspecialchars($service['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p><?= htmlspecialchars($service['short_desc'], ENT_QUOTES, 'UTF-8') ?></p>
                            <a href="tel:<?= PHONE_RAW ?>" class="service-link">اطلب الخدمة الآن &larr;</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- أسئلة شائعة خاصة بالمحافظة -->
    <section class="section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-tag">أسئلة العملاء</span>
                <h2>الأسئلة الشائعة حول تسليك المجاري في <?= htmlspecialchars($gov_short, ENT_QUOTES, 'UTF-8') ?></h2>
            </div>

            <div class="faq-list reveal" style="max-width: 820px; margin: 0 auto;">
                <?php foreach ($gov_faqs as $faq): ?>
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

            <!-- روابط داخلية للمحافظات الأخرى -->
            <div class="other-govs-box reveal">
                <h3>نخدم أيضاً باقي محافظات دولة الكويت:</h3>
                <div class="other-govs-links">
                    <?php foreach ($kuwait_governorates as $other): ?>
                        <?php if ($other['id'] !== $gov_id): ?>
                            <a href="<?= htmlspecialchars($other['id'], ENT_QUOTES, 'UTF-8') ?>.php" class="gov-link-pill">
                                تسليك مجاري <?= htmlspecialchars(str_replace('محافظة ', '', $other['name']), ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/footer.php'; ?>

