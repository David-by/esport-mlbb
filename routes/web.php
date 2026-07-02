<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified', 'role:participant'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Participant\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('team', App\Http\Controllers\Participant\TeamController::class);
    Route::resource('team-members', App\Http\Controllers\Participant\TeamMemberController::class);
    Route::resource('payments', App\Http\Controllers\Participant\PaymentController::class);
    Route::post('/matches/{match}/report', [App\Http\Controllers\Participant\DashboardController::class, 'reportMatch'])->name('matches.report');
});

Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('teams', App\Http\Controllers\Admin\TeamController::class);
    Route::resource('matches', App\Http\Controllers\Admin\MatchController::class);
    Route::post('/matches/{match}/verify', [App\Http\Controllers\Admin\MatchController::class, 'verifyReport'])->name('matches.verify');
    Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class);
    Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementController::class);
    Route::resource('settings', App\Http\Controllers\Admin\SettingController::class);
    Route::get('/bracket', [App\Http\Controllers\Admin\BracketController::class, 'index'])->name('bracket');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
