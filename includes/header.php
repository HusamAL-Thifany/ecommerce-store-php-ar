<?php
// includes/header.php
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/db.php';

startSession();

// تحديد ما إذا كانت الصفحة جزءاً من لوحة تحكم المدير
// يمكننا تمرير هذا المتغير من الصفحات التي تستدعي الهيدر، أو استنتاجه من المسار
$is_admin_panel = (basename(dirname($_SERVER['PHP_SELF'])) == 'admin');

$cartItemCount = 0;
if (isLoggedIn()) {
    $cartItemCount = getCartItemCount($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php
        if ($is_admin_panel) {
            echo "لوحة تحكم المدير";
        } else {
            echo "متجر إلكتروني صغير";
        }
        ?>
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <?php if ($is_admin_panel): ?>
    <link rel="stylesheet" href="../assets/css/style.css"> <link rel="stylesheet" href="../assets/css/rtl.css">   <link rel="stylesheet" href="assets/css/admin.css">   <?php else: ?>
    <link rel="stylesheet" href="assets/css/style.css">    <link rel="stylesheet" href="assets/css/rtl.css">      <?php endif; ?>


</head>
<body>
    <?php if (!$is_admin_panel): // عرض الهيدر والناف بار فقط في الواجهة الأمامية ?>
        <header class="header">
            <div class="container">
                <div class="logo">
                    <a href="index.php"><img src="assets/img/logo.png" alt="شعار المتجر"></a>
                </div>
                <div class="search-bar">
                    <input type="text" placeholder="ابحث عن منتجات...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </div>
                <div class="nav-icons">
                    <a href="<?php echo isLoggedIn() ? (isAdmin() ? 'admin/' : '#') : 'login.php'; ?>" class="icon" title="حسابي">
                        <i class="fas fa-user"></i>
                    </a>
                    <a href="cart.php" class="icon" title="عربة التسوق">
                        <i class="fas fa-shopping-cart"></i>
                        <span id="cart-count"><?php echo $cartItemCount; ?></span>
                    </a>
                    <a href="#" class="icon" title="المفضلة">
                        <i class="fas fa-heart"></i>
                        </a>
                    <?php if (isLoggedIn()): ?>
                        <a href="logout.php" class="icon" title="تسجيل الخروج">
                            <i class="fas fa-sign-out-alt"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <nav class="navbar">
            <div class="container">
                <ul>
                    <li><a href="index.php">الرئيسية</a></li>
                    <li><a href="product.php">المنتجات</a></li>
                    <li><a href="order_confirmation.php">التصنيفات</a></li>
                    <li><a href="add_to_cart.php">العروض</a></li>
                    <li><a href="#">اتصل بنا</a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin/" style="color: yellow; font-weight: bold;">لوحة المدير</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
        <main class="container">
    <?php endif; // نهاية عرض الهيدر والناف بار ?>
