<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    private array $etiquetaAEnum = [
        'pendiente'       => 'pendiente',
        'en_preparacion'  => 'en_preparacion',
        'disponible'      => 'disponible',
        'entregado'       => 'entregado',
        'cancelado'       => 'cancelado',
        'Pendiente'       => 'pendiente',
        'En preparación'  => 'en_preparacion',
        'Disponible'      => 'disponible',
        'Entregado'       => 'entregado',
        'Cancelado'       => 'cancelado',
    ];

    public function updateStatus(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'estado' => ['required', 'string'],
        ], [
            'required' => 'Este campo es obligatorio.',
        ]);

        $enviado = $request->input('estado');
        $enum = $this->etiquetaAEnum[$enviado] ?? null;

        if (! $enum) {
            return back()->with('error', 'Estado inválido.');
        }

        try {
            $pedido = Pedido::findOrFail($id);
            $pedido->update(['estado' => $enum]);

            if (in_array($enum, ['entregado', 'cancelado'], true) && $pedido->mesa) {
                $pedido->mesa->update(['estado' => 'libre']);
            }

            return back()->with('success', 'Estado del pedido actualizado.');
        } catch (\Exception $e) {
            return back()->with('error', 'No fue posible actualizar el pedido.');
        }
    }
}