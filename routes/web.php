<?php

use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembersController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SharesController;
use App\Http\Controllers\WelfareController;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::middleware(['auth'])->group(function () {
    Route::get('members/index', [MembersController::class, 'index'])->name('members.index');
    Route::get('members/create', [MembersController::class, 'create'])->name('members.create');
    Route::get('members/{member}', [MembersController::class, 'show'])->name('members.show');
    Route::get('members/{member}/edit', [MembersController::class, 'edit'])->name('members.edit');
    Route::put('members/{member->id}', [MembersController::class, 'update'])->name('member.update');
    Route::delete('members/{member}', [MembersController::class, 'destroy'])->name('members.destroy');
    Route::post('members', [MembersController::class, 'store'])->name('members.store');

    //Shares Accounts and share increaments
    Route::get('shares/index', [SharesController::class, 'index'])->name('shares.index');
    Route::post('shares/increase', [SharesController::class, 'increaseShares'])->name('increase.shares');
    Route::get('shares/{member}', [SharesController::class, 'show'])->name('shares.show');

    //Credit Members Welfare
    Route::get('welfare/index', [WelfareController::class, 'index'])->name('welfare.index');
    Route::post('welfare/credit', [WelfareController::class, 'creditWelfare'])->name('welfare.credit');
    Route::get('welfare/{member}', [WelfareController::class, 'show'])->name('welfare.show');
    Route::get('/welfare/search-members', [WelfareController::class, 'searchMembers'])->name('welfare.searchMembers');


    //View Transactions
    Route::get('transactions/index', [TransactionController::class, 'index'])->name('transactions.index');


    // Route::get('/welfare/debug-search', [WelfareController::class, 'debugSearch'])->name('welfare.debugSearch');

});

require __DIR__ . '/auth.php';
