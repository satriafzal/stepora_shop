<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\Admin\AdminBannerController;
use App\Http\Controllers\Api\Admin\AdminBrandCategoryController;
use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\Admin\AdminOrderController;
use App\Http\Controllers\Api\Admin\AdminProductController;
use App\Http\Controllers\Api\Admin\AdminReportController;
use App\Http\Controllers\Api\Admin\AdminReviewController;
use App\Http\Controllers\Api\Admin\AdminStoreSettingController;
use App\Http\Controllers\Api\Admin\AdminUserController;
use App\Http\Controllers\Api\Admin\AdminVoucherController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\VoucherController;
use App\Http\Controllers\Api\WishlistController;
use Illuminate\Support\Facades\Route;

// Public Authentication Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

// Storefront Public Catalog Routes
Route::get('/banners', [CatalogController::class, 'banners']);
Route::get('/brands', [CatalogController::class, 'brands']);
Route::get('/categories', [CatalogController::class, 'categories']);
Route::get('/products', [CatalogController::class, 'products']);
Route::get('/products/{slug}', [CatalogController::class, 'show']);

// Authenticated User Routes (Customer & Admin)
Route::middleware(['auth:sanctum', 'active'])->group(function () {
    Route::get('/user', [AuthController::class, 'me']);

    Route::prefix('auth')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });

    // Profile & Password
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

    // Address Book
    Route::get('/addresses', [AddressController::class, 'index']);
    Route::post('/addresses', [AddressController::class, 'store']);
    Route::put('/addresses/{address}', [AddressController::class, 'update']);
    Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault']);
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy']);

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist', [WishlistController::class, 'store']);
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy']);

    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::patch('/cart/{cartItem}', [CartController::class, 'update']);
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy']);
    Route::delete('/cart', [CartController::class, 'clear']);

    // Vouchers
    Route::get('/vouchers/active', [VoucherController::class, 'active']);
    Route::post('/vouchers/validate', [VoucherController::class, 'validateCode']);

    // Orders & Payment Lifecycle
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{orderCode}', [OrderController::class, 'show']);
    Route::post('/orders/{orderCode}/pay', [OrderController::class, 'pay']);
    Route::patch('/orders/{orderCode}/cancel', [OrderController::class, 'cancel']);
    Route::patch('/orders/{orderCode}/complete', [OrderController::class, 'complete']);

    // Verified Buyer Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);

    // Admin Protected Routes (Role === 'admin')
    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::get('/store-settings', [AdminStoreSettingController::class, 'show']);
        Route::put('/store-settings', [AdminStoreSettingController::class, 'update']);

        // Admin Dashboard Analytics & Quick Restock
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);
        Route::patch('/variants/{variant}/restock', [AdminDashboardController::class, 'restockVariant']);

        // Admin Products & SKU Matrix CRUD
        Route::get('/products', [AdminProductController::class, 'index']);
        Route::post('/products', [AdminProductController::class, 'store']);
        Route::put('/products/{product}', [AdminProductController::class, 'update']);
        Route::patch('/products/{product}/toggle-active', [AdminProductController::class, 'toggleActive']);
        Route::delete('/products/{product}', [AdminProductController::class, 'destroy']);

        // Admin Brands & Categories Master Data CRUD
        Route::get('/brands', [AdminBrandCategoryController::class, 'indexBrands']);
        Route::post('/brands', [AdminBrandCategoryController::class, 'storeBrand']);
        Route::put('/brands/{brand}', [AdminBrandCategoryController::class, 'updateBrand']);
        Route::delete('/brands/{brand}', [AdminBrandCategoryController::class, 'destroyBrand']);

        Route::get('/categories', [AdminBrandCategoryController::class, 'indexCategories']);
        Route::post('/categories', [AdminBrandCategoryController::class, 'storeCategory']);
        Route::put('/categories/{category}', [AdminBrandCategoryController::class, 'updateCategory']);
        Route::delete('/categories/{category}', [AdminBrandCategoryController::class, 'destroyCategory']);

        // Admin Vouchers Management
        Route::get('/vouchers', [AdminVoucherController::class, 'index']);
        Route::post('/vouchers', [AdminVoucherController::class, 'store']);
        Route::put('/vouchers/{voucher}', [AdminVoucherController::class, 'update']);
        Route::patch('/vouchers/{voucher}/toggle-active', [AdminVoucherController::class, 'toggleActive']);
        Route::delete('/vouchers/{voucher}', [AdminVoucherController::class, 'destroy']);

        // Admin Hero Banners Management
        Route::get('/banners', [AdminBannerController::class, 'index']);
        Route::post('/banners', [AdminBannerController::class, 'store']);
        Route::post('/banners/reorder', [AdminBannerController::class, 'reorder']);
        Route::put('/banners/{banner}', [AdminBannerController::class, 'update']);
        Route::patch('/banners/{banner}/toggle-active', [AdminBannerController::class, 'toggleActive']);
        Route::delete('/banners/{banner}', [AdminBannerController::class, 'destroy']);

        // Admin Orders Management
        Route::get('/orders', [AdminOrderController::class, 'index']);
        Route::patch('/orders/{orderCode}/ship', [AdminOrderController::class, 'ship']);
        Route::patch('/orders/{orderCode}/complete', [AdminOrderController::class, 'complete']);
        Route::patch('/orders/{orderCode}/cancel', [AdminOrderController::class, 'cancel']);

        // Admin Users Management & Suspend Control
        Route::get('/users', [AdminUserController::class, 'index']);
        Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus']);

        // Admin Reviews Moderation
        Route::get('/reviews', [AdminReviewController::class, 'index']);
        Route::patch('/reviews/{review}/toggle-visibility', [AdminReviewController::class, 'toggleVisibility']);
        Route::delete('/reviews/{review}', [AdminReviewController::class, 'destroy']);

        // Admin Sales Reports & CSV Export
        Route::get('/reports', [AdminReportController::class, 'index']);
        Route::get('/reports/export', [AdminReportController::class, 'exportCsv']);
    });
});
