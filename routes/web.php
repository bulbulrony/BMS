<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::patch('/users/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('users.toggle');
        Route::patch('/customers/{customer}/kyc', [AdminController::class, 'updateKycStatus'])->name('customers.kyc');
        Route::patch('/accounts/{account}/status', [AdminController::class, 'updateAccountStatus'])->name('accounts.status');
    });

Route::prefix('staff')
    ->name('staff.')
    ->middleware(['auth', 'role:staff,admin'])
    ->group(function (): void {
        Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');
        Route::post('/customers', [StaffController::class, 'storeCustomer'])->name('customers.store');
        Route::post('/accounts', [StaffController::class, 'storeAccount'])->name('accounts.store');
        Route::post('/transactions', [StaffController::class, 'processTransaction'])->name('transactions.store');
    });

Route::prefix('customer')
    ->name('customer.')
    ->middleware(['auth', 'role:customer'])
    ->group(function (): void {
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
        Route::post('/transfer', [CustomerController::class, 'transfer'])->name('transfer');
    });
