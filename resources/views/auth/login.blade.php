<!doctype html>
<html lang="en">
<head>
    <title>SentryStock - Login</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('asset/css/estilos.css') }}">
</head>

<body>
<header>
    <h1>SentryStock</h1>
</header>

<main>
    <div class="card">

        <p>Control de Inventarios</p>

        <div class="tabs">
            <a href="/login" class="active">Login</a>
            <a href="/register">Registro</a>
        </div>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
        
            <input type="email" name="email" placeholder="Correo Electrónico" required>
        
            <input type="password" name="password" placeholder="Contraseña" required>
        
            <button class="btn">Iniciar sesión</button>
        </form>
        <a href="{{ route('password.request') }}">
            ¿Olvidaste tu contraseña?
        </a>
        @if($errors->any())
            <div style="color:red;">
                {{ $errors->first() }}
            </div>
        @endif

    </div>
</main>

</body>
</html>