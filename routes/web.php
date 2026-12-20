<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/blood-banks', [FrontendController::class, 'bloodBanksIndex'])->name('blood-banks.index');

// Guest-only Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated routes with RBAC
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Shared authenticated pages
    Route::get('/profile', [FrontendController::class, 'profileEdit'])->name('profile.edit');
    Route::put('/profile', [FrontendController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/donors', [FrontendController::class, 'donorsIndex'])->name('donors.index');

    // Emergency requests creation (Recipient, Blood Bank, Admin) — must come before /requests/{bloodRequest}
    Route::middleware('role:recipient,blood_bank,admin')->group(function () {
        Route::get('/requests/create', [FrontendController::class, 'requestsCreate'])->name('requests.create');
        Route::post('/requests', [FrontendController::class, 'requestsStore'])->name('requests.store');
    });

    Route::get('/requests', [FrontendController::class, 'requestsIndex'])->name('requests.index');
    Route::get('/requests/{bloodRequest}', [FrontendController::class, 'requestsShow'])->name('requests.show');

    // Donor-only portal
    Route::middleware('role:donor')->group(function () {
        Route::get('/dashboard', [FrontendController::class, 'donorDashboard'])->name('donor.dashboard');
        Route::get('/history', [FrontendController::class, 'donorHistory'])->name('donor.history');
        Route::post('/donor/availability', [FrontendController::class, 'toggleAvailability'])->name('donor.availability');
        Route::post('/requests/{bloodRequest}/respond', [FrontendController::class, 'requestsRespond'])->name('requests.respond');
    });

    // Blood Bank portal
    Route::prefix('blood-bank')->name('blood-bank.')->middleware('role:blood_bank,admin')->group(function () {
        Route::get('/inventory', [FrontendController::class, 'bloodBankInventory'])->name('inventory');
        Route::post('/inventory', [FrontendController::class, 'bloodBankInventoryUpdate'])->name('inventory.update');
        Route::get('/shortage', [FrontendController::class, 'bloodBankShortage'])->name('shortage');
        Route::post('/shortage', [FrontendController::class, 'bloodBankShortageStore'])->name('shortage.store');
    });

    // Admin Console
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/', [FrontendController::class, 'adminOverview'])->name('overview');
        Route::get('/blood-banks', [FrontendController::class, 'adminBloodBanks'])->name('blood-banks');
        Route::post('/blood-banks/{bloodBank}/toggle', [FrontendController::class, 'adminBloodBankToggle'])->name('blood-banks.toggle');
        Route::get('/requests', [FrontendController::class, 'adminRequests'])->name('requests');
        Route::delete('/requests/{bloodRequest}', [FrontendController::class, 'adminRequestDestroy'])->name('requests.destroy');
        Route::get('/users', [FrontendController::class, 'adminUsers'])->name('users');
    });
});
