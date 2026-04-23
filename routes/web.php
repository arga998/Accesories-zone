<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController  as AdminDashboard;
use App\Http\Controllers\Admin\CategoryController   as AdminCategory;
use App\Http\Controllers\Admin\ProductController    as AdminProduct;
use App\Http\Controllers\Admin\OrderController      as AdminOrder;
use App\Http\Controllers\Admin\UserController       as AdminUser;
use App\Http\Controllers\Admin\SearchController     as AdminSearch;
use App\Http\Controllers\ResiController;

// ─── Landing Page ──────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// ─── Produk (public) ───────────────────────────────────────
Route::get('/products',      [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// ─── Midtrans Webhook ──────────────────────────────────────
Route::post('/webhook/midtrans', [CheckoutController::class, 'webhook'])
     ->name('midtrans.webhook')
     ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// ─── Auth Required ─────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Customer Dashboard
    Route::get('/customer/dashboard', function () {
        if (auth()->user()->role !== 'customer') {
            return redirect()->route('admin.dashboard');
        }
        return view('customer.dashboard');
    })->name('customer.dashboard');

    // Profile (Akun Saya)
    Route::get('/profile',            [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile',         [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keranjang
    Route::get('/cart',         [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add',    [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{id}',  [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout',              [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout',             [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/payment/{id}', [CheckoutController::class, 'payment'])->name('checkout.payment');
    Route::get('/checkout/success/{id}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Cek Resi
    Route::get('/cek-resi',  [ResiController::class, 'index'])->name('cek-resi');
    Route::post('/cek-resi', [ResiController::class, 'cek'])->name('cek-resi.post');

    // Pesanan User
    Route::get('/orders', function () {
        $orders = auth()->user()->orders()->latest('order_date')->paginate(10);
        return view('orders.index', compact('orders'));
    })->name('orders.index');

});

// ─── Admin ─────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Search (AJAX)
    Route::get('/search', AdminSearch::class)->name('search');

    Route::resource('categories', AdminCategory::class)->parameters(['categories' => 'id']);
    Route::resource('products',   AdminProduct::class)->parameters(['products'   => 'id']);

    Route::get('/orders',               [AdminOrder::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}',          [AdminOrder::class, 'show'])->name('orders.show');
    Route::patch('/orders/{id}/status', [AdminOrder::class, 'updateStatus'])->name('orders.updateStatus');

    Route::get('/users',         [AdminUser::class, 'index'])->name('users.index');
    Route::get('/users/{id}',    [AdminUser::class, 'show'])->name('users.show');
    Route::delete('/users/{id}', [AdminUser::class, 'destroy'])->name('users.destroy');

});


// ─── Static Pages ──────────────────────────────────────────
Route::get('/pages/faq',          fn() => view('pages.faq'))->name('pages.faq');
Route::get('/pages/pengiriman',   fn() => view('pages.pengiriman'))->name('pages.pengiriman');
Route::get('/pages/pengembalian', fn() => view('pages.returns'))->name('pages.returns');
Route::get('/pages/privacy',      fn() => view('pages.privacy'))->name('pages.privacy');
Route::get('/pages/terms',        fn() => view('pages.terms'))->name('pages.terms');
Route::get('/tentang-kami',       fn() => view('pages.about'))->name('pages.about');


// ─── Banner Routes (Admin) ──────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/banners',                   [\App\Http\Controllers\Admin\BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners',                  [\App\Http\Controllers\Admin\BannerController::class, 'store'])->name('banners.store');
    Route::patch('/banners/{banner}/toggle', [\App\Http\Controllers\Admin\BannerController::class, 'toggleActive'])->name('banners.toggle');
    Route::patch('/banners/{banner}/up',     [\App\Http\Controllers\Admin\BannerController::class, 'moveUp'])->name('banners.moveUp');
    Route::patch('/banners/{banner}/down',   [\App\Http\Controllers\Admin\BannerController::class, 'moveDown'])->name('banners.moveDown');
    Route::delete('/banners/{banner}',       [\App\Http\Controllers\Admin\BannerController::class, 'destroy'])->name('banners.destroy');
});

// ─── Voucher Routes (Admin) ─────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('vouchers', \App\Http\Controllers\Admin\VoucherController::class);
});

// ─── Voucher Check (Customer AJAX) ─────────────────────────
Route::post('/voucher/check', [\App\Http\Controllers\VoucherController::class, 'check'])
     ->name('voucher.check')
     ->middleware('auth');

require __DIR__.'/auth.php';