<?php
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
    Route::view('/', 'beranda');
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    });
});