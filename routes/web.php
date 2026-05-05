<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\AttributeController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\StockLogController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\BlogController as FrontendBlogController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\CouponController as FrontendCouponController;
use App\Http\Controllers\Frontend\AccountController as FrontendAccountController;
use App\Http\Controllers\Frontend\AuthController as FrontendAuthController;

/* |-------------------------------------------------------------------------- | Web Routes |-------------------------------------------------------------------------- */

// Customer Frontend Routes
Route::get('/', [HomeController::class , 'index'])->name('home');
Route::get('/search', [HomeController::class , 'search'])->name('search');
Route::get('/contact', [HomeController::class , 'contact'])->name('contact');
Route::post('/contact', [HomeController::class , 'storeContact'])->name('contact.store');

Route::get('/san-pham', [FrontendProductController::class , 'index'])->name('products.all');
Route::get('/danh-muc/{slug}', [FrontendProductController::class , 'index'])->name('category.show');
Route::get('/san-pham/{slug}', [FrontendProductController::class , 'show'])->name('product.details');
Route::post('/san-pham/{id}/danh-gia', [FrontendProductController::class , 'storeReview'])->name('review.store');

Route::get('/cart', [CartController::class , 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class , 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class , 'update'])->name('cart.update');
Route::post('/cart/clear', [CartController::class , 'clear'])->name('cart.clear');
Route::delete('/cart/remove/{id}', [CartController::class , 'remove'])->name('cart.remove');
Route::post('/cart/coupon', [CartController::class , 'applyCoupon'])->name('cart.coupon.apply');
Route::get('/cart/coupon/remove', [CartController::class , 'removeCoupon'])->name('cart.coupon.remove');

Route::get('/cart/api/data', [CartController::class, 'getCartData'])->name('api.cart.data');

// AI Chatbot
Route::post('/api/ai/ask', [\App\Http\Controllers\Frontend\AiChatController::class, 'ask'])->name('api.ai.ask');
Route::get('/api/ai/recommend/{id}', [FrontendProductController::class, 'recommend'])->name('api.ai.recommend');

Route::get('/api/quick-view/{slug}', [HomeController::class , 'quickView'])->name('api.quick-view');

Route::get('/tin-tuc', [FrontendBlogController::class , 'index'])->name('blog.index');
Route::get('/tin-tuc/{slug}', [FrontendBlogController::class , 'show'])->name('blog.show');
Route::get('/ma-giam-gia', [FrontendCouponController::class , 'index'])->name('coupon.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/checkout', [CheckoutController::class , 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class , 'process'])->name('checkout.process');
    Route::get('/checkout/vnpay/return', [CheckoutController::class, 'vnpayReturn'])->name('vnpay.return');
});

// ─── Customer Auth Routes ───
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [FrontendAuthController::class , 'showLogin'])->name('customer.login');
    Route::post('/dang-nhap', [FrontendAuthController::class , 'login'])->name('customer.login.post');
    Route::get('/dang-ky', [FrontendAuthController::class , 'showRegister'])->name('customer.register');
    Route::post('/dang-ky', [FrontendAuthController::class , 'register'])->name('customer.register.post');
});
Route::post('/dang-xuat', [FrontendAuthController::class , 'logout'])->name('account.logout');

Route::middleware(['auth'])->prefix('tai-khoan')->group(function () {
    Route::get('/bang-dieu-khien', [FrontendAccountController::class , 'dashboard'])->name('account.dashboard');
    Route::get('/don-hang', [FrontendAccountController::class , 'orders'])->name('account.orders');
    Route::get('/don-hang/{order_code}', [FrontendAccountController::class , 'orderShow'])->name('account.orders.show');
    Route::get('/thong-tin-ca-nhan', [FrontendAccountController::class , 'profile'])->name('account.profile');
    Route::put('/thong-tin-ca-nhan', [FrontendAccountController::class , 'updateProfile'])->name('account.profile.update');
    Route::put('/doi-mat-khau', [FrontendAccountController::class , 'updatePassword'])->name('account.password.update');
});

Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class , 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class , 'login'])->name('admin.login.post');
    Route::post('/logout', [AuthController::class , 'logout'])->name('admin.logout');

    Route::middleware(['auth', 'is_admin'])->name('admin.')->group(function () {
            Route::get('/', [DashboardController::class , 'index'])->name('dashboard');

            Route::resource('categories', CategoryController::class);
            Route::resource('brands', BrandController::class);
            Route::get('products/export', [ProductController::class , 'exportCsv'])->name('products.export');
            Route::resource('products', ProductController::class);
            Route::get('orders/export', [OrderController::class , 'exportCsv'])->name('orders.export');
            Route::get('orders/{order}/print', [OrderController::class , 'print'])->name('orders.print');
            Route::resource('orders', OrderController::class);
            Route::resource('users', UserController::class);
            Route::resource('banners', BannerController::class);
            Route::resource('blogs', BlogController::class);
            Route::resource('coupons', CouponController::class);

            // Catalog Advanced
            Route::resource('attributes', AttributeController::class);
            Route::post('attributes/{attribute}/values', [AttributeController::class , 'storeValue'])->name('attributes.values.store');
            Route::delete('attribute-values/{value}', [AttributeController::class , 'destroyValue'])->name('attribute_values.destroy');

            // Product Advanced (Gallery & Variants)
            Route::post('products/{product}/gallery', [ProductController::class , 'storeGallery'])->name('products.gallery.store');
            Route::delete('products/gallery/{image}', [ProductController::class , 'destroyGallery'])->name('products.gallery.destroy');

            Route::get('products/{product}/variants', [ProductController::class , 'variants'])->name('products.variants');
            Route::post('products/{product}/variants', [ProductController::class , 'storeVariant'])->name('products.variants.store');
            Route::put('products/variants/{variant}', [ProductController::class , 'updateVariant'])->name('products.variants.update');
            Route::delete('products/variants/{variant}', [ProductController::class , 'destroyVariant'])->name('products.variants.destroy');

            // Customer Interaction & Settings
            Route::resource('contacts', ContactController::class)->only(['index', 'show', 'destroy']);
            Route::resource('reviews', ReviewController::class)->only(['index', 'destroy']);
            Route::get('settings', [SettingController::class , 'index'])->name('settings.index');
            Route::post('settings', [SettingController::class , 'update'])->name('settings.update');

            // Phase 5: Procurement & Inventory
            Route::resource('suppliers', SupplierController::class);
            Route::get('purchase_orders/export', [PurchaseOrderController::class , 'exportCsv'])->name('purchase_orders.export');
            Route::resource('purchase_orders', PurchaseOrderController::class)->only(['index', 'create', 'store', 'show']);
            Route::get('stock-logs/export', [StockLogController::class , 'exportCsv'])->name('stock_logs.export');
            Route::get('stock-logs', [StockLogController::class , 'index'])->name('stock_logs.index');
        }
        );    });
