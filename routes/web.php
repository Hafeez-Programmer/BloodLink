<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

// Public & Auth
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/login', [FrontendController::class, 'login'])->name('login');
Route::get('/register', [FrontendController::class, 'register'])->name('register');

// Donor & Recipient Portal
Route::get('/dashboard', [FrontendController::class, 'donorDashboard'])->name('donor.dashboard');
Route::get('/history', [FrontendController::class, 'donorHistory'])->name('donor.history');
Route::get('/profile', [FrontendController::class, 'profileEdit'])->name('profile.edit');

Route::get('/requests', [FrontendController::class, 'requestsIndex'])->name('requests.index');
Route::get('/requests/create', [FrontendController::class, 'requestsCreate'])->name('requests.create');
Route::post('/requests', [FrontendController::class, 'requestsStore'])->name('requests.store');
Route::get('/requests/{bloodRequest}', [FrontendController::class, 'requestsShow'])->name('requests.show');
Route::post('/requests/{bloodRequest}/respond', [FrontendController::class, 'requestsRespond'])->name('requests.respond');

Route::get('/donors', [FrontendController::class, 'donorsIndex'])->name('donors.index');
Route::get('/blood-banks', [FrontendController::class, 'bloodBanksIndex'])->name('blood-banks.index');

// Blood Bank Portal
Route::prefix('blood-bank')->name('blood-bank.')->group(function () {
    Route::get('/inventory', [FrontendController::class, 'bloodBankInventory'])->name('inventory');
    Route::post('/inventory', [FrontendController::class, 'bloodBankInventoryUpdate'])->name('inventory.update');
    Route::get('/shortage', [FrontendController::class, 'bloodBankShortage'])->name('shortage');
    Route::post('/shortage', [FrontendController::class, 'bloodBankShortageStore'])->name('shortage.store');
});

// Admin Console
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [FrontendController::class, 'adminOverview'])->name('overview');
    Route::get('/blood-banks', [FrontendController::class, 'adminBloodBanks'])->name('blood-banks');
    Route::post('/blood-banks/{bloodBank}/toggle', [FrontendController::class, 'adminBloodBankToggle'])->name('blood-banks.toggle');
    Route::get('/requests', [FrontendController::class, 'adminRequests'])->name('requests');
    Route::delete('/requests/{bloodRequest}', [FrontendController::class, 'adminRequestDestroy'])->name('requests.destroy');
    Route::get('/users', [FrontendController::class, 'adminUsers'])->name('users');
});
