<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TurismoController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MovimientoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/* HOME */
Route::get('/', function () {
    return redirect('/login');
});

/* REGISTER */
Route::get('/register', [RegisterController::class, 'create'])
    ->name('auth.register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

/* LOGIN */
Route::get('/login', [LoginController::class, 'create'])
    ->name('auth.login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('login.store');

/* LOGOUT */
Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/* DASHBOARD */
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/* CONTACTO */
Route::post('/contacto', [TurismoController::class, 'enviarContacto'])
    ->name('contacto.enviar')
    ->middleware('auth');

/* RUTAS PROTEGIDAS */
Route::middleware('auth')->group(function () {

    Route::resource('posts', PostController::class);

    /* PERFIL */
    Route::get('/perfil', [ProfileController::class, 'index'])->name('perfil');
    Route::post('/perfil', [ProfileController::class, 'update'])->name('perfil.update');

    /* MOVIMIENTOS */
    Route::get('/movimientos', [MovimientoController::class, 'index'])->name('movimientos');
    Route::post('/movimientos', [MovimientoController::class, 'store'])->name('movimientos.store');

    /* PRODUCTOS */
    Route::get('/productos', [ProductoController::class, 'index']);
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

    /* RECUPERAR CONTRASEÑA */
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));
        return back()->with('status', __($status));
    })->name('password.email');

    Route::get('/reset-password/{token}', function ($token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');

    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return redirect('/login')->with('status', __($status));
    })->name('password.update');

});