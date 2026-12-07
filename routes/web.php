<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/admin/login', 'admin.login')->name('admin.login');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/categories', [AdminController::class, 'categories'])->name('admin.categories');
Route::get('/admin/products', [AdminController::class, 'products'])->name('admin.products');
Route::get('/admin/orders', [AdminController::class, 'orders'])->name('admin.orders');
Route::get('/admin/shipping', [AdminController::class, 'shipping'])->name('admin.shipping');
Route::get('/admin/payments', [AdminController::class, 'payments'])->name('admin.payments');
Route::get('/admin/roles', [AdminController::class, 'roles'])->name('admin.roles');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
Route::get('/admin/admins', [AdminController::class, 'admins'])->name('admin.admins');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/pages/faq', [PagesController::class, 'faq'])->name('pages.faq');
Route::get('/pages/terms', [PagesController::class, 'terms'])->name('pages.terms');
Route::get('/contact', [PagesController::class, 'contact'])->name('pages.contact');
Route::get('/products/{product}', [ProductController::class, 'show'])->whereNumber('product')->name('products.show');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
