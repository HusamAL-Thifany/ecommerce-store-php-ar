<?php
require_once 'includes/header.php'; // يتضمن db.php و functions.php و يبدأ الجلسة

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = null;

if ($productId) {
    $product = getProductById($productId);
}

if (!$product) {
    echo "<div class='container'><p class='error-message' style='text-align: center; margin-top: 50px; font-size: 1.2rem;'>عذراً، المنتج المطلوب غير موجود.</p></div>";
    require_once 'includes/footer.php';
    exit();
}
?>

<section class="product-details">
    <div class="product-image-gallery">
        <img src="<?php echo $product['image'] ? htmlspecialchars($product['image']) : 'assets/img/product-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
    <div class="product-info">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="price"><?php echo number_format($product['price'], 2); ?> ر.س</p>
        <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>

        <div class="add-to-cart-section">
            <label for="quantity">الكمية:</label>
            <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
            <button class="btn add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                <i class="fas fa-shopping-cart"></i> أضف إلى السلة
            </button>
            <?php if ($product['stock'] < 5 && $product['stock'] > 0): ?>
                <p style="color: var(--danger-color); font-weight: bold;">لم يتبق سوى <?php echo $product['stock']; ?> قطعة في المخزون!</p>
            <?php elseif ($product['stock'] == 0): ?>
                <p style="color: var(--danger-color); font-weight: bold;">نفد المخزون!</p>
            <?php endif; ?>
        </div>

        <div class="user-reviews">
            <h3>تقييمات العملاء</h3>
            <p>لا توجد تقييمات لهذا المنتج بعد.</p>
            <h4>أضف تقييمك:</h4>
            <form action="#" method="POST"> <div class="form-group">
                    <label for="rating">تقييمك:</label>
                    <select id="rating" name="rating">
                        <option value="5">5 نجوم - ممتاز</option>
                        <option value="4">4 نجوم - جيد جداً</option>
                        <option value="3">3 نجوم - جيد</option>
                        <option value="2">2 نجوم - مقبول</option>
                        <option value="1">1 نجمة - سيء</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="review_comment">تعليقك:</label>
                    <textarea id="review_comment" name="review_comment" rows="4"></textarea>
                </div>
                <button type="submit" class="btn">إرسال التقييم</button>
            </form>
        </div>
    </div>
</section>

<section class="suggested-products" style="margin-top: 40px;">
    <h2>منتجات قد تعجبك أيضاً</h2>
    <div class="product-grid">
        <?php
        // مثال: جلب منتجات من نفس الفئة (باستثناء المنتج الحالي)
        try {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
            $stmt->execute([$product['category'], $product['id']]);
            $suggestedProducts = $stmt->fetchAll();

            if (!empty($suggestedProducts)):
                foreach ($suggestedProducts as $s_product): ?>
                    <div class="product-card">
                        <a href="product.php?id=<?php echo $s_product['id']; ?>">
                            <img src="<?php echo $s_product['image'] ? htmlspecialchars($s_product['image']) : 'assets/img/product-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($s_product['name']); ?>">
                            <h3><?php echo htmlspecialchars($s_product['name']); ?></h3>
                        </a>
                        <p class="price"><?php echo number_format($s_product['price'], 2); ?> ر.س</p>
                        <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-cart"></i> أضف إلى السلة
                        </button>
                    </div>
                <?php endforeach;
            else: ?>
                <p style="text-align: center; width: 100%;">لا توجد منتجات مقترحة حالياً.</p>
            <?php endif;
        } catch (PDOException $e) {
            echo "<p class='error-message'>خطأ في جلب المنتجات المقترحة: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
