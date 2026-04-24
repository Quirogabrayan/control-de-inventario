<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TurismoController; 
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductoController;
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
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

/* CONTACTO (puedes dejarlo o eliminar luego) */
Route::post('/contacto', [TurismoController::class, 'enviarContacto'])
    ->name('contacto.enviar')
    ->middleware('auth');


/* POSTS (lo dejamos por si lo usas) */
Route::middleware('auth')->group(function () {

    Route::resource('posts', PostController::class);

    /* PRODUCTOS (INVENTARIO) */
    Route::get('/productos', [ProductoController::class, 'index']);
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

    /* RECUPERAR CONTRASEÑA */

/* RECUPERAR CONTRASEÑA */

// formulario (poner correo)
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// enviar correo
Route::post('/forgot-password', function (Request $request) {

    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return back()->with('status', __($status));
})->name('password.email');


// formulario para nueva contraseña
Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');


// guardar nueva contraseña
Route::post('/reset-password', function (Request $request) {

    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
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






