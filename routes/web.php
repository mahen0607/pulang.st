<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\MidtransCallbackController;

// controller Pulang ST
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\MenukuController;

use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/promo', [PromoController::class, 'index'])->name('promo');
Route::get('/menuku', [MenukuController::class, 'index'])->name('menuku');

// Checkout untuk user biasa (bisa diakses tanpa login atau user non-admin)
Route::get('/checkout', [OrderController::class, 'checkoutPage'])->name('checkout');
Route::post('/checkout/store', [OrderController::class, 'checkoutStore'])->name('checkout.store');

// Admin & Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Dashboard admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile 
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); 
    Route::get('/profile/create', [ProfileController::class, 'create']);
    Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');
    
    // Menu CRUD
    Route::resource('menus', MenuController::class);
    Route::get('/api/menus/{category}', [MenuController::class, 'byCategory']);

    // Promotion CRUD
    Route::resource('promotions', PromotionController::class);
    
    // Order CRUD (untuk admin)
    Route::resource('orders', OrderController::class);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    // Payment 
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/process', [PaymentController::class, 'process'])->name('payments.process');
    Route::get('/payments/{order}', [PaymentController::class, 'show'])->name('payments.show');
});

// Payment callbacks (public)
Route::post('/payments/callback', [PaymentController::class, 'callback'])->name('payments.callback');
Route::get('/payments/finish', [PaymentController::class, 'finish'])->name('payments.finish');
Route::get('/payments/unfinish', [PaymentController::class, 'unfinish'])->name('payments.unfinish');
Route::get('/payments/error', [PaymentController::class, 'error'])->name('payments.error');

require __DIR__.'/auth.php';