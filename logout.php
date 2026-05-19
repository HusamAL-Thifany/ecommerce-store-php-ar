<?php
// logout.php
session_start(); // تأكد من بدء الجلسة

// مسح جميع متغيرات الجلسة
$_SESSION = array();

// تدمير الجلسة
session_destroy();

// حذف كوكيز الجلسة
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// إعادة التوجيه إلى الصفحة الرئيسية
header("Location: index.php");
exit();
?>
