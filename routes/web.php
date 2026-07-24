<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1️⃣ Welcome Page (မူလ စာမျက်နှာ)
Route::get('/', function () {
    return view('welcome');
});

// 2️⃣ Login & Logout Routes (ဧည့်သည်များသာ ဝင်ခွင့်ရှိမည်)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3️⃣ Login ဝင်ထားသူများသာ သုံးခွင့်ရှိသော Routes (Protected Routes)
Route::middleware(['auth'])->group(function () {

    // 👑 Admin တစ်ယောက်တည်းသာ သုံးခွင့်ရှိသော စာမျက်နှာများ
    Route::middleware([AdminMiddleware::class])->group(function () {
        Route::resource('products', ProductController::class);
        Route::get('/sales', [SaleController::class, 'index'])->name('sales.index'); // နေ့ချုပ်ကြည့်ရန်
        Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');
    });

    // 🛒 Admin ရော Cashier ရော နှစ်ယောက်လုံး သုံးခွင့်ရှိသော POS ကောင်တာ
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');

});