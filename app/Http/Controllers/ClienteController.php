<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Reporte;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ClienteController extends Controller
{
    public function index(): View
    {
        $productos = Producto::orderBy('nombre')->get()->map(fn (Producto $p) => [
            'id'          => $p->id_producto,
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

    public function misPedidos(): View
    {
        return view('cliente.mispedidos', [
            'usuarioLogueado' => $this->usuarioLogueado()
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

            Reporte::create([
                'id_usuario' => Auth::id(),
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