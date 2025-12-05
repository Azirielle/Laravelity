<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// This tells Laravel: "When user visits /, show the Welcome.vue file"
Route::get('/', function () {
    return Inertia::render('Welcome');
});

Route::get('/products', function () {
    return Inertia::render('Products');
});

Route::get('/about', function () {
    return Inertia::render('About');
});

Route::get('/contact', function () {
    return Inertia::render('Contact');
});

// Default dashboard routes (Keep these if you want login features later)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});
