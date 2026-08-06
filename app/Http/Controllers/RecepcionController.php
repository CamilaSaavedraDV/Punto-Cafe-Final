<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;


class RecepcionController extends Controller
{

    public function index(): View
    {

        $pedidos = Pedido::with([
                'detalles.producto'
            ])
            ->orderByDesc('fecha')
            ->get();


        return view('recepcion.index', [

            'pedidos' => $pedidos,

            'usuarioLogueado' => $this->usuarioLogueado()

        ]);

    }



    public function createPedido(): View
    {

        $productos = Producto::where('activo',1)
            ->orderBy('nombre')
            ->get();


        return view('recepcion.create', [

            'productos'=>$productos,

            'usuarioLogueado'=>$this->usuarioLogueado()

        ]);

    }



    public function storePedido(Request $request): RedirectResponse
    {

        $datos = $request->validate([

            'productos' => [
                'required',
                'array'
            ],

            'productos.*.id_producto'=>[
                'required',
                'exists:producto,id_producto'
            ],

            'productos.*.cantidad'=>[
                'required',
                'integer',
                'min:1'
            ]

        ]);



        DB::transaction(function() use($datos){

            $total = 0;


            foreach($datos['productos'] as $item){

                $producto = Producto::findOrFail(
                    $item['id_producto']
                );


                $total += 
                    $producto->precio *
                    $item['cantidad'];

            }



            $pedido = Pedido::create([

                'id_usuario'=>Auth::id(),

                'fecha'=>now(),

                'estado'=>'PENDIENTE',

                'total'=>$total

            ]);



            foreach($datos['productos'] as $item){


                $producto = Producto::findOrFail(
                    $item['id_producto']
                );


                DetallePedido::create([

                    'id_pedido'=>$pedido->id_pedido,

                    'id_producto'=>$producto->id_producto,

                    'cantidad'=>$item['cantidad'],

                    'precio_unitario'=>$producto->precio

                ]);


            }


        });



        return redirect()
            ->route('recepcion.index')
            ->with(
                'success',
                'Pedido creado correctamente.'
            );

    }




    private function usuarioLogueado(): array
    {

        $u = Auth::user();


        return [

            'nombre'=>$u->nombre,

            'rol'=>$u->rol

        ];

    }

}