<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        return view('pedido.index');
    }

    public function create()
    {
        return view('pedido.create');
    }

    public function store(Request $request)
    {
        return redirect()->route('pedido.index')
            ->with('success', 'Pedido creado correctamente.');
    }

    public function show($id)
    {
        return view('pedido.show', compact('id'));
    }

    public function edit($id)
    {
        return view('pedido.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('pedido.index')
            ->with('success', 'Pedido actualizado correctamente.');
    }

    public function destroy($id)
    {
        return redirect()->route('pedido.index')
            ->with('success', 'Pedido eliminado correctamente.');
    }
}