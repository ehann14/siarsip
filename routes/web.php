<?php
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LetterTypeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'login')->name('login');
    Route::post('/login', function (Request $request) {
        $data = $request->validate(['username' => 'required|string', 'password' => 'required|string']);
        if (! Auth::attempt($data + ['is_active' => true])) {
            return back()->withErrors(['username' => 'Nama pengguna atau kata sandi salah.'])->onlyInput('username');
        }
        $request->session()->regenerate();
        return redirect()->intended('/');
    })->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class);
    Route::get('/pindai', [ArchiveController::class, 'scan'])->name('archives.scan');
    Route::resource('arsip', ArchiveController::class)->names('archives')->parameters(['arsip' => 'archive']);
    Route::get('/arsip/{archive}/preview', [ArchiveController::class, 'preview'])->name('archives.preview');
    Route::get('/arsip/{archive}/unduh', [ArchiveController::class, 'download'])->name('archives.download');
    Route::resource('jenis-surat', LetterTypeController::class)->only(['index', 'store', 'update', 'destroy'])
        ->names('types')->parameters(['jenis-surat' => 'type'])->middleware('can:manage-types');

    Route::middleware('can:manage')->group(function () {
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/excel', [ReportController::class, 'csv'])->name('reports.csv');
    });
    Route::get('/log-aktivitas', ActivityLogController::class)->middleware('can:view-logs')->name('logs.index');

    Route::middleware('can:manage-users')->group(function () {
        Route::post('/pengguna/izin-kategori', [UserController::class, 'typePermission'])->name('users.type-permission');
        Route::resource('pengguna', UserController::class)->except('show')
            ->names('users')->parameters(['pengguna' => 'user']);

        Route::get('/backup', [BackupController::class, 'index'])->name('backups.index');
        Route::post('/backup', [BackupController::class, 'store'])->name('backups.store');
        Route::get('/backup/{name}', [BackupController::class, 'download'])
            ->where('name', 'backup-[0-9]{8}-[0-9]{6}-[a-z0-9]{4}\.zip')->name('backups.download');
    });

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    });
});