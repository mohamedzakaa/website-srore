# Nile Store (PHP Native + MySQL)

Professional bilingual (English/Arabic) e-commerce store with RTL/LTR support, frontend shopping flow, and secure admin dashboard.

## 1) Project Folder Structure

```text
store/
├── about.php
├── cart.php
├── categories.php
├── checkout.php
├── contact.php
├── index.php
├── login.php
├── logout.php
├── offers.php
├── product.php
├── products.php
├── register.php
├── admin/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   ├── orders.php
│   ├── products.php
│   ├── product_form.php
│   ├── categories.php
│   ├── sliders.php
│   ├── banners.php
│   ├── settings.php
│   └── includes/
│       ├── bootstrap.php
│       ├── header.php
│       └── footer.php
├── assets/
│   ├── css/
│   │   ├── style.css
│   │   └── admin.css
│   ├── js/
│   │   └── main.js
│   └── images/
│       └── placeholder.svg
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── schema.sql
│   └── seed.sql
├── includes/
│   ├── init.php
│   ├── db.php
│   ├── functions.php
│   ├── i18n.php
│   ├── auth.php
│   ├── cart.php
│   └── csrf.php
├── templates/
│   ├── header.php
│   ├── footer.php
│   ├── alerts.php
│   └── product-card.php
└── uploads/
    ├── .htaccess
    ├── products/
    ├── sliders/
    └── banners/
```

## 2) Setup on XAMPP

1. Copy project to:
   - `C:\xampp\htdocs\store`
2. Start Apache + MySQL from XAMPP Control Panel.
3. Create/import database:
   - Open `http://localhost/phpmyadmin`
   - Import `database/schema.sql`
   - Import `database/seed.sql`
4. Update DB credentials if needed:
   - `config/database.php`
5. Verify base URL:
   - `config/app.php` uses `'/store'` by default.
6. Open frontend:
   - `http://localhost/store/`
7. Open admin:
   - `http://localhost/store/admin/login.php`

## 3) Setup on Laragon

1. Place project inside Laragon web root (usually `C:\laragon\www\store`).
2. Start Apache/Nginx + MySQL from Laragon.
3. Import:
   - `database/schema.sql`
   - `database/seed.sql`
4. Adjust `config/database.php` and `config/app.php` if app URL differs.
5. Open:
   - `http://store.test/` (or your Laragon host)

## 4) Default Credentials

- Admin panel:
  - Username: `admin`
  - Password: `Admin@123`
- Demo user:
  - Email: `user@example.com`
  - Password: `User@123`

Note: Seed credentials are upgraded to secure password hashes automatically on first successful login.

## 5) Core Features Delivered

- Bilingual UI (`EN`/`AR`) with RTL/LTR switching.
- Sticky responsive header, search, language switcher, cart count.
- Home: hero slider, featured categories, latest products, best-selling, discounted products, promo banners, CTA, professional footer.
- Products listing: filtering, sorting, search, offers filter, pagination.
- Product details: gallery, pricing, discount, stock status, related products, breadcrumb.
- Cart: add/update/remove, totals, session-based cart with optional user DB sync.
- Checkout: customer details, Vodafone Cash or COD flow, payment notes, order creation.
- Orders: statuses (`Pending`, `Confirmed`, `Processing`, `Shipped`, `Delivered`, `Cancelled`).
- Admin dashboard: products, categories, sliders, banners, orders, settings.
- Security: prepared statements, CSRF, output escaping, safe uploads, admin auth protection.

## 6) Database Notes

Main tables:

- `admins`
- `users`
- `categories`
- `products`
- `product_images`
- `cart`
- `orders`
- `order_items`
- `payments`
- `sliders`
- `banners`
- `settings`
- `contact_messages`

## 7) Important Config

- `config/app.php`
  - `APP_BASE_URL` default: `/store`
  - Upload directories
- `config/database.php`
  - MySQL host/port/db/user/pass

