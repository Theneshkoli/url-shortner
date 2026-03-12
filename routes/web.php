<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\CompaniesController;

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
    // Short URL management
    Route::get('/short-urls', [ShortUrlController::class, 'index'])->name('short-urls.index');
    Route::post('/short-urls', [ShortUrlController::class, 'store'])->name('short-urls.store');
    // Companies (SuperAdmin)
    Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');
    Route::get('/companies/create', [CompaniesController::class, 'create'])->name('companies.create');
    Route::post('/companies', [CompaniesController::class, 'store'])->name('companies.store');
    // Company user management (create admin/member)
    Route::get('/companies/{company}/users', [\App\Http\Controllers\CompanyUsersController::class, 'index'])->name('companies.users.index');
    Route::get('/companies/{company}/users/create', [\App\Http\Controllers\CompanyUsersController::class, 'create'])->name('companies.users.create');
    Route::post('/companies/{company}/users', [\App\Http\Controllers\CompanyUsersController::class, 'store'])->name('companies.users.store');
});

require __DIR__.'/auth.php';

    // Short URL resolve (public). Throttle to reduce abuse.
    Route::get('/r/{code}', [ShortUrlController::class, 'resolve'])->middleware('throttle:60,1')->name('short-urls.resolve');
