<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;

Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', function () {
    if (!session('user')) {
        return redirect('/login');
    }
    return view('dashboard.index');
});

Route::get('/admin/login', [AdminAuthController::class, 'loginForm']);
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout']);

Route::get('/admin/dashboard', function () {
    if (!session('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.dashboard');
});

Route::get('/petugas/login', function () {
    return view('petugas.login');
})->name('petugas.login');

Route::post('/petugas/login', function (Request $request) {
    if (
        $request->username === 'petugas' &&
        $request->password === 'petugas123'
    ) {
        session(['petugas_login' => true]);
        return redirect('/petugas/dashboard');
    }
    return back()->with('error', 'Username atau Password salah');
})->name('petugas.login.process');

Route::get('/petugas/dashboard', function () {
    if (!session('petugas_login')) {
        return redirect('/petugas/login');
    }
    return view('petugas.dashboard');
});

Route::get('/petugas/logout', function () {
    session()->forget('petugas_login');
    return redirect('/petugas/login');
});

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/verifikasi-produk', function () {
        return view('admin.verifikasi-produk');
    })->name('admin.verifikasi.produk');

    Route::get('/verifikasi-penjual', function () {
        return view('admin.verifikasi_penjual');
    });
});

Route::prefix('petugas')->group(function() {
    Route::get('/dashboard', function () {
        return view('petugas.dashboard');
    })->name('petugas.dashboard');

    Route::get('/verifikasi-produk', function () {
        return view('petugas.verifikasi-produk');
    })->name('petugas.verifikasi.produk');
});

Route::get('/', function () {
    return view('welcome');
});
