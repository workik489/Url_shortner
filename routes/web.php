<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if(auth()->check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
});

Route::get('/s/{code}', [RedirectController::class,'redirect'])->name('short-urls.redirect');

Route::middleware('auth')->group(function () {
    // companies listing page removed; companies managed via dashboard modals only
    Route::resource('companies', CompanyController::class)->except(['index','create']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');

    Route::resource('short-urls', ShortUrlController::class)->only(['index', 'create', 'store']);

    Route::get('invite', [InvitationController::class,'create'])->name('invite.create');
    Route::post('invite', [InvitationController::class,'store'])->name('invite.store');
});

require __DIR__.'/auth.php';
