<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TravelCrewController;
use App\Http\Controllers\TripBudgetController;
use App\Http\Controllers\TripController;
use App\Http\Controllers\TripSharingController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegistration'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');
    Route::view('/forgot-password', 'auth.forgot-password-demo')->name('password.request');
});

Route::get('/shared/{token}', [TripSharingController::class, 'publicShow'])->name('shared.show');
Route::get('/invite/{token}', [TripSharingController::class, 'invitationShow'])->name('trip-invitations.show');

Route::middleware('auth')->group(function (): void {
    Route::get('/home', HomeController::class)->name('home');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::view('/feature-preview', 'feature-preview')->name('feature-preview');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/explore', [DestinationController::class, 'index'])->name('explore');
    Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');
    Route::get('/trips/create', [TripController::class, 'create'])->name('trips.create');
    Route::post('/trips', [TripController::class, 'store'])->name('trips.store');
    Route::get('/trips/create/activities', [TripController::class, 'activities'])->name('trips.activities');
    Route::post('/trips/create/activities', [TripController::class, 'storeActivities'])->name('trips.activities.store');
    Route::get('/trips/create/review', [TripController::class, 'review'])->name('trips.review');
    Route::post('/trips/create/complete', [TripController::class, 'complete'])->name('trips.complete');
    Route::get('/my-trips', [TripController::class, 'index'])->name('trips.index');
    Route::get('/my-trips/{trip}/itinerary', [TripController::class, 'show'])->name('trips.show');
    Route::get('/my-trips/{trip}/crew', [TravelCrewController::class, 'show'])->name('trips.crew');
    Route::post('/my-trips/{trip}/messages', [TravelCrewController::class, 'storeMessage'])->name('trips.messages.store');
    Route::get('/my-trips/{trip}/route', [TripController::class, 'routeMap'])->name('trips.route');
    Route::get('/my-trips/{trip}/print', [TripController::class, 'print'])->name('trips.print');
    Route::get('/my-trips/{trip}/budget', [TripBudgetController::class, 'show'])->name('trips.budget');
    Route::post('/my-trips/{trip}/expenses', [TripBudgetController::class, 'store'])->name('trips.expenses.store');
    Route::get('/my-trips/{trip}/share', [TripSharingController::class, 'show'])->name('trips.share');
    Route::patch('/my-trips/{trip}/share', [TripSharingController::class, 'updateAccess'])->name('trips.share.update');
    Route::post('/my-trips/{trip}/invitations', [TripSharingController::class, 'invite'])->name('trips.invitations.store');
    Route::patch('/my-trips/{trip}/invitations/{invitation}', [TripSharingController::class, 'updateInvitation'])->name('trips.invitations.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
