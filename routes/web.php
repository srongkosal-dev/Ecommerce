<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

// Storefront
Route::get('/', HomeController::class)->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/category/{category}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/team/{team}', [ShopController::class, 'team'])->name('shop.team');
Route::get('/brand/{brand}', [ShopController::class, 'brand'])->name('shop.brand');
Route::get('/sale', [ShopController::class, 'sale'])->name('shop.sale');
Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
Route::get('/search/suggest', [ShopController::class, 'suggest'])->middleware('throttle:60,1')->name('search.suggest');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/drawer', [CartController::class, 'drawer'])->name('cart.drawer');
Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{key}', [CartController::class, 'remove'])->name('cart.remove');

// Buying needs an account. Browsing and filling the bag do not.
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/order/{order}/thank-you', [CheckoutController::class, 'success'])->name('checkout.success');

    // Online payment. Each limit has its own name so polling does not use up the others.
    Route::get('/order/{order}/pay', [PaymentController::class, 'show'])->name('payment.show');
    Route::get('/order/{order}/payment-status', [PaymentController::class, 'status'])->middleware('throttle:120,1,pay-status')->name('payment.status');
    Route::post('/order/{order}/pay/new-code', [PaymentController::class, 'renew'])->middleware('throttle:10,1,pay-renew')->name('payment.renew');
    Route::post('/order/{order}/pay/simulate', [PaymentController::class, 'simulate'])->middleware('throttle:30,1,pay-simulate')->name('payment.simulate');
});

// Content pages
Route::get('/about', [PageController::class, 'about'])->name('pages.about');
Route::get('/help', [PageController::class, 'help'])->name('pages.help');
Route::get('/size-guide', [PageController::class, 'sizeGuide'])->name('pages.size-guide');
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact');
Route::post('/contact', [PageController::class, 'sendContact'])->middleware('throttle:5,1')->name('pages.contact.send');
Route::post('/newsletter', [PageController::class, 'subscribe'])->middleware('throttle:5,1')->name('newsletter.subscribe');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Customer account
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::get('/account/orders/{order}', [AccountController::class, 'order'])->name('account.order');
    Route::post('/account/orders/{order}/cancel', [AccountController::class, 'cancel'])->name('account.order.cancel');
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    Route::post('/product/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
});

// Admin panel
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('products', Admin\ProductController::class)->except('show');
    Route::resource('categories', Admin\CategoryController::class)->except('show');
    Route::resource('coupons', Admin\CouponController::class)->except('show');
    Route::resource('brands', Admin\BrandController::class)->except('show');
    Route::resource('teams', Admin\TeamController::class)->except('show');
    Route::resource('banners', Admin\BannerController::class)->except('show');
    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments/{payment}/check', [Admin\PaymentController::class, 'check'])->name('payments.check');
    Route::post('payments/{payment}/handled', [Admin\PaymentController::class, 'handled'])->name('payments.handled');
    Route::get('customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::put('reviews/{review}', [Admin\ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::get('messages', [Admin\MessageController::class, 'index'])->name('messages.index');
    Route::put('messages/{message}', [Admin\MessageController::class, 'update'])->name('messages.update');
    Route::get('subscribers', [Admin\MessageController::class, 'subscribers'])->name('subscribers.index');
});
