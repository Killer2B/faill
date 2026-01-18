    </main>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <h4>عن المنصة</h4>
                    <p>منصة احترافية لعرض خدمات تطوير المواقع من المستوى المبتدئ حتى المتقدم، مع أمثلة عملية حية.</p>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-section">
                    <h4>روابط سريعة</h4>
                    <ul>
                        <li><a href="/">الرئيسية</a></li>
                        <li><a href="/levels">المستويات</a></li>
                        <li><a href="/about">من نحن</a></li>
                        <li><a href="/contact">تواصل معنا</a></li>
                    </ul>
                </div>
                
                <!-- Categories -->
                <div class="footer-section">
                    <h4>الفئات</h4>
                    <ul>
                        <li><a href="/beginner">المستوى المبتدئ</a></li>
                        <li><a href="/intermediate">المستوى المتوسط</a></li>
                        <li><a href="/advanced">المستوى المتقدم</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="footer-section">
                    <h4>تواصل معنا</h4>
                    <ul>
                        <li>البريد الإلكتروني: info@example.com</li>
                        <li>الهاتف: +966 XX XXX XXXX</li>
                        <li>الموقع: المملكة العربية السعودية</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script src="/assets/js/main.js"></script>
    
    <!-- Additional page-specific scripts -->
    <?php if (isset($pageScripts)): ?>
        <?= $pageScripts ?>
    <?php endif; ?>
</body>
</html>
