<?php
require_once 'includes/header.php'; // يتضمن db.php و functions.php و يبدأ الجلسة

// جلب المنتجات المميزة (مثلاً أحدث 8 منتجات)
try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
    $featuredProducts = $stmt->fetchAll();
} catch (PDOException $e) {
    $featuredProducts = [];
    echo "<p class='error-message'>خطأ في جلب المنتجات: " . $e->getMessage() . "</p>";
}
?>
<section class="hero-slider">
    <div class="slide">
        <h2>عروض رائعة هذا الأسبوع!</h2>
        <p>لا تفوت فرصة الحصول على أفضل المنتجات بأقل الأسعار.</p>
        <a href="#" class="btn">تسوق الآن</a>
    </div>
    </section>
    
<section class="featured-products">
    <h2>منتجات مميزة</h2>
    <div class="product-grid">
        <?php if (!empty($featuredProducts)): ?>
            <?php foreach ($featuredProducts as $product): ?>
                <div class="product-card">
                    <a href="product.php?id=<?php echo $product['id']; ?>">
                        <img src="<?php echo $product['image'] ? htmlspecialchars($product['image']) : 'assets/img/product-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    </a>
                    <p class="price"><?php echo number_format($product['price'], 2); ?> ر.س</p>
                    <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
    <i class="fas fa-shopping-cart"></i> أضف إلى السلة
</button>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>لا توجد منتجات لعرضها حاليًا.</p>
        <?php endif; ?>
    </div>
</section>

<section class="info-boxes container" style="display: flex; justify-content: space-around; padding: 30px 0;">
    <div style="text-align: center; flex: 1;">
        <i class="fas fa-truck fa-3x" style="color: var(--primary-color); margin-bottom: 10px;"></i>
        <h3>شحن سريع ومجاني</h3>
        <p>استمتع بتوصيل منتجاتك لباب منزلك.</p>
    </div>
    <div style="text-align: center; flex: 1;">
        <i class="fas fa-undo-alt fa-3x" style="color: var(--primary-color); margin-bottom: 10px;"></i>
        <h3>إرجاع سهل</h3>
        <p>إمكانية إرجاع المنتجات بكل سهولة خلال 14 يومًا.</p>
    </div>
    <div style="text-align: center; flex: 1;">
        <i class="fas fa-headset fa-3x" style="color: var(--primary-color); margin-bottom: 10px;"></i>
        <h3>دعم فني 24/7</h3>
        <p>فريق دعم جاهز لمساعدتك في أي وقت.</p>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>
