<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\GoogleController;

// Views
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [PageController::class, 'index'])->name('home');
    Route::get('/crear-noticias', [PageController::class, 'announcements'])->name('home.announcement');
    Route::get('/crear-categorias', [PageController::class, 'categories'])->name('home.category');
    Route::get('/noticia/{announcement:id}', [PageController::class, 'viewAnnouncement'])->name('announcement');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Users
Route::get('usuarios', [UserController::class, 'index'])->name('users.index');
Route::post('usuarios', [UserController::class, 'store'])->name('users.store');
Route::get('usuarios/{user:id}', [UserController::class, 'show'])->name('users.show');
Route::put('usuarios/{user:id}', [UserController::class, 'update'])->name('users.update');
Route::delete('usuarios/{user:id}', [UserController::class, 'destroy'])->name('users.destroy');

// Announcements
Route::get('noticias', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::post('noticias', [AnnouncementController::class, 'store'])->name('announcements.store');
Route::get('noticias/{announcement:id}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::put('noticias/{announcement:id}', [AnnouncementController::class, 'update'])->name('announcements.update');
Route::delete('noticias/{announcement:id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

// Categories
Route::get('categorias', [CategoryController::class, 'index'])->name('categories.index');
Route::post('categorias', [CategoryController::class, 'store'])->name('categories.store');
Route::get('categorias/{category:id}', [CategoryController::class, 'show'])->name('categories.show');
Route::put('categorias/{category:id}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('categorias/{category:id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

// Google authentication routes
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.login');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
