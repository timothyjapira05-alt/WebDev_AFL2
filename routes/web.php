<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminPartnerController;
use App\Http\Controllers\AuthController;

Route::get('/', [PageController::class, 'home']);
Route::get('/pesan', [PageController::class, 'pesan']);
Route::get('/order', [PageController::class, 'pesan']);
Route::get('/about_us', [PageController::class, 'about']);
Route::get('/Story', [PageController::class, 'story']);
Route::get('/Blog', [BlogController::class, 'index']);
Route::get('/GetInTouch', [PageController::class, 'touch']);
Route::post('/GetInTouch', [PartnerController::class, 'store'])->name('partners.store');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Authentication Routes (Guest & Auth Middleware)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Admin Panel CRUD Routes (Dilindungi Middleware 'auth' & 'admin')
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.products.index');
    })->name('dashboard');

    Route::resource('products', AdminProductController::class);
    Route::resource('partners', AdminPartnerController::class)->except(['show']);
    Route::patch('partner-submissions/{partner}/status', [AdminPartnerController::class, 'updateSubmissionStatus'])
        ->name('partner-submissions.status');
    Route::delete('partner-submissions/{partner}', [AdminPartnerController::class, 'destroySubmission'])
        ->name('partner-submissions.destroy');
});
