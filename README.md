# Ecommerce Store (PHP + MySQL)

مشروع **متجر إلكتروني صغير** مبني بـ **PHP** مع **MySQL** و **PDO** (بدون أي إطار عمل). يحتوي على واجهة مستخدم للتصفح والشراء + لوحة إدارة.

---

## المميزات
- عرض المنتجات (Homepage) و صفحة المنتج.
- تسجيل مستخدم/دخول (User Authentication).
- إضافة المنتجات للسلة عبر `add_to_cart.php` (يرجع JSON).
- إدارة السلة، ثم إتمام الطلب عبر `checkout.php`.
- إنشاء طلبات وتفاصيلها وتحديث مخزون المنتجات.
- لوحة إدارة داخل `admin/` (Products / Orders / Users).
- دعم RTL (لغة عربية) عبر CSS.

---

## المتطلبات
- PHP 8.x (أو PHP 7.4+ غالبًا يعمل)
- MySQL
- خادم ويب يدعم PHP (مثل Apache في XAMPP)
- امتداد PDO لـ MySQL

---

## التشغيل محليًا باستخدام XAMPP (Windows)

### 1) تجهيز بيئة XAMPP
1. ثبّت/شغّل **XAMPP**.
2. شغّل **Apache** و **MySQL** من لوحة التحكم الخاصة بـ XAMPP.
3. تأكد أن مجلد المشروع موجود ضمن المسار الخاص بـ `htdocs`.

> ملاحظة: عادةً يكون مسار `htdocs` مثل: `C:\xampp\htdocs\`.

### 2) استيراد قاعدة البيانات
1. افتح phpMyAdmin: 
   - `http://localhost/phpmyadmin`
2. أنشئ قاعدة بيانات باسم (أو اترك الاستيراد ينشئها):
   - `small_e_commerce`
3. من phpMyAdmin اختر **Import** ثم استورد ملف:
   - `small_e_commerce.sql`

### 3) إعداد الاتصال بقاعدة البيانات
افتح ملف الإعدادات:
- `includes/db.php`

حاليًا القيم الأساسية تكون:
- `DB_HOST = localhost`
- `DB_USER = root`
- `DB_PASS = ''`
- `DB_NAME = small_e_commerce`

غيّر `DB_PASS` إن كان لديك كلمة مرور لقاعدة البيانات.

### 4) تشغيل المشروع
افتح المتصفح واستخدم هذا الرابط (حسب مكان وضع المشروع داخل htdocs):

- مثال: 
  - `http://localhost/Ecommerce-store/index.php`

---

## طريقة الاستخدام (User Flow)
1. افتح `index.php`.
2. **Register** ثم **Login**.
3. افتح منتج من الصفحة الرئيسية: `product.php?id=...`.
4. اضغط **أضف إلى السلة** (يستدعي `add_to_cart.php`).
5. افتح `cart.php` ثم `checkout.php`.
6. أكمل بيانات الشحن والطريقة، ثم أكمل الطلب.
7. ستظهر صفحة تأكيد الطلب: `order_confirmation.php?order_id=...`.

---

## طريقة تشغيل لوحة الإدارة (Admin)
1. سجّل دخول كـ **Admin** (من قاعدة البيانات أو عبر تعديل SQL/الـ users).
2. افتح:
   - `admin/index.php`

> تحديد الـ admin يعتمد على الحقل `role` داخل جدول `users` (لديه قيم مثل `admin` / `customer`).

---

## ملاحظات مهمة
- المشروع يستخدم SQL محدد داخل `small_e_commerce.sql` ويعتمد على وجود الجداول:
  - `users`, `products`, `orders`, `order_details`, `cart`
- تشغيل التطبيق يتطلب رفع المشروع على سيرفر PHP حقيقي (مثل XAMPP أو استضافة Shared Hosting) —
  **GitHub لا يدعم تشغيل PHP مباشرة**.

---

## Deploy / رفع المشروع على GitHub
GitHub للتخزين/العرض فقط.
- ارفع المشروع كما هو إلى Public Repository
- شغّله بعد ذلك على استضافة تدعم PHP + MySQL.

---

## Troubleshooting (حل مشاكل شائعة)
- **خطأ اتصال بقاعدة البيانات**:
  - تأكد أن MySQL شغّال.
  - تأكد من صحة `DB_HOST / DB_USER / DB_PASS / DB_NAME` في `includes/db.php`.
- **الجداول غير موجودة**:
  - استورد `small_e_commerce.sql` من phpMyAdmin.
- **الصور لا تظهر**:
  - تأكد أن مجلد `assets/` موجود كما هو.

