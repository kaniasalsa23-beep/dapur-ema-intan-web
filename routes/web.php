<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSupplierQrController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\TraceabilityController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Pelanggan) — Dapur Ema Intan
|--------------------------------------------------------------------------
*/
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/kuota-ai', [CatalogController::class, 'kuotaAi'])->name('catalog.kuota_ai');
Route::get('/api/po-quota', [CatalogController::class, 'apiMonthQuota'])->name('api.po_quota');
Route::get('/api/po-date', [CatalogController::class, 'apiDateQuota'])->name('api.po_date');
Route::post('/ai/chat', [CatalogController::class, 'aiChat'])->name('ai.chat');

// Fitur Pemesanan & Pembayaran (Wajib Login Pelanggan)
Route::middleware('auth')->group(function () {
    Route::post('/orders/checkout', [CatalogController::class, 'checkout'])->name('orders.checkout');
    Route::get('/pembayaran/{order}', [\App\Http\Controllers\PaymentController::class, 'show'])->name('payment.show');
    Route::post('/pembayaran/{order}/konfirmasi', [\App\Http\Controllers\PaymentController::class, 'confirm'])->name('payment.confirm');
});

Route::get('/lacak-qr', [TraceabilityController::class, 'index'])->name('trace.index');
Route::get('/lacak', [TraceabilityController::class, 'index'])->name('order.track');
Route::get('/trace/{batch_code}', [TraceabilityController::class, 'show'])->name('trace.show');
Route::get('/verifikasi/{batch_code}', [TraceabilityController::class, 'verify'])->name('trace.verify');

// CAPTCHA SVG Lokal Offline (Refresh AJAX)
Route::get('/captcha/{context}', [CaptchaController::class, 'refresh'])->name('captcha.refresh');

/*
|--------------------------------------------------------------------------
| Portal Autentikasi Pelanggan (Terpisah dari Admin)
|--------------------------------------------------------------------------
*/
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
Route::get('/logout', fn () => redirect()->route('catalog.index'));

// Lupa & Reset Kata Sandi (Berlaku untuk Pelanggan & Admin)
Route::get('/lupa-kata-sandi', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/lupa-kata-sandi', [\App\Http\Controllers\Auth\PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-kata-sandi/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-kata-sandi/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'resetPassword'])->name('password.update');

/*
|--------------------------------------------------------------------------
| Portal Autentikasi Admin Khusus (Terpisah & Tidak Ditampilkan Mencolok)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::get('/logout', fn () => redirect()->route('admin.login'));

    Route::middleware(['admin'])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard.alias'))->name('admin.dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard.alias');
        Route::get('/kpi', [AdminDashboardController::class, 'index'])->name('admin.kpi');

        Route::get('/peringatan-margin', [AdminDashboardController::class, 'marginAlerts'])->name('admin.margin_alerts');
        Route::post('/margin-alerts/{alert}/apply', [AdminDashboardController::class, 'applyMarginOption'])->name('admin.margin_alerts.apply');

        Route::get('/pesanan', [AdminDashboardController::class, 'orders'])->name('admin.orders');
        Route::patch('/orders/{order}/status', [AdminDashboardController::class, 'updateOrderStatus'])->name('admin.orders.status');
        Route::patch('/orders/{order}/payment', [AdminDashboardController::class, 'updatePaymentStatus'])->name('admin.orders.payment');
        Route::put('/ingredients/{ingredient}', [AdminDashboardController::class, 'updateIngredient'])->name('admin.ingredients.update');

        Route::get('/pemasok-qr', [AdminSupplierQrController::class, 'index'])->name('admin.suppliers_qr');
        Route::get('/suppliers-qr', fn () => redirect()->route('admin.suppliers_qr'));
        Route::post('/suppliers', [AdminSupplierQrController::class, 'storeSupplier'])->name('admin.suppliers.store');
        Route::put('/suppliers/{supplier}', [AdminSupplierQrController::class, 'updateSupplier'])->name('admin.suppliers.update');
        Route::delete('/suppliers/{supplier}', [AdminSupplierQrController::class, 'destroySupplier'])->name('admin.suppliers.destroy');
        Route::post('/batches', [AdminSupplierQrController::class, 'storeBatch'])->name('admin.batches.store');
        Route::match(['put', 'patch'], '/batches/{batch}', [AdminSupplierQrController::class, 'updateBatch'])->name('admin.batches.update');
        Route::delete('/batches/{batch}', [AdminSupplierQrController::class, 'destroyBatch'])->name('admin.batches.destroy');

        Route::get('/kalender-po', [\App\Http\Controllers\Admin\AdminPoQuotaController::class, 'index'])->name('admin.po_quotas');
        Route::get('/kuota-po', fn () => redirect()->route('admin.po_quotas'));
        Route::post('/kalender-po', [\App\Http\Controllers\Admin\AdminPoQuotaController::class, 'save'])->name('admin.po_quotas.save');
        Route::patch('/kalender-po/status', [\App\Http\Controllers\Admin\AdminPoQuotaController::class, 'quickStatus'])->name('admin.po_quotas.status');
        Route::delete('/kalender-po/{schedule}', [\App\Http\Controllers\Admin\AdminPoQuotaController::class, 'destroy'])->name('admin.po_quotas.destroy');

        Route::get('/pratinjau-qr', fn () => redirect()->route('admin.suppliers_qr'))->name('admin.preview_qr');

        Route::get('/pengaturan-toko', [\App\Http\Controllers\Admin\AdminStoreSettingController::class, 'edit'])->name('admin.settings');
        Route::put('/pengaturan-toko', [\App\Http\Controllers\Admin\AdminStoreSettingController::class, 'update'])->name('admin.settings.update');

        Route::get('/profil', [\App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('admin.profile');
        Route::put('/profil', [\App\Http\Controllers\Admin\AdminProfileController::class, 'updateProfile'])->name('admin.profile.update');
        Route::put('/profil/password', [\App\Http\Controllers\Admin\AdminProfileController::class, 'updatePassword'])->name('admin.profile.password');
    });
});
