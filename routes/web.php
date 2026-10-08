<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Courier\DashboardController as CourierDashboardController;
use App\Http\Controllers\Courier\OrderController as CourierOrderController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Katalog publik (beranda pelanggan)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Notifikasi & profil (semua role)
    Route::get('/notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifikasi/{notification}/baca', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::patch('/notifikasi/baca-semua', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

// Area pelanggan
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
    Route::patch('/cart/{product}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{product}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/riwayat', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Area admin
Route::prefix('admin')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('products', AdminProductController::class)->except('show');

        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
        Route::patch('/orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
        Route::patch('/orders/{order}/process', [AdminOrderController::class, 'process'])->name('orders.process');
        Route::patch('/orders/{order}/ready', [AdminOrderController::class, 'ready'])->name('orders.ready');
        Route::patch('/orders/{order}/assign', [AdminOrderController::class, 'assignCourier'])->name('orders.assign');

        Route::get('/pembayaran', [AdminOrderController::class, 'payments'])->name('payments.index');
        Route::patch('/pembayaran/{order}/verifikasi', [AdminOrderController::class, 'verifyPayment'])->name('payments.verify');

        Route::get('/pengiriman', [AdminOrderController::class, 'delivery'])->name('delivery.index');
    });

// Area kurir
Route::prefix('kurir')
    ->middleware(['auth', 'role:kurir'])
    ->name('kurir.')
    ->group(function () {
        Route::get('/', [CourierDashboardController::class, 'index'])->name('dashboard');

        Route::get('/tugas', [CourierOrderController::class, 'index'])->name('tasks.index');
        Route::get('/tugas/riwayat', [CourierOrderController::class, 'history'])->name('tasks.history');
        Route::get('/tugas/{order}', [CourierOrderController::class, 'show'])->name('tasks.show');
        Route::patch('/tugas/{order}/terima', [CourierOrderController::class, 'accept'])->name('tasks.accept');
        Route::patch('/tugas/{order}/berangkat', [CourierOrderController::class, 'inTransit'])->name('tasks.transit');
        Route::patch('/tugas/{order}/selesai', [CourierOrderController::class, 'complete'])->name('tasks.complete');
    });
