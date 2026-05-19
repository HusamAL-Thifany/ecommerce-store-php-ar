<?php
// add_to_cart.php
require_once 'includes/functions.php';
require_once 'includes/db.php';

header('Content-Type: application/json'); // إخبار المتصفح بأن الاستجابة JSON

$response = ['status' => 'error', 'message' => 'حدث خطأ غير معروف.', 'cart_item_count' => 0];

// التأكد أن الطلب POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // التأكد أن المستخدم مسجل الدخول
    if (!isLoggedIn()) {
        $response['message'] = 'يجب تسجيل الدخول لإضافة منتجات إلى السلة.';
        echo json_encode($response);
        exit();
    }

    $userId = $_SESSION['user_id'];
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

    if (!$productId || $quantity === false || $quantity <= 0) {
        $response['message'] = 'بيانات المنتج أو الكمية غير صالحة.';
        echo json_encode($response);
        exit();
    }

    try {
        // التحقق من توافر المنتج والمخزون
        $product = getProductById($productId);
        if (!$product) {
            $response['message'] = 'المنتج غير موجود.';
            echo json_encode($response);
            exit();
        }

        if ($product['stock'] == 0) {
            $response['message'] = 'عذراً، نفد المخزون من هذا المنتج.';
            echo json_encode($response);
            exit();
        }

        // التحقق مما إذا كان المنتج موجودًا بالفعل في سلة المستخدم
        $stmt = $pdo->prepare("SELECT quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $existingCartItem = $stmt->fetch();

        if ($existingCartItem) {
            // إذا كان المنتج موجودًا، قم بتحديث الكمية
            $newQuantity = $existingCartItem['quantity'] + $quantity;
            if ($newQuantity > $product['stock']) {
                $response['message'] = 'لا يمكن إضافة الكمية المطلوبة. الكمية المتوفرة في المخزون هي ' . $product['stock'] . ' فقط.';
                echo json_encode($response);
                exit();
            }
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$newQuantity, $userId, $productId]);
            $response['message'] = 'تم تحديث كمية المنتج في سلتك.';
        } else {
            // إذا كان المنتج غير موجود، قم بإضافته
            if ($quantity > $product['stock']) {
                $response['message'] = 'لا يمكن إضافة الكمية المطلوبة. الكمية المتوفرة في المخزون هي ' . $product['stock'] . ' فقط.';
                echo json_encode($response);
                exit();
            }
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            $stmt->execute([$userId, $productId, $quantity]);
            $response['message'] = 'تم إضافة المنتج إلى سلتك.';
        }

        $response['status'] = 'success';
        $response['cart_item_count'] = getCartItemCount($userId); // تحديث عدد العناصر في السلة

    } catch (PDOException $e) {
        error_log("Database error in add_to_cart.php: " . $e->getMessage()); // سجل الخطأ
        $response['message'] = 'خطأ في قاعدة البيانات أثناء إضافة المنتج: ' . $e->getMessage();
    }
} else {
    $response['message'] = 'طريقة الطلب غير مسموح بها.';
}

echo json_encode($response);
exit();
?>
