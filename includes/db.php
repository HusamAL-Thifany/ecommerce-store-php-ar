<?php
// includes/db.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // اسم المستخدم الافتراضي لـ XAMPP/MAMP
define('DB_PASS', '');     // كلمة المرور الافتراضية لـ XAMPP/MAMP (فارغة)
define('DB_NAME', 'small_e_commerce');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    // تعيين وضع الأخطاء (Errors Mode) لتسهيل التصحيح
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // تعيين وضع جلب النتائج الافتراضي إلى ARRAY
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>
