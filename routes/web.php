<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\AuthController;
use App\Http\Controllers\Public\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('public.tentang');
Route::get('/produk-layanan', [PageController::class, 'produkLayanan'])->name('public.produk-layanan');
Route::get('/berita', [HomeController::class, 'berita'])->name('public.berita');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('public.kontak');
Route::post('/kontak', [HomeController::class, 'submitKontak'])->name('public.kontak.submit');
Route::get('/faq', [HomeController::class, 'faq'])->name('public.faq');
Route::get('/testimoni', [PageController::class, 'testimoni'])->name('public.testimoni');
Route::get('/galeri', [PageController::class, 'galeri'])->name('public.galeri');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('public.login');
Route::post('/login', [AuthController::class, 'login'])->name('public.login.submit');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('public.register');
Route::post('/register', [AuthController::class, 'register'])->name('public.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Page Routes
Route::get('/syarat-ketentuan', [PageController::class, 'syaratKetentuan'])->name('public.syarat-ketentuan');
Route::get('/kebijakan-privasi', [PageController::class, 'kebijakanPrivasi'])->name('public.kebijakan-privasi');
Route::get('/cara-bergabung', [PageController::class, 'caraBergabung'])->name('public.cara-bergabung');
Route::get('/download-formulir/{type}', [PageController::class, 'downloadFormulir'])->name('public.download-formulir');
Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('public.sitemap');
