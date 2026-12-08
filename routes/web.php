<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\TicketController;

Route::get('/', [StoreController::class, 'index'])->name('store.index');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->middleware('throttle:10,1')->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->middleware('throttle:5,1')->name('admin.login.submit');
    Route::get('/admin/register', [AuthController::class, 'showAdminRegister'])->middleware('throttle:10,1')->name('admin.register');
    Route::post('/admin/register', [AuthController::class, 'adminRegister'])->middleware('throttle:5,1')->name('admin.register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders/{order}/success', [CheckoutController::class, 'success'])->name('order.success');
    Route::get('/account/profile', [AccountController::class, 'edit'])->name('account.profile');
    Route::put('/account/profile', [AccountController::class, 'update'])->name('account.profile.update');
    Route::post('/account/kyc', [AccountController::class, 'submitKyc'])->name('account.kyc');
    Route::get('/support/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/support/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/support/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/support/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/support/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
});

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}', [AdminController::class, 'updateOrder'])->name('orders.update');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::get('/users/{user}/kyc-document', [AdminController::class, 'kycDocument'])->name('users.kyc');
    Route::get('/tickets', [AdminController::class, 'tickets'])->name('tickets');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');
});
