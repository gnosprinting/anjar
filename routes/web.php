<?php

use App\Http\Controllers\Admin\AdminSetupController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SkillCategoryController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/proyek/{slug}', [PortfolioController::class, 'showProject'])->name('projects.show');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:3,1')->name('contact.store');
Route::get('/setup-admin', [AdminSetupController::class, 'create'])->middleware('throttle:10,1')->name('admin.setup');
Route::post('/setup-admin', [AdminSetupController::class, 'store'])->middleware('throttle:5,1')->name('admin.setup.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('experiences', ExperienceController::class)->except(['show']);
    Route::resource('kategori-keahlian', SkillCategoryController::class)->except(['show'])->parameters(['kategori-keahlian' => 'category'])->names('skill-categories');
    Route::resource('skills', SkillController::class)->except(['show']);
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/pesan', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('/pesan/{contactMessage}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::delete('/pesan/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
});
