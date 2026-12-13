    <!-- الفوتر -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <strong><?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?></strong>
                    <p>الشركة الرائدة في تسليك المجاري والبلاعات وتركيب الأدوات الصحية وتنظيف جورة السرداب وكشف الانسداد بالكاميرا في جميع أنحاء دولة الكويت على مدار 24 ساعة.</p>
                </div>
                <div class="footer-badges">
                    <span class="badge-pill">خدمة 24 ساعة</span>
                    <span class="badge-pill">بدون تكسير</span>
                    <span class="badge-pill">جميع مناطق الكويت</span>
                </div>
            </div>

            <div class="footer-col">
                <h3>روابط سريعة</h3>
                <ul class="footer-links">
                    <li><a href="index.php">الرئيسية</a></li>
                    <li><a href="services.php">خدمات تسليك المجاري والأدوات الصحية</a></li>
                    <li><a href="articles.php">المقالات والنصائح</a></li>
                    <li><a href="index.php#areas">مناطق التغطية في الكويت</a></li>
                    <li><a href="index.php#faq">الأسئلة الشائعة</a></li>
                    <li><a href="contact.php">طلب فني طوارئ</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h3>محافظات الكويت</h3>
                <ul class="footer-links">
                    <?php foreach ($kuwait_governorates as $gov): ?>
                        <li><a href="<?= htmlspecialchars($gov['id'], ENT_QUOTES, 'UTF-8') ?>.php">تسليك مجاري <?= htmlspecialchars(str_replace('محافظة ', '', $gov['name']), ENT_QUOTES, 'UTF-8') ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="footer-col">
                <h3>طوارئ 24 ساعة</h3>
                <p class="footer-contact-note">نصلك أينما كنت في الكويت خلال 30 دقيقة.</p>
                <div class="footer-actions">
                    <a href="tel:<?= PHONE_RAW ?>" class="btn btn-cta btn-block">اتصال مباشر: <?= PHONE_DISPLAY ?></a>
                    <a href="<?= htmlspecialchars(whatsapp_url(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-whatsapp btn-block">تواصل عبر واتساب</a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container footer-bottom-inner">
                <p>&copy; <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME, ENT_QUOTES, 'UTF-8') ?> - جميع الحقوق محفوظة | خدمة تسليك مجاري في الكويت وتركيب أدوات صحية</p>
            </div>
        </div>
    </footer>

    <!-- أزرار التواصل العائمة السريعة -->
    <div class="floating-actions" aria-label="أزرار الطوارئ السريعة">
        <a href="<?= htmlspecialchars(whatsapp_url(), ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="fab fab-whatsapp" aria-label="تواصل واتساب">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.516.078-1.172.109-1.891-.125-.438-.141-1-.328-1.719-.641-3.016-1.297-4.984-4.344-5.141-4.547-.141-.203-1.219-1.625-1.219-3.094 0-1.469.766-2.188 1.047-2.5.281-.297.609-.375.813-.375.203 0 .406.016.578.016.188 0 .438-.078.688.516.25.609.859 2.094.938 2.25.078.156.125.344.016.547-.109.203-.156.344-.313.516-.156.188-.328.406-.469.547-.156.156-.313.328-.141.641.188.313.813 1.344 1.75 2.172 1.203 1.078 2.219 1.406 2.531 1.563.313.156.5.125.688-.078.188-.219.797-.922 1.016-1.234.203-.313.422-.266.703-.156.281.094 1.797.844 2.109 1 .313.156.516.234.594.359.078.141.078.797-.172 1.5z"/></svg>
            <span>واتساب</span>
        </a>
        <a href="tel:<?= PHONE_RAW ?>" class="fab fab-call" aria-label="اتصال فوري">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.62 10.79a15.053 15.053 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1C10.61 21 3 13.39 3 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.25 1.01l-2.2 2.2z"/></svg>
            <span>اتصل الآن</span>
        </a>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
