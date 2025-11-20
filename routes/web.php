<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RazorpayController;



Route::get('/', function () {
    return view('welcome');
});


// user login/register routes start here
Route::get('/login', [FrontController::class, 'login'])->name('user.login');
Route::post('/login-post', [FrontController::class, 'loginPost'])->name('login.post');
Route::get('/register', [FrontController::class, 'register'])->name('register');
Route::post('/register-post', [FrontController::class, 'registerPost'])->name('register.post');
Route::get('/user-logout', [FrontController::class, 'userlogout'])->name('user.logout');






// package page
Route::get('/packages', function () {
    return view('frontend.pages.packages');
})->name('packages');



Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update-booking', [CartController::class, 'updateBooking'])->name('cart.updateBooking');




Route::post('/pay/full', [PaymentController::class, 'payFull'])->name('pay.full');
Route::post('/pay/partial', [PaymentController::class, 'payPartial'])->name('pay.partial');
Route::post('/payment/success', [PaymentController::class, 'success'])->name('payment.success');





Route::get('/razorpay', [RazorpayController::class, 'index']);
Route::post('/razorpay/payment', [RazorpayController::class, 'payment'])->name('razorpay.payment');
Route::post('/razorpay/success', [RazorpayController::class, 'success'])->name('razorpay.success');







// admin login routes
Route::get('/admin', [AuthController::class, 'index'])->name('login');
Route::post('admin-login', [AuthController::class, 'adminLogin'])->name('admin_login');
Route::get('state-by-country/{id}',[UserController::class,'stateByCountry'])->name('stateByCountry');

// only view pages on admin login
Route::middleware(['auth'])->group(function () {
    // Admin Logout
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    //Dashboard
    Route::get('admin/dashboard',  [AdminController::class,'dashboard'])->name('admin.dashboard');

    //Admin Profile
    Route::get('admin/profile/edit-profile', [AdminController::class, 'edit_profile'])->name('admin.edit.profile');
    Route::post('admin/save-profile', [ProfileController::class, 'save_profile'])->name('save.profile');
    Route::get('admin/profile/view-profile', [AdminController::class, 'view_profile'])->name('admin.view.profile');
    Route::post('change-password', [ProfileController::class,'change_password'])->name('admin.change.password');

    //Admin Setting
    Route::get('admin/settings', [SettingController::class, 'settings'])->name('admin.settings');
    Route::get('admin/general-settings', [SettingController::class, 'settings'])->name('admin.general_setting');
    Route::post('admin/save-general-setting', [SettingController::class, 'save_general_setting'])->name('save_general_settings');
    Route::get('admin/company-settings', [SettingController::class, 'company_settings'])->name('admin.company_settings');
    Route::post('admin/save-company-setting', [SettingController::class, 'save_company_setting'])->name('save_company_settings');
    Route::get('admin/email-settings', [SettingController::class, 'email_settings'])->name('admin.email_setting');
    Route::post('admin/save-email-setting', [SettingController::class, 'save_email_setting'])->name('save_email_settings');

    //Logs
    Route::get('admin/logs', [AdminController::class, 'logs'])->name('admin.logs');


    // Customer Section Routes
    //Manage Customers
    Route::get('admin/customer', [UserController::class, 'users'])->name('admin.users');
    Route::get('admin/add-customer', [UserController::class, 'addUser'])->name('admin.add.user');
    Route::post('admin/add-customer-data', [UserController::class, 'addUserData'])->name('admin.add.user.data');
    Route::get('admin/edit-customer/{id}', [UserController::class, 'editUser'])->name('admin.edit.user');
    Route::post('admin/update-customer', [UserController::class, 'updateUser'])->name('admin.update.users');
    Route::get('delete/customer/{id}',[UserController::class,'deleteUser'])->name('delete.user');



});
