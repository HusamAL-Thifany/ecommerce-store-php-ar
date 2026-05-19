<?php
require_once 'includes/header.php'; // يتضمن db.php و functions.php و يبدأ الجلسة

if (!isLoggedIn()) {
    echo "<div class='container' style='text-align: center; margin-top: 50px;'><p>يرجى <a href='login.php'>تسجيل الدخول</a> لعرض سلة التسوق الخاصة بك.</p></div>";
    require_once 'includes/footer.php';
    exit();
}

$userId = $_SESSION['user_id'];
$cartItems = getCartItems($userId);
$cartTotal = calculateCartTotal($userId);

// معالجة تحديث الكمية أو حذف المنتج (عبر AJAX أو POST عادي)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $newQuantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

        if ($productId && $newQuantity !== false && $newQuantity >= 0) {
            try {
                // التحقق من المخزون قبل التحديث
                $product = getProductById($productId);
                if ($product && $newQuantity > $product['stock']) {
                     // يمكنك إضافة رسالة خطأ هنا أو إرجاع استجابة AJAX خطأ
                    echo "<p class='error-message' style='text-align: center;'>الكمية المطلوبة من " . htmlspecialchars($product['name']) . " أكبر من المتوفرة في المخزون.</p>";
                    $newQuantity = $product['stock']; // تحديد الكمية القصوى المتاحة
                }

                if ($newQuantity == 0) {
                    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
                    $stmt->execute([$userId, $productId]);
                } else {
                    $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
                    $stmt->execute([$newQuantity, $userId, $productId]);
                }
                // تحديث البيانات بعد التغيير
                $cartItems = getCartItems($userId);
                $cartTotal = calculateCartTotal($userId);
            } catch (PDOException $e) {
                echo "<p class='error-message'>خطأ في تحديث السلة: " . $e->getMessage() . "</p>";
            }
        }
    } elseif (isset($_POST['remove_item'])) {
        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        if ($productId) {
            try {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
                $stmt->execute([$userId, $productId]);
                // تحديث البيانات بعد الحذف
                $cartItems = getCartItems($userId);
                $cartTotal = calculateCartTotal($userId);
            } catch (PDOException $e) {
                echo "<p class='error-message'>خطأ في حذف المنتج: " . $e->getMessage() . "</p>";
            }
        }
    }
     // For AJAX requests, you might want to echo JSON response here and exit.
     // For full page reload, simply refresh the variables.
}
?>

<h2 style="text-align: center; margin-bottom: 20px;">سلة التسوق الخاصة بك</h2>

<?php if (empty($cartItems)): ?>
    <div class="container" style="text-align: center; margin-top: 50px;">
        <p>عربة التسوق فارغة حالياً.</p>
        <a href="index.php" class="btn" style="margin-top: 20px;">العودة للتسوق</a>
    </div>
<?php else: ?>
    <form action="cart.php" method="POST">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>المنتج</th>
                    <th>الاسم</th>
                    <th>السعر</th>
                    <th>الكمية</th>
                    <th>الإجمالي الفرعي</th>
                    <th>الإجراء</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td><img src="<?php echo $item['image'] ? htmlspecialchars($item['image']) : 'assets/img/product-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo number_format($item['price'], 2); ?> ر.س</td>
                        <td>
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo getProductById($item['product_id'])['stock']; ?>" class="cart-quantity-input" data-product-id="<?php echo $item['product_id']; ?>" style="width: 70px;">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <button type="submit" name="update_quantity" class="btn" style="padding: 5px 10px; margin-right: 5px;">تحديث</button>
                        </td>
                        <td><?php echo number_format($item['quantity'] * $item['price'], 2); ?> ر.س</td>
                        <td>
                            <button type="submit" name="remove_item" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج من السلة؟');">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </form>

    <div class="cart-total">
        <p>إجمالي السلة: <span class="total-amount"><?php echo number_format($cartTotal, 2); ?> ر.س</span></p>
        <div class="coupon-section" style="margin-top: 15px;">
            <input type="text" placeholder="أدخل كوبون الخصم" style="padding: 8px; border: 1px solid var(--border-color); border-radius: 5px;">
            <button class="btn" style="padding: 8px 15px; margin-right: 5px;">تطبيق الكوبون</button>
        </div>
    </div>

    <div class="cart-actions">
        <a href="index.php" class="btn btn-secondary">متابعة التسوق</a>
        <a href="checkout.php" class="btn btn-success">متابعة الدفع <i class="fas fa-arrow-left"></i></a>
    </div>
<?php endif; ?>

<?php
require_once 'includes/footer.php';
?>
