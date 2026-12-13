<?php
/**
 * ملف السيو المتقدم - يولد وسوم الميتا + Open Graph + البيانات المنظمة JSON-LD
 * مخصص لاستهداف البحث المحلي في دولة الكويت
 */

function render_seo_head($page_meta) {
    $title = htmlspecialchars($page_meta['title'], ENT_QUOTES, 'UTF-8');
    $description = htmlspecialchars($page_meta['description'], ENT_QUOTES, 'UTF-8');
    $keywords = htmlspecialchars($page_meta['keywords'], ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars(SITE_URL . ($page_meta['path'] ?? '/'), ENT_QUOTES, 'UTF-8');
    $og_image = htmlspecialchars(SITE_URL . '/assets/images/hero-bg.jpg', ENT_QUOTES, 'UTF-8');
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="google-site-verification" content="4sBrmqVYzgu1uXPXVU4ARGCAYG0W_nGGYyNREU464oU">

    <!-- السيو الأساسي -->
    <title><?= $title ?></title>
    <meta name="description" content="<?= $description ?>">
    <meta name="keywords" content="<?= $keywords ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="author" content="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="canonical" href="<?= $canonical ?>">
    <link rel="alternate" hreflang="ar-KW" href="<?= $canonical ?>">
    <link rel="alternate" hreflang="x-default" href="<?= $canonical ?>">
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">
    <link rel="shortcut icon" href="assets/images/favicon.svg">

    <!-- الاستهداف الجغرافي لدولة الكويت -->
    <meta name="geo.region" content="KW">
    <meta name="geo.placename" content="Kuwait">
    <meta name="geo.position" content="29.3759;47.9774">
    <meta name="ICBM" content="29.3759, 47.9774">
    <meta http-equiv="content-language" content="ar-KW">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_KW">
    <meta property="og:site_name" content="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= $title ?>">
    <meta property="og:description" content="<?= $description ?>">
    <meta property="og:url" content="<?= $canonical ?>">
    <meta property="og:image" content="<?= $og_image ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $title ?>">
    <meta name="twitter:description" content="<?= $description ?>">
    <meta name="twitter:image" content="<?= $og_image ?>">

    <!-- لون شريط المتصفح على الموبايل -->
    <meta name="theme-color" content="#E0F2FE">

    <?php
    // البيانات المنظمة JSON-LD (Plumber / LocalBusiness)
    $local_business_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Plumber',
        'name' => SITE_NAME,
        'alternateName' => 'شركة كوكب الشرق لتسليك المجاري وتركيب الأدوات الصحية في الكويت',
        'description' => $description,
        'url' => SITE_URL,
        'telephone' => PHONE_RAW,
        'email' => EMAIL_ADDRESS,
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => PHONE_RAW,
            'contactType' => 'customer service',
            'areaServed' => 'KW',
            'availableLanguage' => ['Arabic'],
        ],
        'image' => $og_image,
        'priceRange' => '$$',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'مدينة الكويت',
            'addressRegion' => 'الكويت',
            'addressCountry' => 'KW',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 29.3759,
            'longitude' => 47.9774,
        ],
        'areaServed' => [
            ['@type' => 'Country', 'name' => 'الكويت'],
            ['@type' => 'City', 'name' => 'العاصمة'],
            ['@type' => 'City', 'name' => 'حولي'],
            ['@type' => 'City', 'name' => 'الفروانية'],
            ['@type' => 'City', 'name' => 'الأحمدي'],
            ['@type' => 'City', 'name' => 'الجهراء'],
            ['@type' => 'City', 'name' => 'مبارك الكبير'],
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
            'opens' => '00:00',
            'closes' => '23:59',
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'خدمات تسليك المجاري في الكويت وتركيب الأدوات الصحية',
            'itemListElement' => [
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'تسليك مجاري في الكويت بالضغط العالي']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'تركيب الأدوات الصحية في الكويت']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'كشف انسداد المواسير بالكاميرا']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'تنظيف وسحب جورة السرداب']],
                ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'تركيب مضخات الجورة وعقود الصيانة']],
            ],
        ],
    ];
    ?>
    <script type="application/ld+json"><?= json_encode($local_business_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php
    // سكيما الموقع WebSite
    $website_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => SITE_NAME,
        'url' => SITE_URL,
        'inLanguage' => 'ar-KW',
    ];
    ?>
    <script type="application/ld+json"><?= json_encode($website_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
    <?php
    // سكيما مسار التنقل BreadcrumbList إذا كانت الصفحة فرعية
    if (!empty($page_meta['breadcrumbs'])) {
        $breadcrumb_items = [];
        foreach ($page_meta['breadcrumbs'] as $index => $crumb) {
            $breadcrumb_items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $crumb['name'],
                'item' => SITE_URL . $crumb['path'],
            ];
        }
        $breadcrumb_schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $breadcrumb_items,
        ];
        ?>
        <script type="application/ld+json"><?= json_encode($breadcrumb_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
        <?php
    }
    // إضافة سكيمة الأسئلة الشائعة في الصفحة الرئيسية إذا كانت متاحة
    if (!empty($page_meta['faqs'])) {
        $faq_entities = [];
        foreach ($page_meta['faqs'] as $faq) {
            $faq_entities[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }
        $faq_schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faq_entities,
        ];
        ?>
        <script type="application/ld+json"><?= json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
        <?php
    }
}
