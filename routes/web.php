<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\ProfileController;

// Redirection vers login si non connecté
Route::get('/', function () {
    return redirect()->route('login');
});

// Routes Authentification
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Routes protégées par authentification
Route::middleware('auth')->group(function () {

    // Page d’accueil type dashboard
    Route::get('/home', [StatusController::class, 'index'])->name('home');

    // Gestion des statuts
    Route::post('/statuses', [StatusController::class, 'store'])->name('statuses.store');

    // Applications (postuler à un statut)
    Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');

    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});
