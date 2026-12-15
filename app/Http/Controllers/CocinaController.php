<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CocinaController extends Controller
{
    public function index(): View
    {
        $pedidos = Pedido::with(['detalles.producto', 'pedidoMesa.mesa'])
            ->whereIn('estado', [
                'pendiente',
                'en_preparacion',
                'disponible',
            ])
            ->orderBy('created_at', 'asc')
            ->paginate(6)
            ->through(fn (Pedido $pedido) => [
                'id' => $pedido->id,
                'mesa' => $pedido->pedidoMesa?->mesa
                    ? 'Mesa ' . $pedido->pedidoMesa->mesa->numero
                    : ($pedido->origen === 'cliente' ? 'Retiro en local' : 'Mostrador'),
                'creado_hace' => $pedido->created_at->diffForHumans(null, true),
                'estado' => $pedido->estado,
                'items' => $pedido->detalles->map(fn ($d) => [
                    'nombre' => $d->producto->nombre ?? 'Producto eliminado',
                    'cantidad' => $d->cantidad,
                ])->all(),
            ]);


        $stock = Producto::where('activo', 1)
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {

                return [
                    'id' => $producto->id,
                    'nombre' => $producto->nombre,
                    'stock' => $producto->stock,
                    'estado' => $producto->stock <= 5
                        ? 'critico'
                        : ($producto->stock <= 15
                            ? 'bajo'
                            : 'bueno'),
                ];

            });


        $usuarioLogueado = $this->usuarioLogueado();


        return view('cocina.index', compact(
            'pedidos',
            'stock',
            'usuarioLogueado'
        ));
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