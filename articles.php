<?php
require_once __DIR__ . '/includes/config.php';

$articles_list = [
    [
        'id' => 'kitchen-drain-grease',
        'tag' => 'نصائح تسليك المجاري',
        'date' => '2026-12-14',
        'title' => 'أفضل طرق تسليك بالوعة المطبخ من الدهون بدون تكسير في الكويت',
        'summary' => 'تراكم زيوت الطبخ والدهون هو السبب رقم واحد لانسداد مغاسل ومجاري المطابخ في منازل الكويت. تعرف على الحلول الآمنة ومتى تحتاج ماكينة الضغط.',
        'points' => [
            'تجنب سكب زيوت القلي وبقايا الطعام مباشرة في حوض المطبخ، فمع برودة المياه داخل البايبات تتصلب الدهون وتغلق الماسورة تدريجياً.',
            'استخدم مصفاة شبكية دقيقة على فتحة المغسلة، واسكب ماءً ساخناً مع قليل من سائل الجلي أسبوعياً لإذابة الدهون الخفيفة قبل تراكمها.',
            'ابتعد عن الأسيد والمواد الكيميائية القوية لأنها تتلف مواسير الـ PVC والوصلات المطاطية وتسبب تسريبات مخفية تحت البلاط.',
            'عند بطء التصريف الشديد أو ارتداد المياه، الحل الجذري والآمن هو التسليك بماكينة ضغط الماء والهواء (Hydro Jetting) أو ماكينة السبرنج الكهربائي التي تنظف جدار البايب بالكامل بدون تكسير.',
        ],
    ],
    [
        'id' => 'basement-pit-cleaning',
        'tag' => 'جورة السرداب والمناهيل',
        'date' => '2026-12-14',
        'title' => 'أسباب انسداد جورة السرداب وكيفية التخلص من الروائح الكريهة في الكويت',
        'summary' => 'إهمال صيانة جورة السرداب يؤدي إلى طفح المياه وانتشار الروائح والحشرات. إليك خطوات التنظيف الصحيحة وفحص المضخات الغاطسة.',
        'points' => [
            'تتجمع الرمال والشحوم والمناديل الورقية في قاع جورة السرداب مع مرور الوقت، مما يسبب ثقل حركة عوامة المضخة أو انسداد خط الطرد الرئيسي.',
            'ينصح بسحب وتنظيف جورة السرداب دورياً كل 6 أشهر، مع غسيل الجدران بضغط الماء العالي وتعقيمها بمواد آمنة تمنع عودة الروائح الكريهة.',
            'تأكد دائماً من وجود رداد (صمام عدم رجوع) سليم على خط الصرف لمنع ارتداد مياه المجاري أو دخول الحشرات إلى داخل السرداب.',
            'نوفر في ' . SITE_NAME . ' خدمة سحب وتنظيف وتعقيم جورة السرداب وفحص وتبديل مضخات السرداب الإيطالية والألمانية على مدار 24 ساعة.',
        ],
    ],
    [
        'id' => 'sanitary-ware-guide',
        'tag' => 'الأدوات الصحية والسباكة',
        'date' => '2026-12-14',
        'title' => 'دليل اختيار وتركيب الأدوات الصحية والمضخات في الكويت بدون تسريبات',
        'summary' => 'كيف تختار أفضل خلاطات ومغاسل وسخانات ومضخات تتحمل حرارة وضغط المياه في الكويت وتضمن تركيباً احترافياً يدوم لسنوات؟',
        'points' => [
            'اختر خلاطات ومحبس زاوية من النحاس الأصلي المقاوم للصدأ والتكلس لتجنب ضعف ضغط المياه أو التآكل السريع.',
            'عند تركيب المراحيض المعلقة أو الشاور بوكس والمغاسل، يجب ضبط الميزان والعزل بالسيليكون المقاوم للفطريات بدقة لمنع أي خرير مياه.',
            'في الفلل والمنازل متعددة الأدوار بالكويت، اختيار مضخة مياه مناسبة مع أوتوماتيك أصلي يضمن ضغط مياه ثابتاً في جميع الحمامات والمطابخ.',
            'الاعتماد على فني صحي محترف لتركيب الأدوات الصحية يضمن اختبار الضغط والتصريف قبل التسليم ويوفر عليك تكاليف الصيانة المتكررة.',
        ],
    ],
];

$page_meta = [
    'title' => 'مقالات ونصائح تسليك المجاري والأدوات الصحية الكويت ' . PHONE_DISPLAY . ' | كوكب الشرق',
    'description' => 'اتصل الآن ' . PHONE_DISPLAY . ' — دليلك الشامل لنصائح تسليك مجاري المطابخ والحمامات، تنظيف جورة السرداب، واختيار وتركيب الأدوات الصحية في الكويت بدون تكسير.',
    'keywords' => 'نصائح تسليك مجاري الكويت, تسليك بالوعة المطبخ من الدهون, تنظيف جورة السرداب الكويت, التخلص من رائحة المجاري, دليل تركيب ادوات صحية الكويت, فني صحي الكويت',
    'path' => '/articles.php',
    'breadcrumbs' => [
        ['name' => 'الرئيسية', 'path' => '/'],
        ['name' => 'المقالات والنصائح', 'path' => '/articles.php'],
    ],
];

require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-banner">
        <div class="container">
            <nav class="breadcrumb" aria-label="مسار الصفحة">
                <a href="index.php">الرئيسية</a>
                <span aria-hidden="true">/</span>
                <span>المقالات والنصائح</span>
            </nav>
            <span class="section-tag">دليل الخبراء لأهالي الكويت</span>
            <h1>مقالات ونصائح تسليك المجاري وتركيب الأدوات الصحية</h1>
            <p>إرشادات عملية من فنيي <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?> لحماية منزلك من انسداد البلاعات وتسريبات المياه في الكويت.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="articles-stack">
                <?php foreach ($articles_list as $article): ?>
                    <article class="article-card reveal" id="<?= htmlspecialchars($article['id'], ENT_QUOTES, 'UTF-8') ?>">
                        <div class="article-meta">
                            <span class="section-tag"><?= htmlspecialchars($article['tag'], ENT_QUOTES, 'UTF-8') ?></span>
                            <time datetime="<?= htmlspecialchars($article['date'], ENT_QUOTES, 'UTF-8') ?>">تحديث <?= htmlspecialchars($article['date'], ENT_QUOTES, 'UTF-8') ?></time>
                        </div>
                        <h2><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="article-summary"><?= htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                        <ul class="check-list">
                            <?php foreach ($article['points'] as $pt): ?>
                                <li><?= htmlspecialchars($pt, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="article-cta">
                            <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta">اتصل بفني طوارئ: <?= PHONE_DISPLAY ?></a>
                            <a href="services.php" class="btn btn-outline-dark">استعرض خدماتنا</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="other-govs-box reveal">
                <h3>نخدم جميع محافظات الكويت على مدار 24 ساعة:</h3>
                <div class="other-govs-links">
                    <?php foreach ($kuwait_governorates as $gov): ?>
                        <a href="<?= htmlspecialchars($gov['id'], ENT_QUOTES, 'UTF-8') ?>.php" class="gov-link-pill">
                            تسليك مجاري <?= htmlspecialchars(str_replace('محافظة ', '', $gov['name']), ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
