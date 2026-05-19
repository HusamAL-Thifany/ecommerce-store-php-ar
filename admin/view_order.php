<?php
// admin/view_order.php
require_once __DIR__ . '/../includes/header.php';
if (!isAdmin()) {
    redirect('../login.php');
}

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$order = null;
$orderDetails = [];
$customer = null;

if (!$orderId) {
    echo "<div class='admin-content'><p class='error-message'>معرف الطلب غير صالح.</p></div>";
    require_once __DIR__ . '/../includes/footer.php'; // قد لا نحتاج الفوتر الكامل هنا، راجع هيكل Admin Dashboard
    exit();
}

try {
    // جلب تفاصيل الطلب
    $stmt = $pdo->prepare("SELECT o.*, u.username, u.email, u.address AS user_address FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();

    if (!$order) {
        echo "<div class='admin-content'><p class='error-message'>لم يتم العثور على الطلب.</p></div>";
        require_once __DIR__ . '/../includes/footer.php';
        exit();
    }

    // جلب تفاصيل المنتجات في الطلب
    $stmt = $pdo->prepare("
        SELECT od.*, p.name, p.image 
        FROM order_details od 
        JOIN products p ON od.product_id = p.id 
        WHERE od.order_id = ?
    ");
    $stmt->execute([$orderId]);
    $orderDetails = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "<div class='admin-content'><p class='error-message'>خطأ في قاعدة البيانات: " . $e->getMessage() . "</p></div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit();
}

// معالجة تحديث حالة الطلب من هذه الصفحة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order_status'])) {
    $newStatus = sanitizeInput($_POST['status']);
    $allowedStatuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    if (in_array($newStatus, $allowedStatuses)) {
        try {
            $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $orderId]);
            $order['status'] = $newStatus; // تحديث حالة الطلب المعروضة فورًا
            $message = "تم تحديث حالة الطلب بنجاح.";
        } catch (PDOException $e) {
            $error = "خطأ في تحديث حالة الطلب: " . $e->getMessage();
        }
    } else {
        $error = "حالة طلب غير صالحة.";
    }
}
?>

