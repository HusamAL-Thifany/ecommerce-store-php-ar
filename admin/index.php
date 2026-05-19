<?php
// admin/index.php

// تعيين هذا المتغير قبل تضمين header.php لإخبار الهيدر بأننا في لوحة المدير
$is_admin_panel = true;

require_once __DIR__ . '/../includes/header.php'; // يتضمن db.php و functions.php ويبدأ الجلسة

// التحقق من صلاحيات المدير: إذا لم يكن المستخدم مديراً، يتم توجيهه إلى صفحة تسجيل الدخول.
if (!isAdmin()) {
    redirect('../login.php');
}

// جلب بعض الإحصائيات لعرضها في لوحة المعلومات
try {
    // إجمالي عدد المنتجات
    $totalProductsStmt = $pdo->query("SELECT COUNT(*) FROM products");
    $totalProducts = $totalProductsStmt->fetchColumn();

    // إجمالي عدد الطلبات
    $totalOrdersStmt = $pdo->query("SELECT COUNT(*) FROM orders");
    $totalOrders = $totalOrdersStmt->fetchColumn();

    // عدد الطلبات التي لا تزال "قيد الانتظار"
    $pendingOrdersStmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
    $pendingOrders = $pendingOrdersStmt->fetchColumn();

    // إجمالي عدد العملاء (المستخدمين الذين دورهم 'customer')
    $totalUsersStmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
    $totalUsers = $totalUsersStmt->fetchColumn();

} catch (PDOException $e) {
    // في حالة حدوث خطأ في قاعدة البيانات، يتم تعيين القيم إلى 'N/A' (غير متوفر)
    error_log("Database error in admin/index.php: " . $e->getMessage()); // تسجيل الخطأ للمراجعة
    $totalProducts = $totalOrders = $pendingOrders = $totalUsers = 'N/A';
}
?>

<div class="admin-dashboard">
    <?php include __DIR__ . '/_admin_sidebar.php'; ?> <section class="admin-content">
        <h1>مرحباً بك يا مدير!</h1>
        <p>هنا يمكنك إدارة جميع جوانب متجرك الإلكتروني.</p>

        <div class="admin-cards">
            <div class="admin-card">
                <h4>إجمالي المنتجات</h4>
                <div class="count"><?php echo $totalProducts; ?></div>
            </div>
            <div class="admin-card">
                <h4>إجمالي الطلبات</h4>
                <div class="count"><?php echo $totalOrders; ?></div>
            </div>
            <div class="admin-card">
                <h4>طلبات قيد الانتظار</h4>
                <div class="count"><?php echo $pendingOrders; ?></div>
            </div>
            <div class="admin-card">
                <h4>إجمالي العملاء</h4>
                <div class="count"><?php echo $totalUsers; ?></div>
            </div>
        </div>

        </section>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php'; // تضمين ملف الفوتر لإغلاق عناصر HTML
?>
