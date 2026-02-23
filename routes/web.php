<?php

use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - E-Voting System
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

// ----- Voter routes -----
Route::middleware('guest')->group(function (): void {
    Route::get('/voter/register', [RegistrationController::class, 'create'])->name('voter.register');
    Route::post('/voter/register', [RegistrationController::class, 'store']);
    Route::get('/voter/login', [LoginController::class, 'create'])->name('voter.login');
    Route::post('/voter/login', [LoginController::class, 'store']);
});

Route::middleware(['auth', 'voter'])->group(function (): void {
    Route::get('/vote', [VoteController::class, 'index'])->name('vote.index');
    Route::post('/vote', [VoteController::class, 'store'])->name('vote.store');
    Route::get('/vote/thanks', [VoteController::class, 'thanks'])->name('vote.thanks');
    Route::post('/voter/logout', [LoginController::class, 'destroy'])->name('voter.logout');
});

// ----- Admin routes -----
Route::middleware('guest')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::resource('candidates', CandidateController::class)->except(['show']);
});