<style>
    /* يجب أن تكون هذه الأنماط موجودة في admin.css */
    .admin-dashboard {
        display: flex;
        min-height: 80vh;
    }
    .admin-content {
        flex-grow: 1;
        padding: 30px;
        background: var(--light-bg);
    }
    .order-details-card {
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    .order-details-card h3 {
        color: var(--primary-color);
        margin-bottom: 20px;
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 10px;
    }
    .order-details-card p {
        margin-bottom: 10px;
        line-height: 1.8;
    }
    .order-details-card strong {
        color: var(--dark-text);
    }
    .order-items-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .order-items-table th, .order-items-table td {
        border: 1px solid var(--border-color);
        padding: 10px;
        text-align: right; /* Adjust for RTL */
    }
    .order-items-table th {
        background: var(--primary-color);
        color: #fff;
    }
    .order-items-table td img {
        width: 60px;
        height: 60px;
        object-fit: contain;
    }
    .order-summary-footer {
        text-align: left; /* Adjust for RTL */
        margin-top: 20px;
        font-size: 1.1rem;
    }
    .order-summary-footer .total {
        font-size: 1.5rem;
        color: var(--danger-color);
        font-weight: bold;
    }
</style>

<div class="admin-dashboard">
    <?php include __DIR__ . '/_admin_sidebar.php'; ?>

    <section class="admin-content">
        <h1>تفاصيل الطلب #<?php echo htmlspecialchars($order['id']); ?></h1>
        <p><a href="orders.php" class="btn btn-secondary"><i class="fas fa-arrow-right"></i> العودة إلى إدارة الطلبات</a></p>

        <?php if (isset($message)): ?>
            <p style="color: var(--success-color); text-align: center; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <p style="color: var(--danger-color); text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="order-details-card">
            <h3>معلومات الطلب</h3>
            <p><strong>رقم الطلب:</strong> <?php echo htmlspecialchars($order['id']); ?></p>
            <p><strong>تاريخ الطلب:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
            <p><strong>الحالة:</strong>
                <span style="font-weight: bold; color: <?php
                    switch ($order['status']) {
                        case 'pending': echo '#ffc107'; break; /* Warning */
                        case 'processing': echo '#17a2b8'; break; /* Info */
                        case 'shipped': echo '#007bff'; break; /* Primary */
                        case 'delivered': echo '#28a745'; break; /* Success */
                        case 'cancelled': echo '#dc3545'; break; /* Danger */
                        default: echo '#6c757d'; break; /* Secondary */
                    }
                ?>;"><?php echo htmlspecialchars($order['status']); ?></span>
            </p>
            <p><strong>الإجمالي الكلي:</strong> <?php echo number_format($order['total_amount'], 2); ?> ر.س</p>
            <p><strong>طريقة الدفع:</strong> <?php echo htmlspecialchars($order['payment_method'] == 'cash_on_delivery' ? 'الدفع عند الاستلام' : $order['payment_method']); ?></p>
            <p><strong>عنوان الشحن:</strong> <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
            <?php if (!empty($order['coupon_code'])): ?>
                <p><strong>كود الكوبون:</strong> <?php echo htmlspecialchars($order['coupon_code']); ?></p>
                <p><strong>مبلغ الخصم:</strong> <?php echo number_format($order['discount_amount'], 2); ?> ر.س</p>
            <?php endif; ?>

            <h4 style="margin-top: 25px; margin-bottom: 15px;">تحديث حالة الطلب:</h4>
            <form action="view_order.php?id=<?php echo $order['id']; ?>" method="POST" style="display: flex; gap: 10px; align-items: center;">
                <select name="status" style="padding: 8px; border-radius: 5px; border: 1px solid var(--border-color); flex-grow: 1;">
                    <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>قيد الانتظار</option>
                    <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>قيد المعالجة</option>
                    <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>تم الشحن</option>
                    <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>تم التسليم</option>
                    <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>ملغى</option>
                </select>
                <button type="submit" name="update_order_status" class="btn" style="padding: 8px 20px;">تحديث</button>
            </form>
        </div>

        <div class="order-details-card">
            <h3>معلومات العميل</h3>
            <p><strong>اسم المستخدم:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
            <p><strong>البريد الإلكتروني:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
            <p><strong>عنوان العميل (المسجل):</strong> <?php echo $order['user_address'] ? nl2br(htmlspecialchars($order['user_address'])) : 'غير متوفر'; ?></p>
        </div>

        <div class="order-details-card">
            <h3>المنتجات في الطلب</h3>
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th>صورة</th>
                        <th>المنتج</th>
                        <th>السعر (وحدة)</th>
                        <th>الكمية</th>
                        <th>الإجمالي الفرعي</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orderDetails)): ?>
                        <?php foreach ($orderDetails as $item): ?>
                            <tr>
                                <td><img src="../<?php echo $item['image'] ? htmlspecialchars($item['image']) : 'assets/img/product-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
                                <td><?php echo htmlspecialchars($item['name']); ?></td>
                                <td><?php echo number_format($item['price'], 2); ?> ر.س</td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ر.س</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">لا توجد منتجات في هذا الطلب.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="order-summary-footer">
                <p>الإجمالي الفرعي للمنتجات: <?php echo number_format($order['total_amount'] - $order['discount_amount'], 2); ?> ر.س</p>
                <p>الخصم: <?php echo number_format($order['discount_amount'], 2); ?> ر.س</p>
                <p>الشحن: غير محدد (يمكن تحديده في لوحة التحكم)</p>
                <p class="total">الإجمالي النهائي للطلب: <?php echo number_format($order['total_amount'], 2); ?> ر.س</p>
            </div>
        </div>
    </section>
</div>

<?php
// بما أننا نستخدم هيكل لوحة التحكم، يجب أن يتناسب إغلاق HTML معها
// في هذا المثال، نفترض أن footer.php سيغلق body و html.
// إذا كان admin/index.php يغلقها بنفسه، فقد تحتاج إلى تعديل هنا.
?>
<script src="../assets/js/jquery.min.js"></script>
</body>
</html>
