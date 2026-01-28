<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserLoginController;
use App\Http\Controllers\User\UserRegistationController;
use App\Http\Controllers\User\UserDashBoardController;
use App\Http\Controllers\User\UserRatingController;
use App\Http\Controllers\User\UserChatController;
use App\Http\Controllers\User\TwoFactorController;

use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminRegistationController;
use App\Http\Controllers\Admin\AdminDashBoardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ChatController;
use App\Http\Controllers\Admin\AdminRatingController;
use App\Http\Controllers\Admin\AdminTwoFactorController;

use App\Http\Controllers\Main\SuperAdminController;
use App\Http\Controllers\Main\LoginController;

// Home route
Route::get('/', function () {
    return view('welcome');
});
// Two-Factor Authentication Routes
Route::get('/buyer/twofactor', [AdminTwoFactorController::class, 'index'])->name('admin.twofactor.index');
Route::post('/buyer/twofactor', [AdminTwoFactorController::class, 'verify'])->name('admin.twofactor.verify')->middleware('clear_cookies');




// Two-Factor Authentication Routes
Route::get('/twofactor', [TwoFactorController::class, 'index'])->name('user.twofactor.index');
Route::post('/twofactor', [TwoFactorController::class, 'verify'])->name('user.twofactor.verify')->middleware('clear_cookies');


// SuperAdmin Authentication Routes
Route::get('/main/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/main/login', [LoginController::class, 'login'])->name('login.submit')->middleware('clear_cookies');
Route::get('/main/register', [LoginController::class, 'showRegistrationForm'])->name('superadmin.register');
Route::post('/main/register', [LoginController::class, 'register'])->name('superadmin.reg');
Route::post('/main/logout', [LoginController::class, 'logout'])->name('logout')->middleware('clear_cookies');

// User Authentication Routes
Route::get('/login', [UserLoginController::class, 'index'])->name('login')->middleware('clear_cookies');
Route::post('/check', [UserLoginController::class, 'check'])->name('check');
Route::get('/register', [UserRegistationController::class, 'create'])->name('register');
Route::post('/register', [UserRegistationController::class, 'store'])->name('user.register');

// Admin Authentication Routes
Route::get('/admin/login', [AdminLoginController::class, 'index'])->name('admin.login')->middleware('clear_cookies');
Route::post('/admin/check', [AdminLoginController::class, 'admincheck'])->name('admin.check');
Route::get('/junkshop/register', [AdminRegistationController::class, 'create'])->name('admin.register');
Route::post('/junkshop/register', [AdminRegistationController::class, 'store'])->name('admin.store');

// User routes with middleware to ensure the user is authenticated and authorized
Route::middleware(['auth', 'user','twofactor'])->group(function () {  
    Route::get('/user/dashboard', [UserDashBoardController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user/sell/{user_id}', [UserDashBoardController::class, 'show'])->name('user.sell');
    Route::post('/user/store/{user_id}', [UserDashBoardController::class, 'store'])->name('user.store');
    Route::get('/user/transac', [UserDashBoardController::class, 'showtransac'])->name('user.transac');
    Route::get('/user/chat', [UserChatController::class, 'index'])->name('user.commu');
    Route::get('/user/chat/{sellprod}', [UserChatController::class, 'show'])->name('user.chat');
    Route::post('/user/chat/{sellprod}', [UserChatController::class, 'store'])->name('chats.store');
    
    
    Route::post('chat/{sellprod}/delete', [UserChatController::class, 'deletes'])->name('chats.delete');
    Route::get('/user/rating/{sellprod}/{buyerId}', [UserRatingController::class, 'create'])->name('user.ratings');
    Route::post('/user/rating/{sellprod}/{buyerId}', [UserRatingController::class, 'store'])->name('userfeedback.store');
    Route::post('/logout', [UserLoginController::class, 'logout'])->name('user.logout')->middleware('clear_cookies');
    Route::get('/profile', [UserLoginController::class, 'edit'])->name('user.profile');
    Route::put('/profile', [UserLoginController::class, 'update'])->name('user.update');
    Route::delete('/profile', [UserLoginController::class, 'destroy'])->name('user.destroy');
});

// Admin routes with middleware to ensure the user is an admin
Route::middleware(['auth', 'admin','admintwofactor'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashBoardController::class, 'dashboard'])->name('admin.dashboard');
    Route::patch('sellprods/{sellprod}/update-status', [AdminDashBoardController::class, 'updateStatus'])->name('sellprods.updateStatus');
    Route::get('chat/{sellprod}', [ChatController::class, 'show'])->name('admin.chat');
    Route::post('chat/{sellprod}', [ChatController::class, 'store'])->name('chat.store');
    Route::get('/junkshopchat', [ChatController::class, 'index'])->name('admin.coms');
    Route::post('chat/{sellprod}/deleteAndRedirect', [ChatController::class, 'deleteAndRedirect'])->name('chat.deleteAndRedirect');

    

    Route::get('/admin/rating/{sellprod}/{buyerId}', [AdminRatingController::class, 'create'])->name('admin.ratings');
    Route::post('/admin/rating/{sellprod}/{buyerId}', [AdminRatingController::class, 'store'])->name('feedback.store');



    Route::get('junkshop/transactions', [AdminDashBoardController::class, 'transactionHistory'])->name('admin.transac');
    Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout')->middleware('clear_cookies');
    Route::get('/junkshop/profile', [AdminLoginController::class, 'edit'])->name('admin.profile');
    Route::put('/junkshop/profile', [AdminLoginController::class, 'update'])->name('admin.update');
    Route::delete('/junkshop/profile', [AdminLoginController::class, 'destroy'])->name('admin.destroy');
    
    // Admin product management routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('products', [ProductController::class, 'index'])->name('products');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{id}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    });
});

// SuperAdmin routes with middleware to ensure super admin authentication
Route::middleware(['auth:mainadmin'])->group(function () {
    // SuperAdmin dashboard
    Route::get('/main/ratings', [SuperAdminController::class, 'ratings'])->name('superadmin.ratings');
    Route::get('/main/nonratings', [SuperAdminController::class, 'nonratings'])->name('superadmin.nonratings');
    Route::get('/main/dashboard', [SuperAdminController::class, 'dashboard'])->name('superadmin.dashboard');
    Route::get('/main/buyerinfo/{id}', [SuperAdminController::class, 'buyerinfo'])->name('superadmin.buyerinfo');
    Route::get('/main/sellersection', [SuperAdminController::class, 'sellers'])->name('superadmin.sellerdash');
    Route::get('/main/sellerinfo/{id}', [SuperAdminController::class, 'sellersinfo'])->name('superadmin.sellerinfo');
    Route::delete('/admin/{userId}', [SuperAdminController::class, 'deleteAdmin'])->name('superadmin.users.delete');
    Route::delete('/user/{userId}', [SuperAdminController::class, 'deleteUser'])->name('superadmin.delete');
});
