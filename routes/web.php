<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\MessageController;

// Authentication (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Main Root - Auto redirect to role landing page
    Route::get('/', [AuthController::class, 'showLogin']);

    // Admin & Pimpinan Group
    Route::middleware('role:admin,pimpinan')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
    });

    // Admin Group
    Route::middleware('role:admin')->group(function () {
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    });

    // Shared: Admin & Operator (Write access to Customers & Transactions)
    Route::middleware('role:admin,operator')->group(function () {
        // Customer write routes
        Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');

        // Transaction write routes
        Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
        Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::post('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.updateStatus');
        Route::post('/transactions/{transaction}/payments', [TransactionController::class, 'addPayment'])->name('transactions.addPayment');
    });

    // Shared: Admin, Operator & Pimpinan (Read-Only access to Transactions & Customers)
    Route::middleware('role:admin,operator,pimpinan')->group(function () {
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])->name('transactions.show');
        Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');
    });

    // Pimpinan Group
    Route::middleware('role:pimpinan')->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
        
        // Expenses Management
        Route::get('/expense-categories', [\App\Http\Controllers\ExpenseController::class, 'categories'])->name('expenses.categories');
        Route::post('/expense-categories', [\App\Http\Controllers\ExpenseController::class, 'storeCategory'])->name('expenses.storeCategory');
        Route::delete('/expense-categories/{category}', [\App\Http\Controllers\ExpenseController::class, 'destroyCategory'])->name('expenses.destroyCategory');
        Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)->except(['show']);

        // Activity Logs
        Route::get('/activity-logs', [\App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');
    });

    // Shared Chat/Message Routes (Available for Admin, Operator, Pimpinan)
    Route::middleware('role:admin,operator,pimpinan')->group(function () {
        Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
        Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
    });
});

