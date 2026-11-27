<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AdvertisementAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MonetizationAdminController;
use App\Http\Controllers\Admin\StoryAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

// Public Mobile App Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/privacy-policy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/advertisements/{advertisement}/click', [HomeController::class, 'trackAdClick'])->name('advertisements.click');
Route::get('/offline-library', [HomeController::class, 'offlineLibrary'])->name('offline.library');

// Guest Registration Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

// Story Categories & Reading
Route::get('/stories/special', [StoryController::class, 'special'])->name('stories.special');
Route::get('/stories/simple', [StoryController::class, 'simple'])->name('stories.simple');
Route::get('/stories/premium', [StoryController::class, 'premium'])->name('stories.premium');
Route::get('/story/{story:slug}', [StoryController::class, 'show'])->name('stories.show');

// Authenticated User Routes (Favourites, Settings, Account)
Route::middleware('auth')->group(function () {
    Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites.index');
    Route::post('/favourites/{story}/toggle', [FavouriteController::class, 'toggle'])->name('favourites.toggle');

    Route::get('/account', [AccountController::class, 'account'])->name('account.index');
    Route::get('/settings', [AccountController::class, 'settings'])->name('settings.index');
    Route::put('/settings/profile', [AccountController::class, 'updateProfile'])->name('settings.profile.update');
    Route::delete('/settings/avatar', [AccountController::class, 'removeAvatar'])->name('settings.avatar.remove');
    Route::put('/settings/password', [AccountController::class, 'updatePassword'])->name('settings.password.update');
});

// Admin Panel Routes (Role-Protected)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/monetization', [MonetizationAdminController::class, 'index'])->name('monetization.index');
    Route::post('/monetization/plans', [MonetizationAdminController::class, 'store'])->name('monetization.plans.store');

    // Stories CRUD
    Route::get('/stories', [StoryAdminController::class, 'index'])->name('stories.index');
    Route::get('/stories/create', [StoryAdminController::class, 'create'])->name('stories.create');
    Route::post('/stories', [StoryAdminController::class, 'store'])->name('stories.store');
    Route::get('/stories/{story}/edit', [StoryAdminController::class, 'edit'])->name('stories.edit');
    Route::put('/stories/{story}', [StoryAdminController::class, 'update'])->name('stories.update');
    Route::patch('/stories/{story}/toggle-publish', [StoryAdminController::class, 'togglePublish'])->name('stories.toggle');
    Route::delete('/stories/{story}', [StoryAdminController::class, 'destroy'])->name('stories.destroy');

    // Advertisements CRUD
    Route::get('/ads', [AdvertisementAdminController::class, 'index'])->name('ads.index');
    Route::get('/ads/create', [AdvertisementAdminController::class, 'create'])->name('ads.create');
    Route::post('/ads', [AdvertisementAdminController::class, 'store'])->name('ads.store');
    Route::get('/ads/{ad}/edit', [AdvertisementAdminController::class, 'edit'])->name('ads.edit');
    Route::put('/ads/{ad}', [AdvertisementAdminController::class, 'update'])->name('ads.update');
    Route::patch('/ads/{ad}/toggle-active', [AdvertisementAdminController::class, 'toggleActive'])->name('ads.toggle');
    Route::delete('/ads/{ad}', [AdvertisementAdminController::class, 'destroy'])->name('ads.destroy');

    // Users Management
    Route::get('/users', [UserAdminController::class, 'index'])->name('users.index');
    Route::delete('/users/{user}', [UserAdminController::class, 'destroy'])->name('users.destroy');

    // Payment Verification
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}/verify', [PaymentController::class, 'verify'])->name('payments.verify');
    Route::post('/payments/{transaction}/approve', [PaymentController::class, 'approve'])->name('payments.approve');
    Route::put('/payments/methods/{method}', [PaymentController::class, 'updateMethod'])->name('payments.methods.update');
});

// Checkout and Bank Transfer Routes
Route::middleware('auth')->group(function () {
    Route::post('/checkout/{plan}', [PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::post('/payments/{transaction}/bank-transfer', [PaymentController::class, 'bankTransfer'])->name('payments.bank-transfer');
    Route::post('/checkout/story/{story}', [PaymentController::class, 'checkoutStory'])->name('payments.checkout.story');
});

require __DIR__.'/auth.php';
