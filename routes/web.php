<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\ExperienceController as AdminExperienceController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\SiteSettingController as AdminSiteSettingController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\DestinationController as PublicDestinationController;
use App\Http\Controllers\ExperienceController as PublicExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController as PublicPackageController;
use App\Http\Controllers\ReservationController;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/reservas', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservations', [ReservationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('reservations.store');
Route::post('/contact-messages', [ContactMessageController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact-messages.store');
Route::post('/contacto', [ContactMessageController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact-page.store');
Route::get('/destinos', [PublicDestinationController::class, 'index'])->name('destinations.index');
Route::get('/destinos/{destination:slug}', [PublicDestinationController::class, 'show'])->name('destinations.show');
Route::get('/paquetes', [PublicPackageController::class, 'index'])->name('packages.index');
Route::get('/paquetes/{package:slug}', [PublicPackageController::class, 'show'])->name('packages.show');
Route::get('/experiencias', [PublicExperienceController::class, 'index'])->name('experiences.index');
Route::get('/experiencias/{experience:slug}', [PublicExperienceController::class, 'show'])->name('experiences.show');
Route::view('/nosotros', 'about')->name('about');
Route::view('/contacto', 'contact')->name('contact');

Route::get('/cliente/iniciar-sesion', [CustomerAuthController::class, 'create'])->name('customer.login');
Route::get('/cliente/google', [CustomerAuthController::class, 'redirectToGoogle'])
    ->middleware('throttle:10,1')
    ->name('customer.google.redirect');
Route::get('/cliente/google/callback', [CustomerAuthController::class, 'handleGoogleCallback'])
    ->middleware('throttle:10,1')
    ->name('customer.google.callback');

Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware('customer')
    ->prefix('cliente')
    ->name('customer.')
    ->group(function (): void {
        Route::get('/cuenta', [CustomerAuthController::class, 'dashboard'])->name('dashboard');
        Route::post('/cerrar-sesion', [CustomerAuthController::class, 'destroy'])->name('logout');
    });

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/settings', [AdminSiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSiteSettingController::class, 'update'])->name('settings.update');
        Route::resource('hero-slides', AdminHeroSlideController::class)->except('show');
        Route::resource('destinations', AdminDestinationController::class)->except('show');
        Route::resource('experiences', AdminExperienceController::class)->except('show');
        Route::resource('packages', AdminPackageController::class)->except('show');
        Route::resource('testimonials', AdminTestimonialController::class)->except('show');
        Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
        Route::patch('/reservations/{reservation}', [AdminReservationController::class, 'update'])
            ->name('reservations.update');
        Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
        Route::patch('/messages/{contactMessage}', [AdminContactMessageController::class, 'update'])
            ->name('messages.update');
    });

Route::fallback(fn (): Response => response()->view('errors.404', status: 404));
