USE `store_db`;

-- NOTE:
-- The seeded admin/user passwords are stored as plain text for first local run.
-- On first successful login, the application upgrades them automatically to secure hashes.
-- Admin: admin / Admin@123
-- User:  user@example.com / User@123

INSERT INTO admins (username, full_name, password_hash)
VALUES
('admin', 'Store Administrator', 'Admin@123')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

INSERT INTO users (full_name, email, phone, password_hash, address, city)
VALUES
('Demo User', 'user@example.com', '01000000000', 'User@123', 'Nasr City, Street 10', 'Cairo')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

INSERT INTO categories (id, name_en, name_ar, slug, description_en, description_ar, sort_order, is_active)
VALUES
(1, 'Electronics', 'إلكترونيات', 'electronics', 'Smart devices and accessories', 'أجهزة ذكية وإكسسوارات', 1, 1),
(2, 'Fashion', 'أزياء', 'fashion', 'Men and women fashion essentials', 'أساسيات الموضة للرجال والسيدات', 2, 1),
(3, 'Home & Kitchen', 'المنزل والمطبخ', 'home-kitchen', 'Everything for modern homes', 'كل ما تحتاجه للمنزل العصري', 3, 1),
(4, 'Beauty', 'الجمال', 'beauty', 'Skincare and self-care products', 'منتجات العناية بالبشرة والجسم', 4, 1),
(5, 'Sports', 'رياضة', 'sports', 'Fitness and outdoor gear', 'معدات اللياقة والأنشطة الخارجية', 5, 1),
(6, 'Kids', 'الأطفال', 'kids', 'Toys and school essentials', 'ألعاب ومستلزمات المدرسة', 6, 1)
ON DUPLICATE KEY UPDATE name_en = VALUES(name_en), name_ar = VALUES(name_ar);

INSERT INTO products (
    id, category_id, name_en, name_ar, slug,
    short_description_en, short_description_ar,
    description_en, description_ar,
    price, old_price, stock, sold_count, main_image, is_featured, is_best_seller, is_active
)
VALUES
(1, 1, 'Wireless Noise-Canceling Headphones', 'سماعات لاسلكية عازلة للضوضاء', 'wireless-noise-canceling-headphones',
 'Premium audio with deep bass and clear calls', 'صوت احترافي مع باس قوي ومكالمات واضحة',
 'Comfortable over-ear headphones with 35-hour battery life and active noise cancellation.',
 'سماعات مريحة فوق الأذن ببطارية حتى 35 ساعة وتقنية عزل ضوضاء فعّالة.',
 2499.00, 2999.00, 30, 140, NULL, 1, 1, 1),
(2, 1, 'Smart Watch Pro', 'ساعة ذكية برو', 'smart-watch-pro',
 'Track heart rate, sleep, and workouts', 'تابع نبضات القلب والنوم والتمارين',
 'Water-resistant smartwatch with AMOLED display and Arabic/English notifications.',
 'ساعة مقاومة للماء بشاشة AMOLED وتنبيهات بالعربية والإنجليزية.',
 1899.00, 2299.00, 25, 120, NULL, 1, 1, 1),
(3, 2, 'Classic Linen Shirt', 'قميص كتان كلاسيكي', 'classic-linen-shirt',
 'Breathable fabric for daily elegance', 'خامة مريحة لإطلالة يومية أنيقة',
 'A tailored fit linen shirt that works for workdays and weekend outings.',
 'قميص كتان بقصة مناسبة للعمل والخروجات.',
 599.00, 799.00, 80, 65, NULL, 1, 0, 1),
(4, 2, 'Women Crossbody Bag', 'حقيبة كروس نسائية', 'women-crossbody-bag',
 'Minimal style with practical compartments', 'تصميم بسيط مع تقسيمات عملية',
 'Lightweight leather-like crossbody bag with adjustable strap.',
 'حقيبة خفيفة بخامة عالية الجودة وحزام قابل للتعديل.',
 999.00, 1299.00, 40, 71, NULL, 0, 1, 1),
(5, 3, 'Air Fryer 6L', 'قلاية هوائية 6 لتر', 'air-fryer-6l',
 'Healthy crispy meals with less oil', 'وجبات مقرمشة بزيت أقل',
 'Digital air fryer with multiple presets and easy-to-clean basket.',
 'قلاية رقمية ببرامج متعددة وسلة سهلة التنظيف.',
 3199.00, 3699.00, 20, 58, NULL, 1, 1, 1),
(6, 3, 'Stainless Cookware Set', 'طقم أواني استانلس', 'stainless-cookware-set',
 'Durable pots and pans for daily cooking', 'أواني متينة للاستخدام اليومي',
 '10-piece cookware set suitable for gas and induction.',
 'طقم 10 قطع مناسب للغاز والحث الحراري.',
 2799.00, 0.00, 18, 38, NULL, 0, 0, 1),
