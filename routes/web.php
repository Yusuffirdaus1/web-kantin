<?php

use App\Http\Controllers\Admin\BalanceController as AdminBalanceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\StoreController as AdminStoreController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BalanceController;
use App\Http\Controllers\BuyerOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Http\Controllers\Seller\WithdrawalController as SellerWithdrawalController;
use App\Http\Controllers\StoreFrontController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', [StoreFrontController::class, 'index'])->name('home');

// Store listing and catalog
Route::get('/stores', [StoreFrontController::class, 'index'])->name('stores.index');
Route::get('/stores/{store}', [StoreFrontController::class, 'show'])->name('stores.show');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LogoutController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Notification Routes (for all authenticated users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unread-count');
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::post('/{notification}/read', [NotificationController::class, 'markAsRead'])->name('mark-read');
    Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
});

/*
|--------------------------------------------------------------------------
| Buyer Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:buyer'])->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/add', function () {
        return redirect()->route('stores.index')->with('error', 'Silakan gunakan tombol "Add to Cart" pada produk untuk menambah item ke keranjang.');
    });
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    
    // Buyer Orders
    Route::get('/my/orders', [BuyerOrderController::class, 'index'])->name('buyer.orders.index');
    Route::get('/my/orders/{order}', [BuyerOrderController::class, 'show'])->name('buyer.orders.show');
    Route::post('/my/orders/{order}/upload-proof', [BuyerOrderController::class, 'uploadProof'])->name('buyer.orders.upload-proof');
    Route::post('/my/orders/{order}/cancel', [BuyerOrderController::class, 'cancel'])->name('buyer.orders.cancel');
    Route::post('/my/orders/{order}/confirm-received', [BuyerOrderController::class, 'confirmReceived'])->name('buyer.orders.confirm-received');
    
    // Balance / Top-up
    Route::get('/balance', [BalanceController::class, 'index'])->name('balance.index');
    Route::post('/balance/request', [BalanceController::class, 'request'])->name('balance.request');
});

/*
|--------------------------------------------------------------------------
| Seller Routes
|--------------------------------------------------------------------------
*/

Route::prefix('seller')->name('seller.')->middleware(['auth', 'role:seller'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
    
    // Stores
    Route::get('/stores', [SellerStoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/create', [SellerStoreController::class, 'create'])->name('stores.create');
    Route::post('/stores', [SellerStoreController::class, 'store'])->name('stores.store');
    Route::get('/stores/{store}/edit', [SellerStoreController::class, 'edit'])->name('stores.edit');
    Route::put('/stores/{store}', [SellerStoreController::class, 'update'])->name('stores.update');
    Route::delete('/stores/{store}', [SellerStoreController::class, 'destroy'])->name('stores.destroy');
    
    // Products
    Route::get('/stores/{store}/products', [SellerProductController::class, 'index'])->name('stores.products.index');
    Route::get('/stores/{store}/products/create', [SellerProductController::class, 'create'])->name('stores.products.create');
    Route::post('/stores/{store}/products', [SellerProductController::class, 'store'])->name('stores.products.store');
    Route::get('/stores/{store}/products/{product}/edit', [SellerProductController::class, 'edit'])->name('stores.products.edit');
    Route::put('/stores/{store}/products/{product}', [SellerProductController::class, 'update'])->name('stores.products.update');
    Route::delete('/stores/{store}/products/{product}', [SellerProductController::class, 'destroy'])->name('stores.products.destroy');
    
    // Orders
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/confirm', [SellerOrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{order}/ready', [SellerOrderController::class, 'ready'])->name('orders.ready');
    Route::post('/orders/{order}/reject', [SellerOrderController::class, 'reject'])->name('orders.reject');
    Route::post('/orders/{order}/complete', [SellerOrderController::class, 'complete'])->name('orders.complete');
    
    // Reports
    Route::get('/reports/revenue', [SellerReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/history', [SellerReportController::class, 'history'])->name('reports.history');
    
    // Withdrawals
    Route::get('/withdrawals', [SellerWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/request', [SellerWithdrawalController::class, 'request'])->name('withdrawals.request');
    
    // API for polling
    Route::get('/api/check-updates', [SellerDashboardController::class, 'checkUpdates'])->name('api.check-updates');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::resource('users', AdminUserController::class);
    
    // Balance Management
    Route::get('/balance', [AdminBalanceController::class, 'index'])->name('balance.index');
    Route::get('/balance/{user}/topup', [AdminBalanceController::class, 'topup'])->name('balance.topup');
    Route::post('/balance/{user}/topup', [AdminBalanceController::class, 'storeTopup'])->name('balance.store-topup');
    Route::get('/balance/{user}/transactions', [AdminBalanceController::class, 'transactions'])->name('balance.transactions');
    Route::post('/balance/topup/{topup}/approve', [AdminBalanceController::class, 'approveTopup'])->name('balance.approve-topup');
    Route::post('/balance/topup/{topup}/reject', [AdminBalanceController::class, 'rejectTopup'])->name('balance.reject-topup');
    
    // Withdrawal Management
    Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/{withdrawal}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/withdrawals/{withdrawal}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');
    
    // Store Management
    Route::get('/stores', [AdminStoreController::class, 'index'])->name('stores.index');
    Route::get('/stores/create', [AdminStoreController::class, 'create'])->name('stores.create');
    Route::post('/stores', [AdminStoreController::class, 'store'])->name('stores.store');
    Route::get('/stores/{store}/edit', [AdminStoreController::class, 'edit'])->name('stores.edit');
    Route::put('/stores/{store}', [AdminStoreController::class, 'update'])->name('stores.update');
    Route::post('/stores/{store}/toggle-active', [AdminStoreController::class, 'toggleActive'])->name('stores.toggle-active');
    
    // Order Monitoring
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    
    // Reports
    Route::get('/reports/revenue', [AdminReportController::class, 'revenue'])->name('reports.revenue');
    Route::get('/reports/history', [AdminReportController::class, 'history'])->name('reports.history');
});

