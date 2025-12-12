<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\MyAccountsController;
use App\Http\Controllers\MyTransactionsController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/my-account', [MyAccountController::class, 'show'])->name('my.account.show');

    Route::get('/my/accounts', [MyAccountsController::class, 'index'])->name('my.accounts.index');
    Route::get('/my/accounts/{account}', [MyAccountsController::class, 'show'])->name('my.accounts.show');

    Route::get('/my/transactions', [MyTransactionsController::class, 'index'])->name('my.transactions.index');
});


require __DIR__.'/auth.php';
