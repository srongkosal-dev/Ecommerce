# KHMER SPOT SHOP

A full football e-commerce store for Cambodia, built with **Laravel 12**, Blade, plain CSS and vanilla JavaScript (bundled with Vite).

## Features

**Storefront**
- Home page with hero slideshow, categories, best sellers, new arrivals, shop-by-team and boot guide
- Catalogue with search, category / brand / team / sale pages, filters (size, brand, price, in stock), sorting and pagination
- Product pages with size picker, stock status, sale pricing, reviews and star ratings, related products
- Session cart with quantities, stock limits, discount codes and a free-delivery meter
- Guest or member checkout: delivery zones (Phnom Penh / provinces), cash on delivery or ABA Pay / KHQR transfer
- Order confirmation page and email, stock reserved at checkout and restored on cancellation
- Customer accounts: order history and tracking, cancel pending orders, wishlist, profile and password
- Help & FAQ, delivery and returns, size guide, contact form, newsletter sign-up

**Admin panel** (`/admin`)
- Dashboard: revenue, orders, customers, 14-day sales chart, top sellers, low-stock alerts
- Products (with image upload, sizes, sale price, featured / new flags), categories, coupons
- Orders: filter by status, search, update order and payment status
- Customers, reviews moderation, contact messages, newsletter subscribers

## Run locally

Requirements: PHP 8.2+, Composer, Node 18+.

### One click (Windows)

Double-click **`Start SpotShop.bat`**. The first run installs packages, creates the database with demo products and builds the styles (a few minutes); after that it starts in seconds. Your browser opens the shop automatically; close the black window to stop it. If port 8000 is busy it picks the next free one and shows the address in the window.

Tip: right-click `Start SpotShop.bat` → **Send to → Desktop (create shortcut)** to start the shop from your desktop.

### Manually

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Open http://localhost:8000. For live CSS/JS reloading while developing, run `npm run dev` alongside `php artisan serve` (or `composer run dev`).

### Demo accounts (local only)

The seeder creates two accounts for development: `admin@spotshop.test` (admin) and `customer@spotshop.test`, both with the password `password`. **Change or delete them before going live.**

Demo discount codes: `WELCOME10` (10% off), `GOAL5` ($5 off orders over $40), `KICKOFF20` (20% off orders over $100).

## Configuration

Store contact details and the ABA account shown to customers who choose bank transfer are read from `.env`:

```dotenv
SHOP_PHONE="+855 12 345 678"
SHOP_EMAIL=hello@khmerspotshop.com
SHOP_ADDRESS="No. 88, Street 271, Toul Tompoung, Phnom Penh"
SHOP_ABA_ACCOUNT_NAME="KHMER SPOT SHOP"
SHOP_ABA_ACCOUNT_NUMBER="000 000 000"
```

Order emails use Laravel's mailer. By default `MAIL_MAILER=log` writes them to `storage/logs/laravel.log`; set SMTP settings in `.env` to send real emails.

Delivery fees and the free-delivery threshold are in `app/Models/Order.php` (`SHIPPING_ZONES`, `FREE_SHIPPING_OVER`).

## Tests

```powershell
php artisan test
```

The feature tests in `tests/Feature/ShopTest.php` cover browsing, cart, coupons, checkout, stock handling, accounts, wishlist, reviews and the admin panel.

## Project layout

```text
app/
  Http/Controllers/        Storefront, cart, checkout, account controllers
  Http/Controllers/Admin/  Admin panel controllers
  Models/                  Product, Category, Brand, Team, Order, OrderItem, Coupon, Review…
  Services/Cart.php        Session cart (prices and stock always re-read from the database)
  Services/OrderPlacer.php Places orders atomically, reserves and restores stock
database/seeders/          Demo catalogue, teams, coupons, reviews and orders
resources/views/           Blade templates (layouts, partials, shop, admin…)
resources/css/             site.css (original design), shop.css, admin.css
public/images/             Product, category, team and banner images
legacy-data/               Private backup of an older SQLite database (git-ignored)
```

## Before going live

- Set `APP_ENV=production`, `APP_DEBUG=false` and a real `APP_URL`
- Remove the demo accounts, sample orders and reviews (or seed only the catalogue)
- Replace placeholder product photos: products without their own photo show their category image
- Configure real mail delivery and your ABA account details
- Club crests and brand logos need permission from their owners for commercial use
