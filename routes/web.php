<?php

use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\CommercialController as AdminCommercialController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExpenseController as AdminExpenseController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductFormatController as AdminProductFormatController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\PurchaseController as AdminPurchaseController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\SourceController as AdminSourceController;
use App\Http\Controllers\Admin\StockController as AdminStockController;
use App\Http\Controllers\Admin\SupplierController as AdminSupplierController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Commercial\BalanceController;
use App\Http\Controllers\Commercial\ClientController;
use App\Http\Controllers\Commercial\DashboardController;
use App\Http\Controllers\Commercial\OrderController;
use App\Http\Controllers\Commercial\ProfileController;
use App\Http\Controllers\Commercial\SalesController;
use App\Http\Controllers\Public\CartController as PublicCartController;
use App\Http\Controllers\Public\CheckoutController as PublicCheckoutController;
use App\Http\Controllers\Public\HomeController as PublicHomeController;
use App\Http\Controllers\Public\ProductController as PublicProductController;
use App\Http\Controllers\Public\SourceController as PublicSourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicHomeController::class)->name('public.home');
Route::get('/products', [PublicProductController::class, 'index'])->name('public.products.index');
Route::get('/products/{slug}', [PublicProductController::class, 'show'])->name('public.products.show');
Route::get('/sources', [PublicSourceController::class, 'index'])->name('public.sources.index');
Route::get('/sources/{slug}', [PublicSourceController::class, 'show'])->name('public.sources.show');

Route::get('/cart', [PublicCartController::class, 'index'])->name('public.cart.index');
Route::post('/cart/add', [PublicCartController::class, 'store'])->name('public.cart.store');
Route::patch('/cart/{productFormat}', [PublicCartController::class, 'update'])->name('public.cart.update');
Route::delete('/cart/{productFormat}', [PublicCartController::class, 'destroy'])->name('public.cart.destroy');
Route::get('/checkout', [PublicCheckoutController::class, 'create'])->name('public.checkout.create');
Route::post('/checkout', [PublicCheckoutController::class, 'store'])->name('public.checkout.store');
Route::get('/order-confirmation/{order:number}', [PublicCheckoutController::class, 'confirmation'])
    ->middleware('signed')
    ->name('public.orders.confirmation');

Route::middleware('guest')->group(function () {
    Route::get('/connexion', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/connexion', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/deconnexion', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:admin'])
    ->group(function () {
        Route::redirect('/', '/admin/dashboard')->name('home');
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::resource('commercials', AdminCommercialController::class)->except('destroy');
        Route::patch('/commercials/{commercial}/status', [AdminCommercialController::class, 'toggleStatus'])
            ->whereNumber('commercial')->name('commercials.status');

        Route::resource('clients', AdminClientController::class)->except('destroy');
        Route::patch('/clients/{client}/archive', [AdminClientController::class, 'archive'])
            ->name('clients.archive');

        Route::resource('products', AdminProductController::class)->except('destroy');
        Route::patch('/products/{product}/archive', [AdminProductController::class, 'archive'])
            ->name('products.archive');
        Route::patch('/products/{product}/hide', [AdminProductController::class, 'hide'])
            ->name('products.hide');

        Route::resource('sources', AdminSourceController::class)->except('destroy');
        Route::patch('/sources/{source}/archive', [AdminSourceController::class, 'archive'])
            ->name('sources.archive');

        Route::get('/product-formats', [AdminProductFormatController::class, 'index'])->name('formats.index');
        Route::get('/product-formats/create', [AdminProductFormatController::class, 'create'])->name('formats.create');
        Route::post('/product-formats', [AdminProductFormatController::class, 'store'])->name('formats.store');
        Route::get('/product-formats/{format}/edit', [AdminProductFormatController::class, 'edit'])->name('formats.edit');
        Route::put('/product-formats/{format}', [AdminProductFormatController::class, 'update'])->name('formats.update');
        Route::patch('/product-formats/{format}/archive', [AdminProductFormatController::class, 'archive'])
            ->name('formats.archive');

        Route::resource('suppliers', AdminSupplierController::class)->except('destroy');
        Route::patch('/suppliers/{supplier}/archive', [AdminSupplierController::class, 'archive'])
            ->name('suppliers.archive');

        Route::resource('purchases', AdminPurchaseController::class)->only(['index', 'create', 'store', 'show']);

        Route::get('/stock', [AdminStockController::class, 'index'])->name('stock.index');
        Route::get('/stock/movements', [AdminStockController::class, 'movements'])->name('stock.movements');

        Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
        Route::get('/payments', AdminPaymentController::class)->name('payments.index');
        Route::resource('expenses', AdminExpenseController::class)->except(['show', 'destroy']);
        Route::get('/reports', AdminReportController::class)->name('reports.index');

        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
        Route::get('/users', AdminUserController::class)->name('users.index');
        Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile.show');
        Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    });

Route::prefix('commercial')
    ->name('commercial.')
    ->middleware(['auth', 'active', 'role:commercial'])
    ->group(function () {
        Route::redirect('/', '/commercial/dashboard')->name('home');
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->whereNumber('order')
            ->name('orders.show');

        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('/clients/{client}', [ClientController::class, 'show'])
            ->whereNumber('client')
            ->name('clients.show');

        Route::get('/sales', SalesController::class)->name('sales.index');
        Route::get('/balance', BalanceController::class)->name('balance.index');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });
