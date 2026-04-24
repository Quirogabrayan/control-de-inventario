<?php

use App\Models\Producto;
use Illuminate\Http\Request;

public function index()
{
    $productos = Producto::all();
    return view('productos.index', compact('productos'));
}

public function store(Request $request)
{
    Producto::create($request->all());
    return back();
}

public function update(Request $request, $id)
{
    $producto = Producto::find($id);
    $producto->update($request->all());
    return back();
}

public function destroy($id)
{
    Producto::destroy($id);
    return back();
}