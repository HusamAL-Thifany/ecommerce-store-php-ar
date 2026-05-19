<?php
// admin/orders.php
require_once __DIR__ . '/../includes/header.php';
if (!isAdmin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// معالجة تحديث حالة الطلب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status'])) {
    $orderId = filter_input(INPUT_POST, 'order_id', FILTER_VALIDATE_INT);
    $newStatus = sanitizeInput($_POST['status']);

    $allowedStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if ($orderId && in_array($newStatus, $allowedStatuses)) {
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $orderId]);
            $message = "تم تحديث حالة الطلب #" . $orderId . " بنجاح.";
        } catch (PDOException $e) {
            $error = "خطأ في تحديث حالة الطلب: " . $e->getMessage();
        }
    } else {
        $error = "بيانات تحديث حالة الطلب غير صالحة.";
    }
}

// جلب الطلبات للعرض
try {
    $orders = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC")->fetchAll();
} catch (PDOException $e) {
    $orders = [];
    $error = "خطأ في جلب الطلبات: " . $e->getMessage();
}
?>

<div class="admin-dashboard">
    <?php include __DIR__ . '/_admin_sidebar.php'; ?>

    <section class="admin-content">
        <h1>إدارة الطلبات</h1>

        <?php if ($message): ?>
            <p style="color: var(--success-color); text-align: center; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p style="color: var(--danger-color); text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="orders-table">
            <h3>قائمة الطلبات</h3>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>تاريخ الطلب</th>
                        <th>الإجمالي</th>
                        <th>حالة الطلب</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><?php echo $order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo $order['order_date']; ?></td>
                                <td><?php echo number_format($order['total_amount'], 2); ?> ر.س</td>
                                <td>
                                    <form action="orders.php" method="POST" style="display: inline-flex; align-items: center; gap: 5px;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status" style="padding: 5px; border-radius: 5px; border: 1px solid var(--border-color);">
                                            <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>قيد الانتظار</option>
                                            <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>قيد المعالجة</option>
                                            <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>تم الشحن</option>
                                            <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>تم التسليم</option>
                                            <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>ملغى</option>
                                        </select>
                                        <button type="submit" name="update_order_status" class="btn" style="padding: 5px 10px;">تحديث</button>
                                    </form>
                                </td>
                                <td>
                                    <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn" style="padding: 5px 10px;"><i class="fas fa-eye"></i> عرض</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">لا توجد طلبات حالياً.</td>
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
<script src="../assets/js/jquery-3.7.1.min.js"></script>
</body>
</html>
