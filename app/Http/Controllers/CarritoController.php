<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarritoController extends Controller
{
    public function index()
    {
        return view('carrito.index');
    }

    public function agregar(Request $request)
    {
        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    public function eliminar($id)
    {
        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    public function vaciar()
    {
        return redirect()->back()->with('success', 'Carrito vaciado.');
    }

    public function confirmar()
    {
        return view('carrito.confirmar');
    }
}