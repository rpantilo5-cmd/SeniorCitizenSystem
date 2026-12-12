<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SeniorController;
use App\Http\Controllers\AssistanceController;
use App\Http\Controllers\AssistanceRequestController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResidentVerificationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()?->role === 'resident' ? 'resident.dashboard' : 'dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/resident-verification', [ResidentVerificationController::class, 'index'])
    ->middleware('auth')
    ->name('resident.verification');

Route::get('/senior-link-requests', [ResidentVerificationController::class, 'index'])
    ->middleware('auth')
    ->name('senior-link-requests');

Route::middleware('auth')->prefix('resident')->name('resident.')->group(function () {
    Route::post('/senior-link-request', [ResidentVerificationController::class, 'requestLink'])->name('senior-link.request');
    Route::post('/assistance-requests', [AssistanceController::class, 'storeResident'])->name('assistance.store');
    Route::get('/assistance-requests', function () {
        if (Auth::user()?->role !== 'resident') {
            return redirect()->route('dashboard');
        }

        return view('resident.assistance');
    })->name('assistance.index');

    Route::get('/dashboard', [DashboardController::class, 'resident'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
    Route::post('/resident-verification/{resident}/verify', [ResidentVerificationController::class, 'verify'])->name('resident.verification.verify');
    Route::post('/resident-verification/{resident}/reject', [ResidentVerificationController::class, 'reject'])->name('resident.verification.reject');

    Route::get('/seniors', [SeniorController::class, 'index'])->name('seniors.index');

    Route::get('/assistance-requests', [AssistanceRequestController::class, 'create'])->name('assistance.index');
    Route::post('/assistance-requests', [AssistanceRequestController::class, 'store'])->name('assistance.store');
    Route::patch('/assistance-requests/{assistance}', [AssistanceController::class, 'update'])->name('assistance.update');
    Route::post('/assistance-requests/{assistance}/approve', [AssistanceController::class, 'approve'])->name('assistance.approve');
    Route::post('/assistance-requests/{assistance}/reject', [AssistanceController::class, 'reject'])->name('assistance.reject');

    Route::get('/benefit-releases', [BenefitController::class, 'index'])->name('benefits.index');
    Route::post('/benefit-releases', [BenefitController::class, 'store'])->name('benefits.store');
});

require __DIR__.'/auth.php';
