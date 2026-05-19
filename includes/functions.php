<?php
// includes/functions.php

// دالة لبدء الجلسة في كل صفحة تتطلبها
function startSession() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// دالة لإعادة التوجيه (Redirection)
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// دالة للتحقق مما إذا كان المستخدم مسجلاً الدخول
function isLoggedIn() {
    startSession(); // تأكد من بدء الجلسة
    return isset($_SESSION['user_id']);
}

// دالة للتحقق مما إذا كان المستخدم مديراً
function isAdmin() {
    startSession(); // تأكد من بدء الجلسة
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// دالة لجلب تفاصيل المنتج حسب المعرف
function getProductById($productId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    return $stmt->fetch();
}

// دالة لإضافة منتج إلى عربة التسوق (للمستخدمين المسجلين)
function addToCart($userId, $productId, $quantity) {
    global $pdo;
    try {
        // التحقق مما إذا كان المنتج موجودًا بالفعل في سلة المستخدم
        $stmt = $pdo->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existingItem = $stmt->fetch();

        if ($existingItem) {
            // تحديث الكمية إذا كان المنتج موجودًا
            $newQuantity = $existingItem['quantity'] + $quantity;
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$newQuantity, $userId, $productId]);
        } else {
            // إضافة منتج جديد إلى السلة
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $productId, $quantity]);
        }
        return true;
    } catch (PDOException $e) {
        // يمكنك تسجيل الخطأ هنا للتحقق منه لاحقاً
        error_log("Error adding to cart: " . $e->getMessage());
        return false;
    }
}

// دالة لجلب عدد المنتجات في عربة التسوق لمستخدم معين
function getCartItemCount($userId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total_items FROM cart WHERE user_id = ?");
    $stmt->execute([$userId]);
    $result = $stmt->fetch();
    return $result ? (int)$result['total_items'] : 0;
}

// دالة لجلب محتويات سلة التسوق لمستخدم معين
function getCartItems($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT 
            c.product_id, 
            c.quantity, 
            p.name, 
            p.price, 
            p.image
        FROM 
            cart c
        JOIN 
            products p ON c.product_id = p.id
        WHERE 
            c.user_id = ?
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

// دالة لحساب الإجمالي الكلي لسلة التسوق
function calculateCartTotal($userId) {
    $cartItems = getCartItems($userId);
    $total = 0;
    foreach ($cartItems as $item) {
        $total += $item['quantity'] * $item['price'];
    }
    return $total;
}

// دالة لتنظيف المدخلات لمنع XSS
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>
