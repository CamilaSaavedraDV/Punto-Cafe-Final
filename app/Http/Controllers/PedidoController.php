<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoMesa;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{

    private array $estadosPermitidos = [
        'pendiente',
        'en_preparacion',
        'disponible',
        'entregado',
        'cancelado',
    ];



    public function updateStatus(Request $request, int $id): RedirectResponse
    {

        $datos = $request->validate([

            'estado' => [
                'required',
                'in:' . implode(',', $this->estadosPermitidos)
            ]

        ], [

            'required' => 'Debe seleccionar un estado.',
            'in' => 'El estado seleccionado no es válido.'

        ]);



        $transiciones = [
            'pendiente' => ['en_preparacion', 'cancelado'],
            'en_preparacion' => ['disponible', 'cancelado'],
            'disponible' => ['entregado', 'cancelado'],
            'entregado' => [],
            'cancelado' => [],
        ];

        $pedido = DB::transaction(function () use ($id, $datos, $transiciones) {
            $pedido = Pedido::with(['detalles', 'pedidoMesa.mesa'])->lockForUpdate()->findOrFail($id);

            if ($pedido->estado === $datos['estado']) {
                return $pedido;
            }

            if (! in_array($datos['estado'], $transiciones[$pedido->estado] ?? [], true)) {
                return null;
            }

            if ($datos['estado'] === 'cancelado') {
                foreach ($pedido->detalles as $detalle) {
                    Producto::whereKey($detalle->producto_id)
                        ->lockForUpdate()
                        ->increment('stock', $detalle->cantidad);
                }
            }

            $pedido->update(['estado' => $datos['estado']]);

            if (in_array($datos['estado'], ['entregado', 'cancelado'], true) && $pedido->pedidoMesa?->mesa) {
                $mesa = $pedido->pedidoMesa->mesa;
                $hayPedidosActivos = PedidoMesa::where('mesa_id', $mesa->id)
                    ->where('pedido_id', '!=', $pedido->id)
                    ->whereHas('pedido', fn ($query) => $query->whereNotIn('estado', ['entregado', 'cancelado']))
                    ->exists();

                if (! $hayPedidosActivos) {
                    $mesa->update(['estado' => 'libre']);
                }
            }

            return $pedido;
        });

        if (! $pedido) {
            return back()->with('error', 'No se puede realizar ese cambio de estado para el pedido.');
        }



        return back()
            ->with(
                'success',
                $pedido->wasChanged('estado')
                    ? 'Estado del pedido actualizado correctamente.'
                    : 'El pedido ya tenía ese estado.'
            );

    }

}
