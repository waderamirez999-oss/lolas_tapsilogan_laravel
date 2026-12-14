<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDishController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CateringController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/food/{dish}', [PageController::class, 'food'])->name('food');

// Cart (stored in the session)
Route::post('/cart/add/{dish}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/item/{dish}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/line/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/line/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/cart/promo', [CartController::class, 'promo'])->name('cart.promo');

// Checkout
Route::get('/order', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/{order}/confirmation', [OrderController::class, 'confirmation'])->name('order.confirmation');

// GCash QR payment
Route::get('/order/{order}/pay', [PaymentController::class, 'show'])->name('order.pay');
Route::post('/order/{order}/pay', [PaymentController::class, 'submit'])->name('order.pay.submit');
Route::post('/order/{order}/pay-on-pickup', [PaymentController::class, 'cod'])->name('order.pay.cod');

// Order tracking
Route::get('/track', [TrackingController::class, 'form'])->name('track.form');
Route::post('/track', [TrackingController::class, 'lookup'])->name('track.lookup');
Route::get('/track/{order}', [TrackingController::class, 'show'])->name('order.track');

// Catering
Route::get('/catering', [CateringController::class, 'index'])->name('catering.index');
Route::get('/catering/request', [CateringController::class, 'create'])->name('catering.request');
Route::post('/catering/request', [CateringController::class, 'store'])->name('catering.store');
Route::get('/packages', [CateringController::class, 'packages'])->name('packages');

// Admin login (public)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin area (login required)
Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/kitchen', [AdminController::class, 'kitchen'])->name('kitchen');
    Route::patch('/orders/{order}/status', [AdminController::class, 'orderStatus'])->name('orders.status');

    Route::get('/payments', [AdminController::class, 'payments'])->name('payments');
    Route::post('/payments/gcash', [AdminController::class, 'saveGcash'])->name('payments.gcash');
    Route::post('/payments/{order}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
    Route::post('/payments/{order}/reject', [AdminController::class, 'rejectPayment'])->name('payments.reject');
    Route::get('/payments/{order}/proof', [AdminController::class, 'proof'])->name('payments.proof');

    Route::get('/catering', [AdminController::class, 'catering'])->name('catering');
    Route::patch('/catering/{cateringRequest}/status', [AdminController::class, 'cateringStatus'])->name('catering.status');

    Route::patch('/dishes/{dish}/toggle', [AdminDishController::class, 'toggle'])->name('dishes.toggle');
    Route::resource('dishes', AdminDishController::class)->except(['show']);
});
