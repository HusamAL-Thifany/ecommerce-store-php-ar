<?php
// admin/users.php
require_once __DIR__ . '/../includes/header.php';
if (!isAdmin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// معالجة حذف المستخدم
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_id'])) {
    $deleteId = filter_input(INPUT_GET, 'delete_id', FILTER_VALIDATE_INT);
    if ($deleteId && $deleteId != $_SESSION['user_id']) { // لا تسمح للمدير بحذف نفسه
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$deleteId]);
            $message = "تم حذف المستخدم بنجاح.";
        } catch (PDOException $e) {
            $error = "خطأ في حذف المستخدم: " . $e->getMessage();
        }
    } else {
        $error = "لا يمكنك حذف هذا المستخدم أو معرف المستخدم غير صالح.";
    }
}

// جلب المستخدمين للعرض
try {
    $users = $pdo->query("SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC")->fetchAll();
} catch (PDOException $e) {
    $users = [];
    $error = "خطأ في جلب المستخدمين: " . $e->getMessage();
}
?>

<div class="admin-dashboard">
    <?php include __DIR__ . '/_admin_sidebar.php'; ?>

    <section class="admin-content">
        <h1>إدارة العملاء</h1>

        <?php if ($message): ?>
            <p style="color: var(--success-color); text-align: center; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p style="color: var(--danger-color); text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="users-table">
            <h3>قائمة المستخدمين</h3>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>المعرف</th>
                        <th>اسم المستخدم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الدور</th>
                        <th>تاريخ التسجيل</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo $user['role'] == 'admin' ? 'مدير' : 'عميل'; ?></td>
                                <td><?php echo $user['created_at']; ?></td>
                                <td>
                                    <?php if ($user['id'] != $_SESSION['user_id']): // لا تسمح للمدير بحذف نفسه ?>
                                        <a href="users.php?delete_id=<?php echo $user['id']; ?>" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');"><i class="fas fa-trash"></i> حذف</a>
                                    <?php else: ?>
                                        <span style="color: #6c757d;"> (أنت) </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">لا توجد مستخدمون حالياً.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php
// تذييل مخصص أو إغلاق يدوي
?>
<script src="../assets/js/jquery.min.js"></script>
</body>
</html>
