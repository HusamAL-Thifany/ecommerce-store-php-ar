<?php
require_once 'includes/header.php'; // يتضمن db.php و functions.php و يبدأ الجلسة

if (!isLoggedIn()) {
    redirect('login.php?redirect=checkout.php'); // اطلب من المستخدم تسجيل الدخول أولاً
}

$userId = $_SESSION['user_id'];
$cartItems = getCartItems($userId);
$cartTotal = calculateCartTotal($userId);

if (empty($cartItems)) {
    echo "<div class='container' style='text-align: center; margin-top: 50px;'><p>لا توجد منتجات في سلة التسوق الخاصة بك لإتمام عملية الدفع.</p><a href='index.php' class='btn' style='margin-top: 20px;'>العودة للتسوق</a></div>";
    require_once 'includes/footer.php';
    exit();
}

$user = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    // يمكنك تسجيل الخطأ هنا
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $shippingAddress = sanitizeInput($_POST['shipping_address']);
    $paymentMethod = sanitizeInput($_POST['payment_method']);
    $couponCode = isset($_POST['coupon_code']) ? sanitizeInput($_POST['coupon_code']) : null;

    // يمكنك إضافة منطق التحقق من صحة الكوبون وتطبيق الخصم هنا
    $discountAmount = 0.00; // placeholder for actual discount logic

    if (empty($shippingAddress) || empty($paymentMethod)) {
        $error = "يرجى ملء جميع حقول الشحن والدفع.";
    } else {
        try {
            $pdo->beginTransaction(); // بدء معاملة قاعدة البيانات

            // 1. إنشاء الطلب في جدول `orders`
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, shipping_address, payment_method, coupon_code, discount_amount, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$userId, $cartTotal - $discountAmount, $shippingAddress, $paymentMethod, $couponCode, $discountAmount]);
            $orderId = $pdo->lastInsertId(); // الحصول على معرف الطلب الجديد

            // 2. إضافة تفاصيل المنتجات إلى جدول `order_details` وتحديث المخزون
            foreach ($cartItems as $item) {
                $productId = $item['product_id'];
                $quantity = $item['quantity'];
                $priceAtPurchase = $item['price']; // سعر المنتج وقت الشراء

                // إضافة تفاصيل الطلب
                $stmt = $pdo->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$orderId, $productId, $quantity, $priceAtPurchase]);

                // تحديث المخزون في جدول products
                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
                $stmt->execute([$quantity, $productId, $quantity]);

                // التحقق من أن التحديث تم بنجاح (عدد الصفوف المتأثرة)
                if ($stmt->rowCount() == 0) {
                    throw new Exception("فشل في تحديث المخزون للمنتج ID: " . $productId . ". ربما نفد المخزون.");
                }
            }

            // 3. مسح عربة التسوق بعد نجاح الطلب
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$userId]);

            $pdo->commit(); // تأكيد المعاملة

            redirect('order_confirmation.php?order_id=' . $orderId); // توجيه لصفحة تأكيد الطلب
            exit();

        } catch (Exception $e) {
            $pdo->rollBack(); // التراجع عن المعاملة في حالة حدوث خطأ
            $error = "حدث خطأ أثناء إتمام طلبك: " . $e->getMessage() . ". يرجى المحاولة مرة أخرى.";
        }
    }
}
?>

<h2 style="text-align: center; margin-bottom: 20px;">إتمام عملية الدفع</h2>

<?php if ($error): ?>
    <p style="color: var(--danger-color); text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
<?php endif; ?>

<div class="checkout-form" style="display: flex; gap: 30px; flex-wrap: wrap; justify-content: center;">
    <div class="shipping-info" style="flex: 2; min-width: 300px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <h3>معلومات الشحن</h3>
        <form action="checkout.php" method="POST">
            <div class="form-group">
                <label for="shipping_address">عنوان الشحن الكامل:</label>
                <textarea id="shipping_address" name="shipping_address" rows="4" required><?php echo $user['address'] ?? ''; ?></textarea>
            </div>
            <h3>خيارات الشحن</h3>
            <div class="form-group">
                <input type="radio" id="standard_shipping" name="shipping_option" value="standard" checked>
                <label for="standard_shipping">شحن قياسي (15.00 ر.س)</label><br>
                <input type="radio" id="express_shipping" name="shipping_option" value="express">
                <label for="express_shipping">شحن سريع (30.00 ر.س)</label>
            </div>

            <h3>طرق الدفع</h3>
            <div class="form-group">
                <input type="radio" id="cash_on_delivery" name="payment_method" value="cash_on_delivery" checked>
                <label for="cash_on_delivery">الدفع عند الاستلام</label><br>
                <input type="radio" id="credit_card" name="payment_method" value="credit_card" disabled>
                <label for="credit_card">بطاقة ائتمان (غير مفعل حالياً)</label>
            </div>

            <input type="hidden" name="coupon_code" value=""> <button type="submit" class="btn btn-success" style="width: 100%; padding: 15px;">
                تأكيد الطلب <i class="fas fa-check-circle"></i>
            </button>
        </form>
    </div>

    <div class="order-summary" style="flex: 1; min-width: 280px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <h3>ملخص طلبك</h3>
        <?php foreach ($cartItems as $item): ?>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                <span><?php echo number_format($item['quantity'] * $item['price'], 2); ?> ر.س</span>
            </div>
        <?php endforeach; ?>
        <hr style="margin: 15px 0;">
        <div style="display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 10px;">
            <span>الإجمالي الفرعي:</span>
            <span><?php echo number_format($cartTotal, 2); ?> ر.س</span>
        </div>
        <div style="display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 10px; color: var(--success-color);">
            <span>الخصم:</span>
            <span>0.00 ر.س</span>
        </div>
        <div style="display: flex; justify-content: space-between; font-weight: bold; margin-bottom: 10px;">
            <span>تكلفة الشحن:</span>
            <span>15.00 ر.س (قياسي)</span> </div>
        <hr style="margin: 15px 0;">
        <div style="display: flex; justify-content: space-between; font-size: 1.5rem; font-weight: bold; color: var(--primary-color);">
            <span>الإجمالي النهائي:</span>
            <span><?php echo number_format($cartTotal + 15.00, 2); ?> ر.س</span> </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>
