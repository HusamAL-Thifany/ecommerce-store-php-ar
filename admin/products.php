<?php
// admin/products.php
require_once __DIR__ . '/../includes/header.php';
if (!isAdmin()) {
    redirect('../login.php');
}

$message = '';
$error = '';

// معالجة إضافة/تعديل منتج
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['add_product']) || isset($_POST['update_product']))) {
    $name = sanitizeInput($_POST['name']);
    $description = sanitizeInput($_POST['description']);
    $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
    $category = sanitizeInput($_POST['category']);
    $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if (empty($name) || empty($description) || $price === false || $price <= 0 || empty($category) || $stock === false || $stock < 0) {
        $error = "يرجى ملء جميع الحقول بشكل صحيح.";
    } else {
        $imagePath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../assets/img/products/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $imageName = basename($_FILES['image']['name']);
            $imageFileType = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
            $newImageName = uniqid() . '.' . $imageFileType;
            $uploadFile = $uploadDir . $newImageName;
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($imageFileType, $allowedTypes) && $_FILES['image']['size'] < 5000000) { // Max 5MB
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
                    $imagePath = 'assets/img/products/' . $newImageName;
                } else {
                    $error = "حدث خطأ أثناء رفع الصورة.";
                }
            } else {
                $error = "نوع الملف غير مدعوم أو حجمه كبير جداً. الأنواع المدعومة: JPG, JPEG, PNG, GIF (الحد الأقصى 5MB).";
            }
        }

        if (empty($error)) {
            try {
                if (isset($_POST['add_product'])) {
                    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, stock) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$name, $description, $price, $imagePath, $category, $stock]);
                    $message = "تم إضافة المنتج بنجاح.";
                } elseif (isset($_POST['update_product']) && $productId) {
                    $sql = "UPDATE products SET name = ?, description = ?, price = ?, category = ?, stock = ? WHERE id = ?";
                    $params = [$name, $description, $price, $category, $stock, $productId];
                    if ($imagePath) {
                        // جلب مسار الصورة القديمة لحذفها إذا تم رفع صورة جديدة
                        $oldProduct = getProductById($productId);
                        if ($oldProduct && $oldProduct['image'] && file_exists(__DIR__ . '/../' . $oldProduct['image'])) {
                            unlink(__DIR__ . '/../' . $oldProduct['image']);
                        }
                        $sql = "UPDATE products SET name = ?, description = ?, price = ?, image = ?, category = ?, stock = ? WHERE id = ?";
                        $params = [$name, $description, $price, $imagePath, $category, $stock, $productId];
                    }
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute($params);
                    $message = "تم تحديث المنتج بنجاح.";
                }
            } catch (PDOException $e) {
                $error = "خطأ في قاعدة البيانات: " . $e->getMessage();
            }
        }
    }
}

// معالجة حذف منتج
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['delete_id'])) {
    $deleteId = filter_input(INPUT_GET, 'delete_id', FILTER_VALIDATE_INT);
    if ($deleteId) {
        try {
            // جلب مسار الصورة لحذفها من السيرفر
            $productToDelete = getProductById($deleteId);
            if ($productToDelete && $productToDelete['image'] && file_exists(__DIR__ . '/../' . $productToDelete['image'])) {
                unlink(__DIR__ . '/../' . $productToDelete['image']);
            }

            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$deleteId]);
            $message = "تم حذف المنتج بنجاح.";
        } catch (PDOException $e) {
            $error = "خطأ في حذف المنتج: " . $e->getMessage();
        }
    }
}

// جلب المنتجات للعرض
try {
    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
} catch (PDOException $e) {
    $products = [];
    $error = "خطأ في جلب المنتجات: " . $e->getMessage();
}

$editProduct = null;
if (isset($_GET['edit_id'])) {
    $editId = filter_input(INPUT_GET, 'edit_id', FILTER_VALIDATE_INT);
    if ($editId) {
        $editProduct = getProductById($editId);
    }
}
?>