(7, 4, 'Hydrating Face Serum', 'سيروم ترطيب للبشرة', 'hydrating-face-serum',
 'Deep hydration with hyaluronic acid', 'ترطيب عميق بحمض الهيالورونيك',
 'Lightweight serum to improve skin texture and daily glow.',
 'سيروم خفيف لتحسين ملمس البشرة وإشراقتها اليومية.',
 449.00, 549.00, 100, 92, NULL, 1, 0, 1),
(8, 4, 'Vitamin C Day Cream', 'كريم نهاري فيتامين سي', 'vitamin-c-day-cream',
 'Brightening cream for smooth complexion', 'كريم تفتيح لبشرة ناعمة',
 'Daily cream with SPF support and antioxidant formula.',
 'كريم يومي بتركيبة مضادة للأكسدة ودعم حماية من الشمس.',
 399.00, 499.00, 90, 85, NULL, 0, 1, 1),
(9, 5, 'Yoga Mat Premium', 'سجادة يوغا بريميوم', 'yoga-mat-premium',
 'Non-slip comfort for home workouts', 'راحة وثبات للتمارين المنزلية',
 'High-density yoga mat with anti-slip surface and carrying strap.',
 'سجادة عالية الكثافة بسطح مانع للانزلاق وحزام للحمل.',
 699.00, 899.00, 70, 76, NULL, 1, 0, 1),
(10, 5, 'Adjustable Dumbbell 20kg', 'دامبل قابل للتعديل 20 كجم', 'adjustable-dumbbell-20kg',
 'Versatile strength training at home', 'تدريب قوة متنوع في المنزل',
 'Compact adjustable dumbbell system to save space.',
 'نظام دامبل قابل للتعديل يوفر مساحة ويمنحك أوزان متعددة.',
 2299.00, 2599.00, 22, 60, NULL, 0, 1, 1),
(11, 6, 'Creative Building Blocks', 'مكعبات تركيب إبداعية', 'creative-building-blocks',
 'Colorful educational toy set', 'مجموعة تعليمية ملونة',
 '500-piece creative block set to boost focus and imagination.',
 'مجموعة 500 قطعة لتنمية الخيال والتركيز.',
 799.00, 999.00, 55, 69, NULL, 1, 1, 1),
(12, 6, 'School Backpack Set', 'طقم حقيبة مدرسية', 'school-backpack-set',
 'Backpack + lunch bag + pencil case', 'حقيبة + شنطة طعام + مقلمة',
 'Durable ergonomic school set for kids aged 6-12.',
 'طقم مدرسي متين ومريح للأطفال من 6 إلى 12 سنة.',
 1199.00, 1399.00, 35, 52, NULL, 0, 0, 1)
ON DUPLICATE KEY UPDATE name_en = VALUES(name_en), name_ar = VALUES(name_ar), price = VALUES(price), old_price = VALUES(old_price);

DELETE FROM product_images WHERE product_id IN (1,2,5,7);
INSERT INTO product_images (product_id, image_path, sort_order)
VALUES
(1, 'placeholder.svg', 1),
(1, 'placeholder.svg', 2),
(2, 'placeholder.svg', 1),
(5, 'placeholder.svg', 1),
(7, 'placeholder.svg', 1)
ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order);

DELETE FROM sliders;
INSERT INTO sliders (title_en, title_ar, subtitle_en, subtitle_ar, image, link_url, position, is_active)
VALUES
('Mega Summer Offers', 'عروض صيفية قوية', 'Up to 40% off selected products', 'خصومات تصل إلى 40% على منتجات مختارة', NULL, 'offers.php', 1, 1),
('New Electronics Collection', 'تشكيلة إلكترونيات جديدة', 'Smart picks for everyday productivity', 'منتجات ذكية لإنتاجية أفضل يوميًا', NULL, 'products.php?category=1', 2, 1),
('Fast Delivery in Egypt', 'توصيل سريع داخل مصر', 'Secure payment and easy returns', 'دفع آمن واستبدال سهل', NULL, 'about.php', 3, 1);

DELETE FROM banners;
INSERT INTO banners (title_en, title_ar, image, link_url, position, is_active)
VALUES
('Weekend Deals', 'عروض نهاية الأسبوع', NULL, 'offers.php', 1, 1),
('Top Rated Products', 'المنتجات الأعلى تقييمًا', NULL, 'products.php?sort=best_selling', 2, 1);

INSERT INTO settings (setting_key, setting_value)
VALUES
('site_name_en', 'Nile Store'),
('site_name_ar', 'متجر النيل'),
('default_theme', 'ocean'),
('vodafone_cash_number', '01012345678'),
('contact_phone', '+20 100 123 4567'),
('contact_email', 'support@nilestore.local'),
('contact_address', 'Nasr City, Cairo, Egypt'),
('facebook_url', 'https://facebook.com'),
('instagram_url', 'https://instagram.com'),
('tiktok_url', 'https://tiktok.com'),
('about_en', 'Nile Store is a bilingual Egyptian e-commerce platform focused on quality and service.'),
('about_ar', 'متجر النيل منصة تجارة إلكترونية مصرية ثنائية اللغة تركز على الجودة والخدمة.')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
