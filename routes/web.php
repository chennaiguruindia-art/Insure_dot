<?php

use App\Http\Controllers\aadharcontroller;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InsuranceController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureAdminAuthenticated;
use App\Http\Middleware\EnsureKycProfileCompleted;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Existing standalone Aadhaar check/store tool
Route::get('/document', [aadharcontroller::class, 'index'])->name('document.index');
Route::post('/document/extract', [aadharcontroller::class, 'extract'])->name('document.extract');
Route::post('/document/check', [aadharcontroller::class, 'check'])->name('document.check');
Route::post('/document', [aadharcontroller::class, 'store'])->name('document.store');

// Step 1 & 2: Post-login PAN + Aadhaar upload -> Fetch -> Profile creation
Route::middleware('auth')->group(function () {
    Route::get('/onboarding/kyc', [OnboardingController::class, 'show'])->name('onboarding.kyc');
    Route::post('/onboarding/extract', [OnboardingController::class, 'extract'])->name('onboarding.extract');
    Route::post('/onboarding/profile', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::get('/dashboard', function () {
        return redirect()->route('insurance.home');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Main Insuredot Website & Policy Application (requires Login + Completed KYC Profile)
Route::middleware(['auth', EnsureKycProfileCompleted::class])->group(function () {
    Route::get('/insurance', [InsuranceController::class, 'index'])->name('insurance.home');
    Route::get('/insurance/apply/{slug}', [InsuranceController::class, 'apply'])->name('insurance.apply');
    Route::post('/insurance/apply/{slug}', [InsuranceController::class, 'submitApplication'])->name('insurance.submit');
    Route::get('/my-profile', [InsuranceController::class, 'profile'])->name('insurance.profile');
});

// Admin Portal
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');

    Route::middleware(EnsureAdminAuthenticated::class)->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/applications/{application}', [AdminController::class, 'showApplication'])->name('applications.show');
        Route::patch('/applications/{application}/status', [AdminController::class, 'updateStatus'])->name('applications.status');
        Route::get('/applications/{application}/document/{type}/{index?}', [AdminController::class, 'downloadDocument'])->name('applications.document');
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    });
});
Route::get('/run-migrations', function () {
\Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
return '<pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
});

Route::get('/run-migrations-fresh-seed', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh', [
        '--seed' => true,
        '--force' => true,
    ]);
    return '<pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
});

Route::get('/run-seed', function () {
    \Illuminate\Support\Facades\Artisan::call('db:seed', [
        '--force' => true,
    ]);
    return '<pre>' . \Illuminate\Support\Facades\Artisan::output() . '</pre>';
});

require __DIR__.'/auth.php';
