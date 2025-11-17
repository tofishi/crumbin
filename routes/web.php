<?php

use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SageController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Admin\SettingController;

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\ShopController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\OrdersController;

Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');

// Route::middleware('auth')->group(function () {
   
// });
    Route::get('/orders', [OrdersController::class, 'index'])->name('orders.index');


// adress
Route::get('/address', [AddressController::class, 'index'])->name('address.index');
Route::post('/address/store', [AddressController::class, 'store'])->name('address.store');
Route::get('/address/{id}/edit', [AddressController::class, 'edit'])->name('address.edit');
Route::post('/address/update/{id}', [AddressController::class, 'update'])->name('address.update');
Route::delete('/address/{id}', [AddressController::class, 'destroy'])->name('address.destroy');
Route::post('/address/{id}/default', [AddressController::class, 'setDefault'])->name('address.default');

// address
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop/fetch', [ShopController::class, 'fetchProducts'])->name('shop.fetch');
Route::post('/cart/add', [ShopController::class, 'addToCart'])->name('cart.add');

// checkout




Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [HomeController::class, 'productDetails'])->name('product.details');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/signup', [AuthController::class, 'showRegister'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/signup', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::post('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'getCart'])->name('cart.index');
Route::delete('/cart/remove/{id}', [CartController::class, 'removeItem'])->name('cart.remove');
Route::post('/cart/update/{id}', [CartController::class, 'updateQuantity'])->name('cart.update');


// checkout routes

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place');


Route::get('/order-success/{id}', [CheckoutController::class, 'success'])->name('order.success');


 

    // ================= AUTH ROUTES ==================
     Route::post('/checkout/address/select', [CheckoutController::class, 'selectAddress'])->name('checkout.selectAddress');
    Route::post('/order/place', [CheckoutController::class, 'placeOrder'])->name('order.place');
// ================ AUTH ROUTES ==================


Route::middleware('guest')->group(function () {


// ================== AUTH ROUTES ==================

// Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/submit-form', [AuthController::class, 'verifyUser'])->name('form.submit');

// Route::post('/login', [AuthController::class, 'login']);
});
// ================== HOME ==================
 
// web.php
Route::get('/sage/auth', [SageController::class, 'redirectToSage']);
Route::get('/sage/callback', [SageController::class, 'handleCallback']);



Route::middleware('auth')->group(function () {

// ================== DASHBOARD ==================

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // Your dashboard route
    Route::get('/locations', [DashboardController::class, 'locations'])->name('admin.locations'); // Your dashboard route
    Route::get('/locations/{id}', [DashboardController::class, 'locationsItem']); // Your dashboard route


     
    
    



    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');

//web.php
Route::get('/categories', [CategoryController::class, 'index'])->name('category.index');
Route::post('save-category', [CategoryController::class, 'save'])->name('save-category');
Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
Route::delete('/delete-category/{id}', [CategoryController::class, 'delete'])->name('delete.category');


Route::get('/sub-categories', [SubCategoryController::class, 'index'])->name('sub-category.index');
Route::post('save-sub-category', [SubCategoryController::class, 'save'])->name('save-sub-category');
Route::get('/sub-category/create', [SubCategoryController::class, 'create'])->name('sub-category.create');
Route::get('/sub-category/edit/{id}', [SubCategoryController::class, 'edit'])->name('sub-category.edit');
Route::delete('/delete-sub-category/{id}', [SubCategoryController::class, 'delete'])->name('delete.sub-category');



// Product Listing
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
// Create Product Page
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
// Save or Update Product
Route::post('/save-product', [ProductController::class, 'save'])->name('save-product');
// Edit Product Page
Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
// Delete Product
Route::delete('/delete-product/{id}', [ProductController::class, 'delete'])->name('delete.product');
// Fetch SubCategories by Category (AJAX)
Route::get('/get-subcategories/{category_id}', [ProductController::class, 'getSubCategories'])->name('get.subcategories');


});
 