<div class="admin-dashboard">
    <?php include __DIR__ . '/_admin_sidebar.php'; ?> <section class="admin-content">
        <h1>إدارة المنتجات</h1>

        <?php if ($message): ?>
            <p style="color: var(--success-color); text-align: center; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p style="color: var(--danger-color); text-align: center; font-weight: bold;"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="product-form" style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 30px;">
            <h3><?php echo $editProduct ? 'تعديل المنتج: ' . htmlspecialchars($editProduct['name']) : 'إضافة منتج جديد'; ?></h3>
            <form action="products.php" method="POST" enctype="multipart/form-data">
                <?php if ($editProduct): ?>
                    <input type="hidden" name="product_id" value="<?php echo $editProduct['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="name">اسم المنتج:</label>
                    <input type="text" id="name" name="name" value="<?php echo $editProduct ? htmlspecialchars($editProduct['name']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">الوصف:</label>
                    <textarea id="description" name="description" rows="5" required><?php echo $editProduct ? htmlspecialchars($editProduct['description']) : ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="price">السعر (ر.س):</label>
                    <input type="number" id="price" name="price" step="0.01" min="0.01" value="<?php echo $editProduct ? htmlspecialchars($editProduct['price']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="image">صورة المنتج:</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <?php if ($editProduct && $editProduct['image']): ?>
                        <p style="margin-top: 10px;">الصورة الحالية: <img src="../<?php echo htmlspecialchars($editProduct['image']); ?>" alt="صورة المنتج" style="width: 100px; height: 100px; object-fit: contain; vertical-align: middle;"></p>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="category">الفئة:</label>
                    <input type="text" id="category" name="category" value="<?php echo $editProduct ? htmlspecialchars($editProduct['category']) : ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="stock">المخزون:</label>
                    <input type="number" id="stock" name="stock" min="0" value="<?php echo $editProduct ? htmlspecialchars($editProduct['stock']) : ''; ?>" required>
                </div>
                <button type="submit" name="<?php echo $editProduct ? 'update_product' : 'add_product'; ?>" class="btn">
                    <?php echo $editProduct ? 'تحديث المنتج' : 'إضافة المنتج'; ?>
                </button>
                <?php if ($editProduct): ?>
                    <a href="products.php" class="btn btn-secondary" style="margin-right: 10px;">إلغاء</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="products-table">
            <h3>قائمة المنتجات</h3>
            <table class="cart-table"> <thead>
                    <tr>
                        <th>المعرف</th>
                        <th>الصورة</th>
                        <th>الاسم</th>
                        <th>السعر</th>
                        <th>الفئة</th>
                        <th>المخزون</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td><img src="../<?php echo $product['image'] ? htmlspecialchars($product['image']) : 'assets/img/product-placeholder.png'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 50px; height: 50px; object-fit: contain;"></td>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td><?php echo number_format($product['price'], 2); ?> ر.س</td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td><?php echo $product['stock']; ?></td>
                                <td>
                                    <a href="products.php?edit_id=<?php echo $product['id']; ?>" class="btn" style="padding: 5px 10px;"><i class="fas fa-edit"></i> تعديل</a>
                                    <a href="products.php?delete_id=<?php echo $product['id']; ?>" class="btn btn-danger" style="padding: 5px 10px;" onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟');"><i class="fas fa-trash"></i> حذف</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">لا توجد منتجات حالياً.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<?php
// إغلاق عناصر HTML التي تم فتحها في header.php (لوحة التحكم لها تخطيط مختلف)
// يجب عليك التأكد من أن الهيدر والفوتر الخاصين بالمدير يتناسبان مع تخطيط لوحة التحكم.
// حالياً، استخدمت إغلاق يدوي لـ body و html في admin/index.php
// إذا كنت تستخدم نفس الـ header/footer للمتجر الأمامي، فستحتاج لتعديل هذا
?>
<script src="../assets/js/jquery.min.js"></script>
</body>
</html>
