<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Movimiento;

class DashboardController extends Controller
{
    public function index()
    {
        // Tarjetas superiores
        $recibidos = Movimiento::where('tipo', 'entrada')
            ->whereDate('created_at', today())
            ->sum('cantidad');

        $criticos = Producto::whereColumn('stock', '<', 'stock_minimo')->count();

        $movimientos_hoy = Movimiento::whereDate('created_at', today())->count();

        $valor_inventario = Producto::selectRaw('SUM(stock * precio) as total')
            ->value('total') ?? 0;

        // Alertas de stock bajo
        $alertas = Producto::whereColumn('stock', '<=', 'stock_minimo')->get();

        // Ultimos movimientos
        $ultimos_movimientos = Movimiento::with('producto')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'recibidos',
            'criticos',
            'movimientos_hoy',
            'valor_inventario',
            'alertas',
            'ultimos_movimientos'
        ));
    }
}