# FLASH E-Commerce

A PHP + MySQL online store: product catalogue, search and sorting, a session cart, customer accounts, and cash-on-delivery checkout that saves real orders. The layout is responsive and works on phones.

Products, categories and orders are managed from a **separate admin dashboard** (see [Admin dashboard](#admin-dashboard)) that uses the same database.

## Features
- Home page with category cards and new arrivals
- Categories page and products page with search, category filter, sorting (newest, price low to high, price high to low, name A to Z) and pagination
- Product page with stock status and add to cart
- Cart with quantity update, remove item and empty cart; shipping and 18% GST are calculated on the server
- Customer accounts: register, log in, log out
- My account page with order history and change password
- Cash-on-delivery checkout with an order confirmation page
- Responsive design, favicon and web manifest

## Tech stack
PHP 8.1+, MySQL / MariaDB, plain HTML, CSS and a little JavaScript. No framework and no build step.

## Requirements
- PHP 8.1 or newer with the `mysqli` and `mbstring` extensions (both are on by default in XAMPP)
- MySQL or MariaDB
- Apache with `.htaccess` enabled

## Setup (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\flash-ecommerce`.
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open phpMyAdmin and create an empty database named `flash_ecom` (collation `utf8mb4_general_ci`).
4. Select that database, open the **Import** tab and import `database/flash_ecom.sql`.
   The file does not create the database for you, so do step 3 first.
5. Check `config/config.php`. The defaults match XAMPP (user `root`, empty password).
   This file is git-ignored, so if it is missing create it from the template below.
6. Open `http://localhost/flash-ecommerce/`.

There is **no default customer login**. Register an account on the site.

### `config/config.php` template
```php
<?php
// 'development' shows PHP errors on screen; 'production' hides them (they are still logged).
define('APP_ENV', 'development');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // XAMPP default. Use a dedicated low-privilege user in production.
define('DB_PASS', '');              // XAMPP default is empty. ALWAYS set a password in production.
define('DB_NAME', 'flash_ecom');

// Store settings
define('APP_NAME', 'FLASH');
define('STORE_CURRENCY', '₹');
define('TAX_RATE', 0.18);           // 18% GST, added on top of the subtotal
define('FREE_SHIPPING_MIN', 500);   // subtotal above this ships free
define('SHIPPING_FEE', 99);
define('PRODUCTS_PER_PAGE', 12);
define('MAX_QTY_PER_ITEM', 20);
```

## Store settings
| Setting | Default | Meaning |
|---|---|---|
| `APP_ENV` | `development` | `production` hides PHP errors |
| `STORE_CURRENCY` | `₹` | Currency symbol |
| `TAX_RATE` | `0.18` | GST added on top of the subtotal |
| `FREE_SHIPPING_MIN` | `500` | Orders above this ship free |
| `SHIPPING_FEE` | `99` | Shipping fee for smaller orders |
| `PRODUCTS_PER_PAGE` | `12` | Products per page |
| `MAX_QTY_PER_ITEM` | `20` | Maximum quantity of one item in the cart |

## Database
The `flash_ecom` database has these tables:

| Table | Used for |
|---|---|
| `categories`, `products` | The catalogue |
| `users`, `login_attempts` | Customer accounts and login throttling |
| `orders`, `order_items` | Orders (item name and price are saved with each order) |
| `admins`, `admin_login_attempts` | Used only by the separate admin dashboard |

## Images
Product and category images are stored in the database as `https://` links. A link can be pasted in the admin dashboard, and the site shows it directly. If an image is missing or fails, `placeholder.php` draws a placeholder so the layout never breaks.

The sample data uses placeholder image links so the demo looks complete. Replace them with your own product photos before running a real shop.

## Admin dashboard
This project has no admin pages. Products, categories, customers and admin accounts are managed from the separate **Flash Admin Dashboard** (AdminLTE v4), which connects to the same `flash_ecom` database. To use it:
- Use the same database name, user and password as in `config/config.php`.
- Point the dashboard's `store_url` and `site_root` settings at this website's address and folder.

## Folder structure
```
index.php  categories.php  products.php  product.php    storefront
cart.php  checkout.php  order-success.php               cart and orders
login.php  register.php  logout.php  profile.php        accounts
placeholder.php                                         generated image placeholder
includes/   bootstrap, db, helpers, auth, cart, components, header, footer
config/     config.php (git-ignored)
database/   flash_ecom.sql
assets/     css/style.css, js/app.js, favicon/
uploads/    reserved folder, scripts cannot run here
```

## Going to production
- Set `APP_ENV` to `production` in `config/config.php` (hides PHP errors).
- Use a dedicated MySQL user with a strong password, not `root`.
- Serve the site over HTTPS (cookies become `Secure` and HSTS is sent).
- Replace the sample image links with your own photos.
- Only cash on delivery is implemented. Online payments need a gateway such as Razorpay, with server-side signature verification.

## Security measures
- Prepared statements for all database queries
- Passwords stored with `password_hash`
- CSRF token on every POST form
- Session ID regenerated on login and password change
- Login throttling: 5 failed attempts per email or IP within 15 minutes
- Output escaping and a strict Content-Security-Policy with no inline scripts
- Prices, stock, shipping, tax and totals calculated on the server
- Safe redirects
- `.htaccess` blocks direct access to `config/`, `includes/` and `database/`, and stops scripts from running in `uploads/`