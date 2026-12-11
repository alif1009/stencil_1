<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StencilController;
use App\Http\Controllers\VerificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');

    Route::post('/login', function (Request $request) {
        $akun = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (! Auth::attempt($akun)) {
            return back()->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    })->middleware('throttle:5,1'); // maksimal 5 percobaan per menit

    // lupa password lewat email
    Route::get('/lupa-password', [PasswordResetController::class, 'form'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'kirim'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'simpan'])->name('password.update')->middleware('throttle:5,1');
});

// hanya untuk yang sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/stencils/export', [StencilController::class, 'export'])->name('stencils.export');

    // Import Excel (harus di atas resource supaya "import" tidak dibaca sebagai {stencil})
    Route::get('/stencils/import', [StencilController::class, 'importForm'])->name('stencils.import');
    Route::post('/stencils/import', [StencilController::class, 'importUnggah'])->name('stencils.import.upload');
    Route::get('/stencils/import/pratinjau', [StencilController::class, 'importPratinjau'])->name('stencils.import.preview');
    Route::post('/stencils/import/konfirmasi', [StencilController::class, 'importKonfirmasi'])->name('stencils.import.confirm');
    Route::post('/stencils/import/batal', [StencilController::class, 'importBatal'])->name('stencils.import.cancel');

    // stencil terhapus (juga harus di atas resource)
    Route::get('/stencils/terhapus', [StencilController::class, 'terhapus'])->name('stencils.trash');
    Route::post('/stencils/{id}/pulihkan', [StencilController::class, 'pulihkan'])->whereNumber('id')->name('stencils.restore');

    Route::get('/riwayat', [LogController::class, 'index'])->name('log.index');

    Route::resource('stencils', StencilController::class)->except([]);

    Route::get('/verification', [VerificationController::class, 'index'])->name('verification.index');
    Route::post('/verification/{stencil}', [VerificationController::class, 'simpan'])->name('verification.save');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/nama', [ProfileController::class, 'gantiNama'])->name('profile.name');
    Route::put('/profile/email', [ProfileController::class, 'gantiEmail'])->name('profile.email');
    Route::put('/profile/password', [ProfileController::class, 'gantiPassword'])->name('profile.password');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    })->name('logout');
});
