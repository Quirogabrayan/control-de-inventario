<!doctype html>
<html lang="es">
<head>
  <title>Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-3 d-flex justify-content-between">
  <a class="navbar-brand" href="{{ route('dashboard') }}">SentryStock</a>
  <div class="d-flex align-items-center gap-3">
    <a href="{{ route('perfil') }}" class="text-white text-decoration-none">Mi Perfil</a>
    <form action="{{ route('logout') }}" method="POST" class="m-0">
      @csrf
      <button class="btn btn-outline-light btn-sm">Cerrar sesion</button>
    </form>
  </div>
</nav>

<main class="py-4">
  @yield('content')
</main>

</body>
</html>