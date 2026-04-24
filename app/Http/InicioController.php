<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InicioController extends Controller
{
    // Mostrar la página principal
    public function index()
    {
        return view('inicio');
    }

    // Procesar el formulario
    public function contacto(Request $request)
    {
        $request->validate([
            'nombre' => 'required|min:3',
            'email' => 'required|email',
            'profesion' => 'required|min:5'
        ]);

        return back()->with('success', 'Mensaje enviado correctamente');
    }
}