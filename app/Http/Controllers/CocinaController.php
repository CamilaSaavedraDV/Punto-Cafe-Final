<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CocinaController extends Controller
{
    public function index(Request $request): View
    {
        $estadosVisibles = ['pendiente', 'en_preparacion', 'disponible', 'cancelado'];
        $filtro = $request->query('estado');
        if (! in_array($filtro, $estadosVisibles, true)) {
            $filtro = null;
        }

        $pedidosQuery = Pedido::with(['detalles.producto', 'pedidoMesa.mesa'])
            ->when(
                $filtro,
                fn ($query) => $query->where('estado', $filtro),
                fn ($query) => $query->whereIn('estado', ['pendiente', 'en_preparacion', 'disponible'])
            )
            ->orderBy('created_at', 'asc')
            ->paginate(6)
            ->withQueryString();

        $pedidos = $pedidosQuery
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

        $resumen = Pedido::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');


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
            'resumen',
            'filtro',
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
