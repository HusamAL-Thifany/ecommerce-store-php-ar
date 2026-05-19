<?php
// admin/_admin_sidebar.php
// لا يتضمن header.php أو functions.php أو db.php هنا،
// بل يفترض أنه تم تضمينهم في الملف الرئيسي الذي يستدعيه.
?>
<aside class="admin-sidebar">
    <h2>لوحة تحكم المدير</h2>
    <ul>
        <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><i class="fas fa-tachometer-alt"></i> لوحة المعلومات</a></li>
        <li><a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>"><i class="fas fa-box"></i> إدارة المنتجات</a></li>
        <li><a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>"><i class="fas fa-receipt"></i> إدارة الطلبات</a></li>
        <li><a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>"><i class="fas fa-users"></i> إدارة العملاء</a></li>
        <li><a href="../index.php"><i class="fas fa-store"></i> العودة للمتجر</a></li>
        <li><a href="../logout.php"><i class="fas fa-sign-out-alt"></i> تسجيل الخروج</a></li>
    </ul>
</aside>
