<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\OrderController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\StoreController;
use App\Livewire\Account\AddressBook;
use App\Livewire\Admin\Categories as AdminCategories;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Orders as AdminOrders;
use App\Livewire\Admin\Products as AdminProducts;
use App\Livewire\Admin\Sellers as AdminSellers;
use App\Livewire\Seller\Dashboard as SellerDashboard;
use App\Livewire\Seller\Orders as SellerOrders;
use App\Livewire\Seller\Products as SellerProducts;
use App\Livewire\Seller\StoreSettings as SellerStoreSettings;
use App\Livewire\Storefront\CartPage;
use App\Livewire\Storefront\Checkout;
use App\Livewire\Storefront\ProductList;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/products', ProductList::class)->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::get('/stores', [StoreController::class, 'index'])->name('stores.index');
Route::get('/stores/{store:slug}', [StoreController::class, 'show'])->name('stores.show');

Route::get('/cart', CartPage::class)->name('cart');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:3,1')->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', Checkout::class)->name('checkout');
    Route::get('/account/orders', [OrderController::class, 'index'])->name('account.orders');
    Route::get('/account/orders/{order:number}', [OrderController::class, 'show'])->name('account.orders.show');
    Route::get('/account/addresses', AddressBook::class)->name('account.addresses');
});

Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/', SellerDashboard::class)->name('dashboard');
    Route::get('/products', SellerProducts::class)->name('products');
    Route::get('/orders', SellerOrders::class)->name('orders');
    Route::get('/store', SellerStoreSettings::class)->name('store');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboard::class)->name('dashboard');
    Route::get('/sellers', AdminSellers::class)->name('sellers');
    Route::get('/products', AdminProducts::class)->name('products');
    Route::get('/categories', AdminCategories::class)->name('categories');
    Route::get('/orders', AdminOrders::class)->name('orders');
});
