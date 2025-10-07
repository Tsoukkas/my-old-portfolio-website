<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CVController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\Auth\RegisterController;

// Home page
Route::get('/', [CVController::class, 'index']);

// Static pages
Route::view('/about', 'about');
Route::view('/myresume', 'myresume');
Route::view('/code', 'code');
Route::view('/todolist', 'todolist');
Route::view('/projects', 'projects');
Route::view('/tetris', 'tetris');
Route::view('/weather', 'weather');
Route::view('/signin', 'auth.signin');

// Contact routes (controller handles showing form and sending)
Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Google OAuth routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Registration routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'register'])->name('register');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
});
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');


Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

use App\Http\Controllers\Auth\ChangePasswordController;

Route::get('/change-password', [ChangePasswordController::class, 'show'])->name('changePassword');
Route::post('/change-password', [ChangePasswordController::class, 'update'])->name('postChangePassword');

