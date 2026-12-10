# KHMER SPOT SHOP

A full football e-commerce store for Cambodia, built with **Laravel 12**, Blade, plain CSS and vanilla JavaScript (bundled with Vite).

## Features

**Storefront**
- Modern responsive design: sticky header with mega menus (categories, brands, teams), rotating announcement bar, mobile menu drawer
- Live search suggestions as you type (products, categories and teams)
- Home page with a full-width banner slideshow, category tiles, best-seller carousel, promos, new arrivals, shop-by-team tabs, sale picks and reviews
- Catalogue with multi-select filters (category, brand, size, price range, in stock, on sale), removable filter chips, sorting and pagination; filters slide in from the side on phones
- Product cards with hover photo, sale / new / sold-out badges, wishlist heart and quick add by size
- Product pages with a photo gallery (thumbnails, swipe, click to zoom), size buttons with stock per size ("2 left"), quantity stepper, buy now, delivery info, specs, reviews and a sticky add-to-bag bar on phones
- Slide-out bag drawer: change quantities, remove items and see the free-delivery progress without leaving the page
- Bag page with discount codes; secure checkout with delivery zones and payment methods; order confirmation with progress tracker and email
- Customer accounts: order history and tracking, cancel orders, wishlist, profile and password
- Help & FAQ, size guide, contact form, newsletter sign-up

**Admin panel** (`/admin`)
- Dashboard: revenue, orders, customers, 14-day sales chart, top sellers, low-stock alerts
- Products with **sizes and stock per size**, **multiple photos** (reorder, delete), sale price, featured / new flags
- Categories, **brands**, **teams** (with crest upload), coupons
- **Homepage banners**: add, reorder and hide the slides on the home page
- **Store settings**: store name, tagline, announcement bar, contact details, social links, delivery fees and times, free-delivery threshold, payment methods, ABA account, low-stock warning level, products per page. No code changes needed.
- Orders: filter, search, update order and payment status (cancelling puts stock back, per size)
- Customers, review moderation, contact messages, newsletter subscribers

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

Most things are changed in **Admin → Settings** (store name, contact details, delivery fees, payment methods, ABA account and more). The values in `config/shop.php` are only the defaults; some of them can also be set in `.env`:

```dotenv
SHOP_PHONE="+855 12 345 678"
SHOP_EMAIL=hello@khmerspotshop.com
SHOP_ADDRESS="No. 88, Street 271, Toul Tompoung, Phnom Penh"
SHOP_ABA_ACCOUNT_NAME="KHMER SPOT SHOP"
SHOP_ABA_ACCOUNT_NUMBER="000 000 000"
```

Order emails use Laravel's mailer. By default `MAIL_MAILER=log` writes them to `storage/logs/laravel.log`; set SMTP settings in `.env` to send real emails.

Homepage slides are managed in **Admin → Homepage banners**.

## Tests

```powershell
php artisan test
```

The feature tests in `tests/Feature/ShopTest.php` cover browsing, filters, search suggestions, the bag drawer, coupons, checkout, stock per size, store settings, accounts, wishlist, reviews and the admin panel.

## Project layout

```text
app/
  Http/Controllers/        Storefront, cart, checkout, account controllers
  Http/Controllers/Admin/  Admin panel controllers
  Models/                  Product, ProductVariant (sizes), ProductImage, Banner, Setting, Order…
  Services/Cart.php        Session cart (prices and stock always re-read from the database)
  Services/OrderPlacer.php Places orders atomically, reserves and restores stock
database/seeders/          Demo catalogue, teams, coupons, reviews and orders
resources/views/           Blade templates: layouts/store (shop), layouts/admin, store/partials, components/icon
resources/css/store.css    Storefront design (self-hosted Inter + Barlow Condensed fonts)
resources/js/store.js      Drawers, search, gallery, sliders, filters, AJAX bag and wishlist
resources/css/admin.css    Admin panel styles (with app.css / app.js)
public/images/             Product, category, team and banner images
legacy-data/               Private backup of an older SQLite database (git-ignored)
```

## Before going live

- Set `APP_ENV=production`, `APP_DEBUG=false` and a real `APP_URL`
- Remove the demo accounts, sample orders and reviews (or seed only the catalogue)
- Replace placeholder product photos: products without their own photo show their category image
- Configure real mail delivery and your ABA account details
- Club crests and brand logos need permission from their owners for commercial use
