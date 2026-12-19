# Smart Touch — Simple Marketplace (HTML/CSS/JS + PHP + MySQL)

A simple e-commerce marketplace site inspired by sastosaman.com, built with plain
HTML, CSS, JavaScript, PHP (PDO) and MySQL — no frameworks required.

## Features
- Homepage with product grid, search, and category filtering
- Product detail pages
- User registration & login (bcrypt-hashed passwords, PHP sessions)
- Persistent shopping cart (stored in DB per user) with AJAX "Add to Cart"
- Wishlist (stored in DB per user) with AJAX add/remove, and a dedicated wishlist page
- Checkout flow that creates an order + decrements stock
- Order history for customers
- Admin panel: dashboard stats, add/edit/delete products, manage order statuses
- Product image uploads (JPG/PNG/WEBP/GIF, max 5MB) with validation and storage on disk

## Requirements
- PHP 7.4+ (with PDO MySQL extension)
- MySQL / MariaDB
- A local server stack: XAMPP, WAMP, MAMP, or `php -S` + MySQL

## Setup

1. **Create the database**
   Import `sql/schema.sql` into MySQL (creates the `smart_touch` database,
   tables, and seed data — including 8 sample products). No admin account is
   seeded by default — see step 4 below to create one.

   ```bash
   mysql -u root -p < sql/schema.sql
   ```

2. **Configure DB credentials**
   Edit `includes/db.php` and set your MySQL username/password:

   ```php
   $DB_HOST = 'localhost';
   $DB_NAME = 'smart_touch';
   $DB_USER = 'root';
   $DB_PASS = '';
   ```

3. **Run the app**
   - **XAMPP/WAMP:** copy this whole folder into `htdocs/` (or `www/`), then visit
     `http://localhost/sastosaman-clone/`
   - **PHP built-in server:** from the project folder run:
     ```bash
     php -S localhost:8000
     ```
     then visit `http://localhost:8000/`

4. **Create your first account**
   - Register a normal customer account at `/register.php`
   - To make it an admin, run this in MySQL (replace with your email):
     ```sql
     UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
     ```
   - Log out and back in — you'll now be redirected to `/admin/dashboard.php`
     after login, where you can manage products and orders. You can promote
     additional accounts the same way at any time.

## Project Structure
```
sastosaman-clone/
├── admin/                 # Admin panel (dashboard, products, orders)
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── includes/
│   ├── db.php             # PDO connection
│   ├── auth.php           # session/auth helpers
│   ├── header.php / footer.php
├── sql/schema.sql         # database schema + seed data
├── index.php               # homepage
├── product.php              # product detail
├── cart.php / add_to_cart.php / cart_count.php
├── wishlist.php / toggle_wishlist.php / wishlist_count.php
├── checkout.php / order_success.php / orders.php
├── login.php / register.php / logout.php
```

## Notes
- This is a learning/demo project — for production use you'd want CSRF tokens,
  input validation hardening, pagination, and HTTPS-only cookies.
- **Product images** are uploaded through the admin "Add Product" / "Edit
  Product" forms and stored in `assets/images/products/`. Make sure that
  folder is writable by your web server (e.g. `chmod 755 assets/images/products`
  on Linux/macOS). Products without an uploaded image show a placeholder box.
