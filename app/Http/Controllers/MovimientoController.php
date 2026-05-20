<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\Producto;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function index()
    {
        $movimientos = Movimiento::with('producto')->latest()->get();
        $productos   = Producto::all();
        return view('movimientos.index', compact('movimientos', 'productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo'        => 'required|in:entrada,salida',
            'cantidad'    => 'required|integer|min:1',
            'motivo'      => 'nullable|string|max:255',
        ]);

        $producto = Producto::findOrFail($request->producto_id);

        if ($request->tipo === 'salida' && $producto->stock < $request->cantidad) {
            return back()->withErrors(['cantidad' => 'No hay suficiente stock disponible.']);
        }

        $stock_previo = $producto->stock;

        if ($request->tipo === 'entrada') {
            $producto->stock += $request->cantidad;
        } else {
            $producto->stock -= $request->cantidad;
        }

        $producto->save();

        Movimiento::create([
            'producto_id' => $request->producto_id,
            'tipo'        => $request->tipo,
            'cantidad'    => $request->cantidad,
            'stock_previo'=> $stock_previo,
            'motivo'      => $request->motivo,
        ]);

        return back()->with('success', 'Movimiento registrado correctamente.');
    }
}