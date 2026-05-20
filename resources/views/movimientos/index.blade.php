<!doctype html>
<html lang="es">
<head>
    <title>SentryStock - Movimientos</title>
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
            <a href="{{ route('perfil') }}" class="nav-item">Mi Perfil</a>
            <a href="/productos" class="nav-item">Productos</a>
            <a href="#" class="nav-item">Formulario Producto</a>
            <a href="#" class="nav-item">Stock</a>
            <a href="{{ route('movimientos') }}" class="nav-item active">Movimiento</a>
            <a href="#" class="nav-item">Reporte</a>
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

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="page-header">
            <h1>Registro de Movimientos</h1>
            <button class="btn-primary" onclick="document.getElementById('modal-movimiento').style.display='flex'">
                + Registrar Movimiento
            </button>
        </div>

        {{-- TABLA --}}
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Producto</th>
                        <th>Stock Previo</th>
                        <th>Cantidad</th>
                        <th>Fecha</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movimientos as $mov)
                    <tr>
                        <td>
                            @if($mov->tipo === 'entrada')
                                <span class="badge-entrada">Entrada</span>
                            @else
                                <span class="badge-salida">Salida</span>
                            @endif
                        </td>
                        <td><strong>{{ $mov->producto->nombre ?? '-' }}</strong></td>
                        <td>{{ $mov->stock_previo }}</td>
                        <td>{{ $mov->cantidad }}</td>
                        <td>{{ $mov->created_at->format('d/m/Y') }}</td>
                        <td>{{ $mov->motivo ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#9ca3af">No hay movimientos registrados</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </main>
</div>

{{-- MODAL REGISTRAR MOVIMIENTO --}}
<div id="modal-movimiento" class="modal">
    <div class="modal-box">
        <h3>Registrar Movimiento</h3>
        <form method="POST" action="{{ route('movimientos.store') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group" style="grid-column: span 2">
                    <label>Producto</label>
                    <select name="producto_id" required>
                        <option value="">Selecciona un producto</option>
                        @foreach($productos as $p)
                            <option value="{{ $p->id }}">{{ $p->nombre }} (Stock: {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Tipo</label>
                    <select name="tipo" required>
                        <option value="entrada">Entrada</option>
                        <option value="salida">Salida</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Cantidad</label>
                    <input type="number" name="cantidad" min="1" required>
                </div>
                <div class="form-group" style="grid-column: span 2">
                    <label>Motivo</label>
                    <input type="text" name="motivo" placeholder="Ej: Compra proveedor, Venta...">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" onclick="document.getElementById('modal-movimiento').style.display='none'" class="btn-secondary">Cancelar</button>
                <button type="submit" class="btn-primary">Registrar</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>