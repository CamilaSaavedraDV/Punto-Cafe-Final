<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PedidoController extends Controller
{

    private array $estadosPermitidos = [
        'PENDIENTE',
        'EN_PREPARACION',
        'LISTO',
        'ENTREGADO',
        'CANCELADO'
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