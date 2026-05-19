<?php
require_once 'includes/header.php'; // يتضمن db.php و functions.php و يبدأ الجلسة

if (!isLoggedIn()) {
    redirect('login.php');
}

$orderId = filter_input(INPUT_GET, 'order_id', FILTER_VALIDATE_INT);
$order = null;
$orderDetails = [];

if ($orderId) {
    try {
        // جلب تفاصيل الطلب
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$orderId, $_SESSION['user_id']]);
        $order = $stmt->fetch();

        // جلب تفاصيل المنتجات في الطلب
        if ($order) {
            $stmt = $pdo->prepare("
                SELECT od.*, p.name, p.image 
                FROM order_details od 
                JOIN products p ON od.product_id = p.id 
                WHERE od.order_id = ?
            ");
            $stmt->execute([$orderId]);
            $orderDetails = $stmt->fetchAll();
        }
    } catch (PDOException $e) {
        // يمكنك تسجيل الخطأ هنا
        $order = null; // للتأكد من أننا لا نعرض بيانات خاطئة
    }
}
?>

<div class="container" style="max-width: 700px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
    <?php if ($order): ?>
        <i class="fas fa-check-circle" style="font-size: 80px; color: var(--success-color); margin-bottom: 20px;"></i>
        <h2 style="color: var(--success-color); margin-bottom: 15px;">تم تأكيد طلبك بنجاح!</h2>
        <p style="font-size: 1.1rem; margin-bottom: 20px;">شكراً لك على تسوقك من متجرنا. سيتم معالجة طلبك قريباً.</p>
        <p style="font-size: 1.2rem; font-weight: bold; margin-bottom: 30px;">رقم الطلب: <span style="color: var(--primary-color);"><?php echo htmlspecialchars($order['id']); ?></span></p>

        <div style="text-align: right; margin-bottom: 20px;">
            <h3>ملخص المنتجات:</h3>
            <ul style="list-style-type: none; padding: 0;">
                <?php foreach ($orderDetails as $item): ?>
                    <li style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #eee;">
                        <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span><?php echo number_format($item['price'] * $item['quantity'], 2); ?> ر.س</span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <p style="font-size: 1.2rem; font-weight: bold; margin-top: 20px;">
                الإجمالي المدفوع: <span style="color: var(--primary-color);"><?php echo number_format($order['total_amount'], 2); ?> ر.س</span>
            </p>
        </div>

        <div style="margin-top: 30px;">
            <a href="index.php" class="btn">العودة إلى الصفحة الرئيسية</a>
            </div>
    <?php else: ?>
        <i class="fas fa-exclamation-triangle" style="font-size: 80px; color: var(--danger-color); margin-bottom: 20px;"></i>
        <h2 style="color: var(--danger-color); margin-bottom: 15px;">عذراً، لم يتم العثور على تفاصيل الطلب.</h2>
        <p>يرجى التأكد من صحة رابط الطلب أو مراجعة <a href="login.php">حسابك</a>.</p>
        <a href="index.php" class="btn" style="margin-top: 20px;">العودة للصفحة الرئيسية</a>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>
