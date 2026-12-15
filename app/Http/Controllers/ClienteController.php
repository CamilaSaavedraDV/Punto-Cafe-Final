<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Reporte;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(): View
    {
        $productos = Producto::where('activo', 1)->orderBy('nombre')->get()->map(fn (Producto $p) => [
            'id'          => $p->id,
            'nombre'      => $p->nombre,
            'descripcion' => $p->descripcion,
            'precio'      => $p->precio,
            'imagen'      => asset('assets/' . $p->imagen),
        ])->all();


        $categorias = Categoria::orderBy('nombre')
            ->pluck('nombre')
            ->all();


        $totalItems = collect(session('carrito', []))
            ->sum('cantidad');


        return view('cliente.index', [
            'productos'       => $productos,
            'categorias'      => $categorias,
            'totalItems'      => $totalItems,
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function misPedidos(Request $request): View
    {
        $estados = ['pendiente', 'en_preparacion', 'disponible', 'entregado', 'cancelado'];

        $filtro = $request->query('estado');
        if (! in_array($filtro, $estados, true)) {
            $filtro = null;
        }

        $base = Pedido::where('usuario_id', Auth::id());

        $conteos = (clone $base)
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $pedidos = (clone $base)
            ->with('detalles.producto')
            ->when($filtro, fn ($q) => $q->where('estado', $filtro))
            ->orderByDesc('created_at')
            ->paginate(5)
            ->withQueryString();

        return view('cliente.mispedidos', [
            'pedidos' => $pedidos,
            'conteos' => $conteos,
            'totalPedidos' => $conteos->sum(),
            'filtro' => $filtro,
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function showReportes(): View
    {
        return view('cliente.reportes', [
            'usuarioLogueado' => $this->usuarioLogueado()
        ]);
    }

    public function storeReporte(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'mensaje' => [
                'required',
                'string',
                'max:1000'
            ],
        ], [
            'required' => 'Este campo es obligatorio.',
        ]);

        try {

            $u = Auth::user();

            Reporte::create([
                'usuario_id' => $u->id_usuario,
                'nombre'     => $u->nombre,
                'apellido'   => $u->apellido,
                'email'      => $u->email,
                'mensaje'    => $datos['mensaje'],
                'estado'     => 'pendiente',
            ]);

            return back()
                ->with('success', 'Gracias, tu reporte fue enviado.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', 'No fue posible enviar el reporte.');
        }
    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();


        return [
            'nombre' => $u->nombre,
            'rol'    => $u->rol
        ];
    }
}