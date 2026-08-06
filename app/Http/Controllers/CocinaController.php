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
        $pedidos = Pedido::with(['detalles.producto'])
            ->whereIn('estado', [
                'PENDIENTE',
                'EN_PREPARACION',
                'LISTO'
            ])
            ->orderBy('fecha', 'asc')
            ->get();


        $stock = Producto::where('activo', 1)
            ->orderBy('nombre')
            ->get()
            ->map(function ($producto) {

                return [
                    'id' => $producto->id_producto,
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