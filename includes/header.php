<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/seo.php';
?>
<!DOCTYPE html>
<html lang="ar-KW" dir="rtl">
<head>
    <?php render_seo_head($page_meta); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Reem+Kufi:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- شريط التنقل العلوي -->
    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="index.php" class="brand" aria-label="<?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?>">
                <span class="brand-icon" aria-hidden="true">
                    <svg viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="kawkabOrb" x1="8" y1="8" x2="48" y2="48" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#38BDF8"/>
                                <stop offset="100%" stop-color="#0284C7"/>
                            </linearGradient>
                            <linearGradient id="kawkabRing" x1="6" y1="20" x2="50" y2="36" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#7DD3FC"/>
                                <stop offset="100%" stop-color="#0EA5E9"/>
                            </linearGradient>
                        </defs>
                        <!-- الدائرة المضيئة الأساسية -->
                        <circle cx="28" cy="28" r="22" fill="url(#kawkabOrb)"/>
                        <!-- حلقة المدار المائلة (كوكب الشرق) -->
                        <ellipse cx="28" cy="28" rx="26" ry="9.5" transform="rotate(-22 28 28)" stroke="url(#kawkabRing)" stroke-width="2.4"/>
                        <!-- قطرة الماء النقية في المركز -->
                        <path d="M28 14C28 14 20 23.2 20 29C20 33.42 23.58 37 28 37C32.42 37 36 33.42 36 29C36 23.2 28 14 28 14Z" fill="#FFFFFF"/>
                        <!-- لمعة موجة داخل القطرة -->
                        <path d="M24 30.5C25.5 29 27.5 31.5 29.5 30C31 28.8 32 30 32.5 31" stroke="#0EA5E9" stroke-width="2" stroke-linecap="round"/>
                        <!-- نجمة كوكب الشرق الساطعة -->
                        <path d="M43 11L44.4 14.6L48 16L44.4 17.4L43 21L41.6 17.4L38 16L41.6 14.6L43 11Z" fill="#38BDF8" stroke="#FFFFFF" stroke-width="1"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <strong><?= htmlspecialchars(SITE_SHORT_NAME, ENT_QUOTES, 'UTF-8') ?></strong>
                    <small><?= htmlspecialchars(SITE_SUBTITLE, ENT_QUOTES, 'UTF-8') ?></small>
                </span>
            </a>

            <nav class="main-nav" id="mainNav" aria-label="التنقل الرئيسي">
                <a href="index.php" class="nav-link <?= is_active_page('index.php') ?>">الرئيسية</a>
                <a href="services.php" class="nav-link <?= is_active_page('services.php') ?>">خدماتنا</a>
                <a href="articles.php" class="nav-link <?= is_active_page('articles.php') ?>">المقالات</a>
                <a href="contact.php" class="nav-link <?= is_active_page('contact.php') ?>">تواصل معنا</a>
                <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta nav-cta">
                    <span class="pulse-dot" aria-hidden="true"></span>
                    اتصل الآن 24/7
                </a>
            </nav>

            <button class="menu-toggle" id="menuToggle" aria-label="فتح القائمة" aria-expanded="false" aria-controls="mainNav">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>
