<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();
        return view('productos.index', compact('productos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo'        => 'required|unique:productos,codigo',
            'nombre'        => 'required|string|max:255',
            'categoria'     => 'nullable|string|max:255',
            'precio'        => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'stock_minimo'  => 'required|integer|min:0',
            'stock_target'  => 'required|integer|min:0',
        ]);

        Producto::create($request->all());
        return back()->with('success', 'Producto creado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'codigo'        => 'required|unique:productos,codigo,' . $id,
            'nombre'        => 'required|string|max:255',
            'categoria'     => 'nullable|string|max:255',
            'precio'        => 'required|numeric|min:0',
            'stock'         => 'required|integer|min:0',
            'stock_minimo'  => 'required|integer|min:0',
            'stock_target'  => 'required|integer|min:0',
        ]);

        $producto->update($request->all());
        return back()->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        Producto::destroy($id);
        return back()->with('success', 'Producto eliminado correctamente.');
    }
}