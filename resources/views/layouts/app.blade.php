<!doctype html>
<html lang="es"><head>
  <title>Panel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- 👇 ESTA ES LA QUE FALTA -->
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<script>
  function toggleMenu() {
      let sidebar = document.getElementById("sidebar");
  
      if (sidebar.style.width === "250px") {
          sidebar.style.width = "0";
      } else {
          sidebar.style.width = "250px";
      }
  }
  </script><body>
  <nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('posts.index') }}">Posts</a>
    <form action="{{ route('logout') }}" method="POST">
      @csrf  <button>Cerrar sesión</button>
    </form>
  </nav>
  <main class="py-4">@yield('content')</main>
  <!-- Botón menú -->
<button class="menu-btn" onclick="toggleMenu()">☰</button>

<!-- Sidebar -->
<div id="sidebar" class="sidebar">
  <a href="{{ route('dashboard') }}"> Inicio</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="logout-btn">🚪 Cerrar sesión</button>
        <a href="{{ route('posts.index') }}" class="btn btn-primary">
          Gestionar publicaciones
    </form>
</div>
</body></html>