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
        $pedidosDb = Pedido::with(['items.producto', 'mesa'])
            ->whereIn('estado', ['pendiente', 'en_preparacion', 'disponible', 'cancelado'])
            ->orderByDesc('created_at')
            ->get();

        $pedidos = $pedidosDb->map(fn (Pedido $p) => [
            'id'          => $p->id,
            'mesa'        => $p->mesa->numero ?? '-',
            'creado_hace' => $p->created_at->diffForHumans(null, true),
            'estado'      => $p->estado,
            'items'       => $p->items->map(fn ($i) => [
                'nombre'   => $i->producto->nombre ?? 'Producto',
                'cantidad' => $i->cantidad,
            ])->all(),
        ])->all();

        $resumen = [
            'pendiente'      => Pedido::where('estado', 'pendiente')->count(),
            'en_preparacion' => Pedido::where('estado', 'en_preparacion')->count(),
            'disponible'     => Pedido::where('estado', 'disponible')->count(),
            'cancelado'      => Pedido::where('estado', 'cancelado')->count(),
        ];

        $stock = Producto::orderBy('nombre')->get()->map(fn (Producto $p) => [
            'nombre' => $p->nombre,
            'stock'  => $p->stock,
        ])->all();

        $usuarioLogueado = $this->usuarioLogueado();

        return view('cocina.index', compact('pedidos', 'resumen', 'stock', 'usuarioLogueado'));
    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();

        return ['nombre' => $u->nombre, 'rol' => $u->rol];
    }
}