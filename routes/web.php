<?php

use App\Http\Controllers\PageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/dashboard/home', [PageController::class, 'dashboard'])->name('dashboard');
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})
    ->middleware('auth')
    ->name('logout');
Route::get('/dashboard/social-account', [PageController::class, 'socialAcountSetup'])->name('socialAcountSetup');

Route::get('/maintenance/clear-cache', function (Request $request) {
    abort_unless(hash_equals((string) config('app.maintenance_token'), (string) $request->query('token')), 403);

    Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'ok',
        'output' => trim(Artisan::output()),
    ]);
})
    ->middleware('throttle:3,1')
    ->name('maintenance.clear-cache');
