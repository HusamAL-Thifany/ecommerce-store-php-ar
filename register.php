<?php
require_once 'includes/header.php'; // يتضمن db.php و functions.php و يبدأ الجلسة

// إذا كان المستخدم مسجلاً الدخول بالفعل، أعد توجيهه إلى الصفحة الرئيسية
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // تحقق من صحة المدخلات
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "جميع الحقول مطلوبة.";
    } elseif ($password !== $confirm_password) {
        $error = "كلمة المرور وتأكيد كلمة المرور غير متطابقين.";
    } elseif (strlen($password) < 6) {
        $error = "يجب أن لا تقل كلمة المرور عن 6 أحرف.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "صيغة البريد الإلكتروني غير صحيحة.";
    } else {
        // التحقق مما إذا كان اسم المستخدم أو البريد الإلكتروني موجوداً بالفعل
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->execute([$username, $email]);
            if ($stmt->fetch()) {
                $error = "اسم المستخدم أو البريد الإلكتروني مسجل بالفعل.";
            } else {
                // تشفير كلمة المرور
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // إدخال المستخدم الجديد إلى قاعدة البيانات
                $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'customer')");
                if ($stmt->execute([$username, $hashed_password, $email])) {
                    $success = "تم تسجيل حسابك بنجاح! يمكنك الآن تسجيل الدخول.";
                    // لا يتم تسجيل الدخول تلقائياً، بل نوجههم لصفحة تسجيل الدخول
                    // redirect('login.php'); // يمكنك إلغاء التعليق إذا أردت توجيه فوري
                } else {
                    $error = "حدث خطأ أثناء تسجيل حسابك. يرجى المحاولة مرة أخرى.";
                }
            }
        } catch (PDOException $e) {
            $error = "حدث خطأ في قاعدة البيانات: " . $e->getMessage();
        }
    }
}
?>

<div class="container" style="max-width: 500px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <h2>تسجيل حساب جديد</h2>
    <?php if ($error): ?>
        <p style="color: var(--danger-color); text-align: center; margin-bottom: 15px;"><?php echo $error; ?></p>
    <?php elseif ($success): ?>
        <p style="color: var(--success-color); text-align: center; margin-bottom: 15px;"><?php echo $success; ?></p>
    <?php endif; ?>
    <form action="register.php" method="POST">
        <div class="form-group">
            <label for="username">اسم المستخدم:</label>
            <input type="text" id="username" name="username" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="email">البريد الإلكتروني:</label>
            <input type="email" id="email" name="email" value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" required>
        </div>
        <div class="form-group">
            <label for="password">كلمة المرور:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="confirm_password">تأكيد كلمة المرور:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">إنشاء حساب</button>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        هل لديك حساب بالفعل؟ <a href="login.php">سجل الدخول</a>
    </p>
</div>

<?php
require_once 'includes/footer.php';
?>
