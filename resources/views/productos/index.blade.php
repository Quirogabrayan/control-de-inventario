<!doctype html>
<html lang="es">
<head>
    <title>SentryStock - Productos</title>
    <link rel="stylesheet" href="{{ asset('asset/css/estilos.css') }}">
</head>
<body>

<div class="layout">

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">S</div>
            <div>
                <div class="brand-name">SentryStock</div>
                <div class="brand-sub">Control de Inventarios</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('perfil') }}" class="nav-item">
                <span class="nav-icon">&#9737;</span> Mi Perfil
            </a>
            <a href="/productos" class="nav-item active">
                <span class="nav-icon">&#9707;</span> Productos
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">&#9783;</span> Formulario Producto
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">&#9783;</span> Stock
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">&#9783;</span> Movimiento
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">&#9783;</span> Reporte
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Cerrar Sesion</button>
            </form>
        </div>
    </aside>

    {{-- CONTENIDO --}}
    <main class="main-content">

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="page-header">
            <h1>Listado de Productos</h1>
            <button class="btn-primary" onclick="document.getElementById('modal-crear').style.display='flex'">
                + Nuevo Producto
            </button>
        </div>

        {{-- BUSCADOR --}}
        <div class="search-box">
            <input type="text" id="buscador" placeholder="Buscar por nombre, codigo o categoria..."
                   onkeyup="filtrarProductos()">
        </div>

        {{-- TABLA --}}
        <div class="table-container">
            <table id="tabla-productos">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Nombre</th>
                        <th>Categoria</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Min/Tar</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $p)
                    <tr>
                        <td>{{ $p->codigo }}</td>
                        <td><strong>{{ $p->nombre }}</strong></td>
                        <td>{{ $p->categoria }}</td>
                        <td>${{ number_format($p->precio, 0, ',', '.') }}</td>
                        <td>
                            @php
                                $color = $p->stock >= $p->stock_target ? 'badge-green'
                                    : ($p->stock >= $p->stock_minimo ? 'badge-yellow' : 'badge-red');
                            @endphp
                            <span class="badge {{ $color }}">{{ $p->stock }}</span>
                        </td>
                        <td>{{ $p->stock_minimo }}</td>
                        <td class="acciones">
                            <button class="btn-edit" onclick="abrirEditar({{ $p }})">editar</button>
                            <form method="POST" action="/productos/{{ $p->id }}" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn-delete" onclick="return confirm('Eliminar producto?')">eliminar</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center">No hay productos registrados</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p class="table-footer">Mostrando {{ $productos->count() }} de {{ $productos->count() }} productos</p>
        </div>

    </main>
</div>

{{-- MODAL CREAR --}}
<div id="modal-crear" class="modal">
    <div class="modal-box">
        <h3>Nuevo Producto</h3>
        <form method="POST" action="/productos">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Codigo</label>
                    <input type="text" name="codigo" required>
                </div>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="form-group">
                    <label>Categoria</label>
                    <input type="text" name="categoria">
                </div>
                <div class="form-group">
                    <label>Precio</label>
                    <input type="number" name="precio" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock Minimo</label>
                    <input type="number" name="stock_minimo" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock Target</label>
                    <input type="number" name="stock_target" min="0" required>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="document.getElementById('modal-crear').style.display='none'" class="btn-secondary">Cancelar</button>
                <button type="submit" class="btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDITAR --}}
<div id="modal-editar" class="modal">
    <div class="modal-box">
        <h3>Editar Producto</h3>
        <form method="POST" id="form-editar">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div class="form-group">
                    <label>Codigo</label>
                    <input type="text" name="codigo" id="edit-codigo" required>
                </div>
                <div class="form-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" id="edit-nombre" required>
                </div>
                <div class="form-group">
                    <label>Categoria</label>
                    <input type="text" name="categoria" id="edit-categoria">
                </div>
                <div class="form-group">
                    <label>Precio</label>
                    <input type="number" name="precio" id="edit-precio" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" id="edit-stock" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock Minimo</label>
                    <input type="number" name="stock_minimo" id="edit-stock_minimo" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stock Target</label>
                    <input type="number" name="stock_target" id="edit-stock_target" min="0" required>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="document.getElementById('modal-editar').style.display='none'" class="btn-secondary">Cancelar</button>
                <button type="submit" class="btn-primary">Actualizar</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirEditar(p) {
    document.getElementById('edit-codigo').value       = p.codigo;
    document.getElementById('edit-nombre').value       = p.nombre;
    document.getElementById('edit-categoria').value    = p.categoria;
    document.getElementById('edit-precio').value       = p.precio;
    document.getElementById('edit-stock').value        = p.stock;
    document.getElementById('edit-stock_minimo').value = p.stock_minimo;
    document.getElementById('edit-stock_target').value = p.stock_target;
    document.getElementById('form-editar').action      = '/productos/' + p.id;
    document.getElementById('modal-editar').style.display = 'flex';
}

function filtrarProductos() {
    const filtro = document.getElementById('buscador').value.toLowerCase();
    const filas  = document.querySelectorAll('#tabla-productos tbody tr');
    filas.forEach(fila => {
        fila.style.display = fila.textContent.toLowerCase().includes(filtro) ? '' : 'none';
    });
}
</script>

</body>
</html>