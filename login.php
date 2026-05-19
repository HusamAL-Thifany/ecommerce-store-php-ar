<?php
require_once 'includes/header.php'; // يتضمن db.php و functions.php و يبدأ الجلسة

// إذا كان المستخدم مسجلاً الدخول بالفعل، أعد توجيهه إلى الصفحة الرئيسية
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $password = $_POST['password']; // لا تنظف كلمة المرور لأنها ستُقارن مشفرة

    try {
        $stmt = $pdo->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // تسجيل دخول ناجح
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                redirect('admin/index.php'); // توجيه إلى لوحة تحكم المدير
            } else {
                redirect('index.php'); // توجيه إلى الصفحة الرئيسية للعملاء
            }
        } else {
            $error = "اسم المستخدم أو كلمة المرور غير صحيحة.";
        }
    } catch (PDOException $e) {
        $error = "حدث خطأ أثناء تسجيل الدخول: " . $e->getMessage();
    }
}
?>

<div class="container" style="max-width: 500px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <h2>تسجيل الدخول</h2>
    <?php if ($error): ?>
        <p style="color: var(--danger-color); text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form action="login.php" method="POST">
        <div class="form-group">
            <label for="username">اسم المستخدم:</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="form-group">
            <label for="password">كلمة المرور:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">تسجيل الدخول</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        ليس لديك حساب؟ <a href="register.php">سجل الآن</a>
    </p>
</div>

<?php
require_once 'includes/footer.php';
?>
