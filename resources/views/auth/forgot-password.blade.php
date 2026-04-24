<!doctype html>
<html lang="en">
<head>
    <title>SentryStock - Recuperar contraseña</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tus estilos -->
    <link rel="stylesheet" href="{{ asset('asset/css/estilos.css') }}">
</head>

<body>

<header>
    <h1>SentryStock</h1>
</header>

<main>
    <div class="card">

        <p>Recuperar contraseña</p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <input type="email" name="email" placeholder="Correo Electrónico" required>

            <button class="btn">Enviar enlace</button>
        </form>

        <!-- MENSAJE DE ÉXITO -->
        @if (session('status'))
            <div style="color:green; margin-top:10px;">
                {{ session('status') }}
            </div>
        @endif

        <!-- ERRORES -->
        @if ($errors->any())
            <div style="color:red; margin-top:10px;">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- VOLVER -->
        <div style="margin-top:15px;">
            <a href="{{ route('auth.login') }}">Volver al login</a>
        </div>

    </div>
</main>

</body>
</html>