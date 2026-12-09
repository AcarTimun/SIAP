<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('beranda')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
});

Route::middleware('auth')->group(function () {
    // ponytail: placeholder beranda bersama sampai Beranda 3 role + RoleMiddleware dibangun di Tahap 2
    Route::get('/beranda', function (Request $request) {
        if (! $request->user()->isAktif()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['login' => 'Akun Anda telah dinonaktifkan. Hubungi Admin.']);
        }

        return view('beranda', ['user' => $request->user()]);
    })->name('beranda');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
