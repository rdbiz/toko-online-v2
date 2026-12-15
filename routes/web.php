<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController,
    CategoryController,
    DetailController,
    CartController,
    CheckoutController,
    DashboardController,
    DashboardProductController,
    DashboardTransactionController,
    DashboardSettingController,
    Auth\RegisterController
};
use App\Http\Controllers\SuperAdmin\{
    DashboardController as DashboardAdmin,
    CategoryController as CategoryAdmin,
    UserController as UserAdmin,
    ProductController as ProductAdmin,
    GalleryProductController as GalleryProductAdmin
};

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
    // return view('welcome');
    // return view('pages.home');
// });


Auth::routes();

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/categories',[CategoryController::class,'index'])->name('categories');
Route::get('/categories/{id}',[CategoryController::class,'detail'])->name('categories-detail');
Route::get('/details/{id}',[DetailController::class,'index'])->name('details');
Route::POST('/details/{id}',[DetailController::class,'add'])->name('details-add');


Route::get('/success',[CartController::class,'success'])->name('success');

Route::post('/checkout/callback',[CheckoutController::class,'callback'])->name('midtrans-callback');

Route::get('/register/success',[RegisterController::class,'success'])->name('register-success');



Route::group(['middleware' => 'auth'],function() {
    Route::get('/cart',[CartController::class,'index'])->name('cart');
    Route::DELETE('/cart/{id}',[CartController::class,'delete'])->name('cart-delete');
    Route::post('/checkout',[CheckoutController::class,'process'])->name('checkout');

    Route::get('/admin/dashboard',[DashboardController::class,'index'])->name('dashboard');
    
    Route::get('/admin/product',[DashboardProductController::class,'index'])->name('dashboard-product');
    Route::get('/admin/product/add',[DashboardProductController::class,'create'])->name('dashboard-product-create');
    Route::POST('/admin/product',[DashboardProductController::class,'store'])->name('dashboard-product-store');
    Route::get('/admin/product/{id}',[DashboardProductController::class,'detail'])->name('dashboard-product-detail');
    Route::PUT('/admin/product/{id}',[DashboardProductController::class,'update'])->name('dashboard-product-update');
    Route::POST('/admin/product/gallery-upload',[DashboardProductController::class,'uploadGallery'])->name('dashboard-product-gallery-upload');
    Route::get('/admin/product/gallery-upload/{id}',[DashboardProductController::class,'deleteGallery'])->name('dashboard-product-gallery-delete');

    Route::get('/admin/transaction',[DashboardTransactionController::class,'index'])->name('dashboard-transaction');
    Route::get('/admin/transaction/{id}',[DashboardTransactionController::class,'detail'])->name('dashboard-transaction-detail');
    Route::POST('/admin/transaction/{id}',[DashboardTransactionController::class,'update'])->name('dashboard-transaction-update');

    Route::get('/admin/setting',[DashboardSettingController::class,'shop'])->name('dashboard-setting');
    Route::get('/admin/account',[DashboardSettingController::class,'account'])->name('dashboard-account');
    Route::PUT('/admin/account/{redirect}',[DashboardSettingController::class,'update'])->name('dashboard-account-redirect');
});

Route::prefix('super-admin')->middleware(['auth','admin'])->group(function() {
    Route::get('/',[DashboardAdmin::class,'index'])->name('dashboard-super-admin');
    Route::DELETE('/category/force-delete/{id}',[CategoryAdmin::class,'forceDestroy']);
    Route::resource('category',CategoryAdmin::class);
    Route::DELETE('/user/force-delete/{id}',[UserAdmin::class,'forceDestroy']);
    Route::resource('user',UserAdmin::class);
    Route::DELETE('product/force-delete/{id}',[ProductAdmin::class,'forceDestroy']);
    Route::resource('product',ProductAdmin::class);
    Route::DELETE('gallery-product/force-delete/{id}',[GalleryProductAdmin::class,'forceDestroy']);
    Route::resource('gallery-product',GalleryProductAdmin::class);
});
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
