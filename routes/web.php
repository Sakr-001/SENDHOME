<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Cashier;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Recipient;
use App\Http\Controllers\Sender;
use App\Http\Controllers\TransferViewController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);
Route::view('/how-it-works', 'public.how-it-works')->name('how');

Auth::routes();

Route::get('/home', function () {
    return redirect()->route(auth()->user()->role.'.dashboard');
})->middleware('auth')->name('home');

Route::middleware('auth')->controller(ProfileController::class)->group(function () {
    Route::get('/profile', 'edit')->name('profile.edit');
    Route::put('/profile', 'update')->name('profile.update');
    Route::put('/profile/password', 'password')->name('profile.password');
});

Route::middleware('auth')->controller(TransferViewController::class)->group(function () {
    Route::get('/transfers/{transfer}', 'show')->name('transfers.show');
    Route::get('/transfers/{transfer}/receipt', 'receipt')->name('transfers.receipt');
    Route::get('/transfers/{transfer}/status', 'status')->name('transfers.status');
});

Route::middleware(['auth', 'role:sender'])->prefix('sender')->name('sender.')->group(function () {
    Route::get('/', [Sender\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('recipients', Sender\RecipientController::class)->except('show');
    Route::resource('transfers', Sender\TransferController::class)->only('index', 'create', 'store');
    Route::post('transfers/{transfer}/pay', [Sender\TransferController::class, 'pay'])->name('transfers.pay');
    Route::post('transfers/{transfer}/cancel', [Sender\TransferController::class, 'cancel'])->name('transfers.cancel');
});

Route::middleware(['auth', 'role:recipient'])->prefix('recipient')->name('recipient.')->group(function () {
    Route::get('/', [Recipient\TransferController::class, 'index'])->name('dashboard');
    Route::post('transfers/{transfer}/confirm', [Recipient\TransferController::class, 'confirm'])->name('transfers.confirm');
});

Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->name('cashier.')->group(function () {
    Route::get('/', [Cashier\DashboardController::class, 'index'])->name('dashboard');
    Route::get('requests', [Cashier\RequestController::class, 'index'])->name('requests');
    Route::post('requests/{transfer}/accept', [Cashier\RequestController::class, 'accept'])->name('requests.accept');
    Route::post('availability', [Cashier\RequestController::class, 'availability'])->name('availability');
    Route::get('history', [Cashier\TransferController::class, 'index'])->name('history');
    Route::post('transfers/{transfer}/send', [Cashier\TransferController::class, 'send'])->name('transfers.send');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
    Route::resource('cashiers', Admin\CashierController::class)->only('index', 'store', 'update');
    Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    Route::get('transfers/export', [Admin\TransferController::class, 'export'])->name('transfers.export');
    Route::get('transfers', [Admin\TransferController::class, 'index'])->name('transfers.index');
    Route::post('transfers/{transfer}/cancel', [Sender\TransferController::class, 'cancel'])->name('transfers.cancel');
});
