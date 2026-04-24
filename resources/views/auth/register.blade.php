<!doctype html>
<html lang="en">
<head>
    <title>SentryStock - Registro</title>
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
            <a href="/login">Login</a>
            <a href="/register" class="active">Registro</a>
        </div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
        
            <input type="text" name="name" placeholder="Nombre" required>
        
            <input type="email" name="email" placeholder="Correo Electrónico" required>
        
            <input type="password" name="password" placeholder="Contraseña" required>
        
 
            <input type="password" name="password_confirmation" placeholder="Confirmar Contraseña" required>
        
            <button class="btn">Registrarse</button>
        </form>
        
   
        @if($errors->any())
            <div style="color:red;">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
</main>

</body>
</html>