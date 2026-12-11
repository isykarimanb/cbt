<?php

use App\Http\Controllers\DashboardRedirectController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/api/server-time', function () {
    return response()->json([
        'timestamp' => (int) (now()->getTimestamp() * 1000),
        'time' => now()->format('H:i:s'),
        'date' => now()->translatedFormat('l, d F Y'),
        'timezone' => 'WIB',
    ]);
})->name('api.server-time');

require __DIR__.'/auth.php';
