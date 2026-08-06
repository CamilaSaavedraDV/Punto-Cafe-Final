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


class CarritoController extends Controller
{

    public function index(): View
    {
        $carrito = session('carrito', []);
        $subtotal = collect($carrito)
            ->sum(fn($item) => $item['precio'] * $item['cantidad']);

        $totalItems = collect($carrito)
            ->sum('cantidad');

        return view('cliente.carrito', [
            'carrito' => $carrito,
            'subtotal' => $subtotal,
            'totalItems' => $totalItems,
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function agregar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'id_producto' => [
                'required',
                'exists:producto,id_producto'
            ],
        ]);

        $producto = Producto::findOrFail($datos['id_producto']);
        $carrito = session('carrito', []);

        if(isset($carrito[$producto->id_producto])) {

            $carrito[$producto->id_producto]['cantidad']++;

        } else {

            $carrito[$producto->id_producto] = [
                'id_producto' => $producto->id_producto,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'imagen' => $producto->imagen,
                'cantidad' => 1,
            ];

        }

        session([
            'carrito' => $carrito
        ]);

        return redirect()
            ->route('cliente.index');
    }

    public function actualizar(Request $request): RedirectResponse
    {
        $id = $request->input('id_producto');
        $accion = $request->input('accion');
        $carrito = session('carrito', []);

        if(!isset($carrito[$id])) {
            return back();
        }

        switch($accion) {

            case 'sumar':
                $carrito[$id]['cantidad']++;
                break;

            case 'restar':

                $carrito[$id]['cantidad']--;

                if($carrito[$id]['cantidad'] <= 0){
                    unset($carrito[$id]);
                }

                break;

            case 'eliminar':
                unset($carrito[$id]);
                break;
        }

        session([
            'carrito' => $carrito
        ]);

        return back();
    }

    public function checkout(): RedirectResponse
    {
        $carrito = session('carrito', []);

        if(empty($carrito)) {
            return redirect()
                ->route('cliente.carrito')
                ->with('error','El carrito está vacío.');

        }

        $total = collect($carrito)
            ->sum(fn($item) => $item['precio'] * $item['cantidad']);

        DB::transaction(function() use($carrito, $total){

            $pedido = Pedido::create([

                'id_usuario' => Auth::id(),
                'fecha' => now(),
                'estado' => 'pendiente',
                'total' => $total,

            ]);

            foreach($carrito as $item){

                DetallePedido::create([

                    'id_pedido' => $pedido->id_pedido,
                    'id_producto' => $item['id_producto'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],

                ]);
            }
        });

        session()->forget('carrito');

        return redirect()
            ->route('cliente.carrito')
            ->with('success','Pedido realizado correctamente.');

    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();

        return [
            'nombre' => $u->nombre,
            'rol' => $u->rol
        ];
    }

}