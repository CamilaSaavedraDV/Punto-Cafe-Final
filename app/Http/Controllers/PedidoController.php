<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PedidoController extends Controller
{

    private array $estadosPermitidos = [
        'pendiente',
        'en_preparacion',
        'disponible',
        'entregado',
        'cancelado',
    ];



    public function updateStatus(Request $request, $id): RedirectResponse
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



        abort_unless(ctype_digit((string) $id), 404);

        $pedido = Pedido::findOrFail($id);



        $pedido->update([

            'estado' => $datos['estado']

        ]);



        return back()
            ->with(
                'success',
                'Estado del pedido actualizado correctamente.'
            );

    }

}