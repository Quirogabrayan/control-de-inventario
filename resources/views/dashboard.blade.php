<!doctype html>
<html lang="es">
<head>
    <title>SentryStock - Dashboard</title>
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
            <a href="#" class="nav-item active">Stock</a>
            <a href="#" class="nav-item">Movimiento</a>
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

        <div class="page-header">
            <h1>Dashboard</h1>
        </div>

        {{-- TARJETAS SUPERIORES --}}
        <div class="cards-grid">
            <div class="stat-card">
                <div>
                    <p class="stat-label">Recibido</p>
                    <p class="stat-value">{{ $recibidos }}</p>
                </div>
                <div class="stat-icon blue">
                    <span>&#9744;</span>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="stat-label">Critico</p>
                    <p class="stat-value">{{ $criticos }}</p>
                </div>
                <div class="stat-icon red">
                    <span>&#9888;</span>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="stat-label">Hoy</p>
                    <p class="stat-value">{{ $movimientos_hoy }}</p>
                </div>
                <div class="stat-icon green">
                    <span>&#9632;</span>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="stat-label">Valor</p>
                    <p class="stat-value">${{ number_format($valor_inventario, 0, ',', '.') }}</p>
                </div>
                <div class="stat-icon purple">
                    <span>$</span>
                </div>
            </div>
        </div>

        {{-- FILA INFERIOR --}}
        <div class="dashboard-grid">

            {{-- ALERTAS STOCK BAJO --}}
            <div class="dash-card">
                <h3 class="dash-card-title">Alertas de Stock Bajo</h3>
                @forelse($alertas as $alerta)
                <div class="alerta-item">
                    <div class="d-flex align-items-center gap-2">
                        @if($alerta->stock == 0)
                            <span class="dot red"></span>
                        @else
                            <span class="dot yellow"></span>
                        @endif
                        <div>
                            <p class="alerta-nombre">{{ $alerta->nombre }}</p>
                            <p class="alerta-sub">Stock: {{ $alerta->stock }} / Min: {{ $alerta->stock_minimo }}</p>
                        </div>
                    </div>
                    <a href="/productos" class="btn-comprar">comprar</a>
                </div>
                @empty
                <p class="text-muted">No hay productos en stock critico.</p>
                @endforelse
            </div>

            {{-- ULTIMOS MOVIMIENTOS --}}
            <div class="dash-card">
                <h3 class="dash-card-title">Ultimos Movimientos</h3>
                <table class="tabla-movimientos">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Tipo</th>
                            <th>Qty</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimos_movimientos as $mov)
                        <tr>
                            <td>{{ $mov->producto->nombre ?? '-' }}</td>
                            <td>{{ ucfirst($mov->tipo) }}</td>
                            <td>{{ $mov->cantidad }}</td>
                            <td>{{ $mov->created_at->format('d M Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center;color:#9ca3af">Sin movimientos</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

    </main>
</div>

</body>
</html>