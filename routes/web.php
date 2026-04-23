<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\transactionController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Models\transaction;
use App\Models\Customer;

/*
|--------------------------------------------------------------------------
| LANDING PAGE & AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| DASHBOARD (UNIVERSAL LOGIC)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    // Pakai optional() supaya kalau role-nya NULL di DB tidak error
    $role = strtolower($user->role ?? '');

    // 1. Cek Admin & Superadmin (Hasil Tinker)
    if ($role === 'superadmin') {
        return view('dashboard.superadmin');
    }

    if ($role === 'admin') {
        return view('dashboard.admin');
    }

    // 2. UNIVERSAL: Siapa pun emailnya, masuk sini
    $customer = Customer::where('user_id', $user->id)->first();
    $transactions = $customer
        ? transaction::with('service')->where('customer_id', $customer->id)->latest()->get()
        : collect();

    return view('dashboard.customer', compact('transactions'));

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ROLE MANAGEMENT (BAGIAN INI YANG BIKIN 403)
|--------------------------------------------------------------------------
*/

// Khusus Super Admin
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::resource('user', UserController::class);
});

// Admin & Super Admin
Route::middleware(['auth', 'role:superadmin,admin'])->group(function () {
    Route::resource('customer', CustomerController::class);
    Route::resource('service', ServiceController::class);
    Route::resource('transaction', transactionController::class);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

/*
|--------------------------------------------------------------------------
| CUSTOMER AREA (TIDAK PERLU CEK ROLE LAGI)
|--------------------------------------------------------------------------
*/
// Di sini saya HAPUS 'role:customer' supaya tidak 403 bagi user baru
Route::middleware(['auth'])->prefix('my')->group(function () {
    Route::get('/transaction/create', [transactionController::class, 'create'])->name('customer.transaction.create');
    Route::post('/transaction', [transactionController::class, 'store'])->name('customer.transaction.store');
});

/*
|--------------------------------------------------------------------------
| PROFILE (SEMUA USER)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});
