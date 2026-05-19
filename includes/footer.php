<?php
// includes/footer.php
// تحديد ما إذا كانت الصفحة جزءاً من لوحة تحكم المدير
// $is_admin_panel يجب أن يتم تعريفه في header.php
if (!isset($is_admin_panel)) {
    $is_admin_panel = (basename(dirname($_SERVER['PHP_SELF'])) == 'admin');
}
?>
    <?php if (!$is_admin_panel): // عرض الفوتر فقط في الواجهة الأمامية ?>
        </main>
        <footer class="footer">
            <div class="container">
                <div class="footer-links">
                    <ul>
                        <li><a href="#">من نحن</a></li>
                        <li><a href="#">سياسة الخصوصية</a></li>
                        <li><a href="#">الشروط والأحكام</a></li>
                        <li><a href="#">الأسئلة الشائعة</a></li>
                    </ul>
                </div>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
                <p>&copy; <?php echo date("Y"); ?> متجر إلكتروني صغير. جميع الحقوق محفوظة.</p>
            </div>
        </footer>

        <script src="assets/js/jquery-3.7.1.min.js"></script>
        <script src="assets/js/main.js"></script>
    <?php endif; // نهاية عرض الفوتر ?>
</body>
</html>
