<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\SocialiteController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }
    return view('home');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalUsers' => \App\Models\User::count(),
            'recentUsers' => \App\Models\User::latest()->take(10)->get(),
        ]);
    });

    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    });
});

Route::prefix('auth/github')->group(function () {
    Route::get('/redirect', [SocialiteController::class, 'redirectToGithub'])->name('github.redirect');
    Route::get('/callback', [SocialiteController::class, 'handleGithubCallback'])->name('github.callback');
});
