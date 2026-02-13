<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EmailController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Routes pour voir les emails (développement)
Route::get('/emails', [EmailController::class, 'index'])->name('emails.index');
Route::get('/emails/{id}', [EmailController::class, 'show'])->name('emails.show');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{event:slug}/register', [EventController::class, 'register'])->name('events.register');
Route::post('/events/{event:slug}/register', [EventController::class, 'storeRegistration'])->name('events.storeRegistration');
Route::get('/events/{event:slug}/confirmation', [EventController::class, 'confirmation'])->name('events.confirmation');
Route::get('/registrations/{token}/cancel', [EventController::class, 'cancelRegistration'])->name('registrations.cancel');

// Routes pour les invitations
Route::get('/invitations/{token}', [EventController::class, 'showInvitation'])->name('invitations.show');
Route::post('/invitations/{token}/accept', [EventController::class, 'acceptInvitation'])->name('invitations.accept');
Route::post('/invitations/{token}/refuse', [EventController::class, 'refuseInvitation'])->name('invitations.refuse');