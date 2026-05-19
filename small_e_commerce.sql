--
-- هيكل قاعدة البيانات للمتجر الإلكتروني الصغير (small_e_commerce)
--

CREATE DATABASE IF NOT EXISTS `small_e_commerce` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `small_e_commerce`;

--
-- الجدول: `users` - لتخزين معلومات المستخدمين (العملاء والمديرين)
--
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE, -- اسم المستخدم، يجب أن يكون فريداً
  `password` VARCHAR(255) NOT NULL, -- كلمة المرور المشفرة
  `email` VARCHAR(100) NOT NULL UNIQUE, -- البريد الإلكتروني، يجب أن يكون فريداً
  `address` TEXT, -- عنوان المستخدم
  `phone` VARCHAR(20), -- رقم هاتف المستخدم
  `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer', -- دور المستخدم: إما 'customer' أو 'admin'
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- تاريخ ووقت إنشاء الحساب
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- الجدول: `products` - لتخزين معلومات المنتجات المتوفرة في المتجر
--
CREATE TABLE `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL, -- اسم المنتج
  `description` TEXT, -- وصف مفصل للمنتج
  `price` DECIMAL(10, 2) NOT NULL, -- سعر المنتج (على سبيل المثال: 100.00)
  `image` VARCHAR(255), -- مسار صورة المنتج
  `category` VARCHAR(100), -- فئة المنتج (مثل: إلكترونيات، ملابس، كتب)
  `stock` INT(11) NOT NULL DEFAULT 0, -- الكمية المتوفرة في المخزون
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- تاريخ ووقت إضافة المنتج
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- الجدول: `orders` - لتخزين معلومات الطلبات التي تتم في المتجر
--
CREATE TABLE `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT(11) NOT NULL, -- معرف المستخدم الذي قام بالطلب (مفتاح خارجي لجدول `users`)
  `order_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- تاريخ ووقت الطلب
  `total_amount` DECIMAL(10, 2) NOT NULL, -- المبلغ الإجمالي للطلب
  `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') NOT NULL DEFAULT 'pending', -- حالة الطلب
  `shipping_address` TEXT, -- عنوان الشحن المحدد للطلب
  `payment_method` VARCHAR(50), -- طريقة الدفع المستخدمة
  `coupon_code` VARCHAR(50), -- رمز الكوبون المستخدم (إذا وجد)
  `discount_amount` DECIMAL(10, 2) DEFAULT 0.00, -- مبلغ الخصم المطبق
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE -- عند حذف مستخدم، يتم حذف طلباته
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- الجدول: `order_details` - لتخزين تفاصيل كل منتج داخل الطلب
--
CREATE TABLE `order_details` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT(11) NOT NULL, -- معرف الطلب الذي تنتمي إليه التفاصيل (مفتاح خارجي لجدول `orders`)
  `product_id` INT(11) NOT NULL, -- معرف المنتج المطلوب (مفتاح خارجي لجدول `products`)
  `quantity` INT(11) NOT NULL, -- الكمية المطلوبة من المنتج
  `price` DECIMAL(10, 2) NOT NULL, -- سعر المنتج وقت الشراء (لضمان الدقة في حالة تغير السعر)
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE, -- عند حذف طلب، يتم حذف تفاصيله
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE -- عند حذف منتج، يتم حذف تفاصيله من الطلبات
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- الجدول: `cart` - لتخزين المنتجات في عربة التسوق للمستخدمين المسجلين
--
CREATE TABLE `cart` (
  `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT(11) NOT NULL, -- معرف المستخدم الذي يمتلك العربة (مفتاح خارجي لجدول `users`)
  `product_id` INT(11) NOT NULL, -- معرف المنتج في العربة (مفتاح خارجي لجدول `products`)
  `quantity` INT(11) NOT NULL DEFAULT 1, -- الكمية المضافة إلى العربة
  `added_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- تاريخ ووقت إضافة المنتج إلى العربة
  UNIQUE KEY (`user_id`, `product_id`), -- يضمن أن يكون المنتج فريداً لكل مستخدم في العربة
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
