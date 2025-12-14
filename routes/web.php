<?php

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\PendapatanController;

// controller Pulang ST
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\MenukuController;
use App\Http\Controllers\CheckoutController;

use App\Http\Controllers\User\HomeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/promo', [PromoController::class, 'index'])->name('promo');
Route::get('/menuku', [MenukuController::class, 'index'])->name('menuku');

Route::get('/api/menus', [MenuController::class, 'apiIndex'])->name('api.menus');

// Checkout
Route::get('/checkout', [OrderController::class, 'checkoutPage'])->name('checkout');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::post('/checkout/create', [CheckoutController::class, 'createTransaction'])->name('checkout.create');

// Admin & Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); 
    Route::get('/profile/create', [ProfileController::class, 'create']);
    Route::post('/profile', [ProfileController::class, 'store'])->name('profile.store');
    
    Route::resource('menus', MenuController::class);
    Route::get('/api/menus/{category}', [MenuController::class, 'byCategory']);

    Route::resource('promotions', PromotionController::class);
    
    Route::resource('orders', OrderController::class);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    
    Route::get('/pendapatan', [PendapatanController::class, 'index'])->name('pendapatan.index');
    
    Route::post('/payment/snap/{orderId}', [PaymentController::class, 'createSnapToken'])
        ->name('payment.snap');
    
    Route::get('/payment/check/{orderId}', [PaymentController::class, 'checkStatus'])
        ->name('payment.check');
});

// callbacks Midtrans
Route::post('/midtrans/callback', [PaymentController::class, 'callback']);
Route::get('/payments/finish', [PaymentController::class, 'finish']);
Route::get('/payments/unfinish', [PaymentController::class, 'unfinish']);
Route::get('/payments/error', [PaymentController::class, 'error']);

require __DIR__.'/auth.php';