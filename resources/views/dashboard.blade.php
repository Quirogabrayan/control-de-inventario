<!doctype html>
<html lang="en">
<head>
    <title>SentryStock - Dashboard</title>
    <link rel="stylesheet" href="{{ asset('asset/css/estilos.css') }}">
</head>

<body>

<header>
    <h1>SentryStock</h1>
</header>

<main>
    <div class="card">

        <p>Bienvenida {{ auth()->user()->name }}</p>

        <a href="/productos">Gestionar productos</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn">Cerrar sesión</button>
        </form>

    </div>
</main>

</body>
</html>