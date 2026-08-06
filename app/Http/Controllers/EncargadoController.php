<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Reporte;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EncargadoController extends Controller
{
    public function index(): View
    {
        $reportes = Reporte::orderByDesc('created_at')->get()->map(fn (Reporte $r) => [
            'nombre'  => trim($r->nombre . ' ' . $r->apellido),
            'mensaje' => $r->mensaje,
            'estado'  => $r->estado,
            'email'   => $r->email,
        ])->all();

        $stock = Producto::orderBy('nombre')->get()->map(fn (Producto $p) => [
            'nombre'   => $p->nombre,
            'cantidad' => $p->stock,
            'nivel'    => $p->stock <= 10 ? 'critico' : ($p->stock <= 26 ? 'bajo' : 'bueno'),
        ])->all();

        $usuarioLogueado = $this->usuarioLogueado();

        return view('encargado.index', compact('reportes', 'stock', 'usuarioLogueado'));
    }

    public function menu(): View
    {
        $productos = Producto::where('activo', true)->orderBy('categoria')->orderBy('nombre')->get();

        $menu = $productos->groupBy('categoria')->map(fn ($items) => [
            'productos' => $items->map(fn (Producto $p) => [
                'id'          => $p->id,
                'nombre'      => $p->nombre,
                'descripcion' => $p->descripcion,
                'precio'      => $p->precio,
                'imagen'      => asset('assets/' . $p->imagen),
            ])->all(),
        ])->all();

        $usuarioLogueado = $this->usuarioLogueado();

        return view('encargado.menu', compact('menu', 'usuarioLogueado'));
    }

    public function storeProducto(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre'      => ['required', 'string', 'max:120'],
            'categoria'   => ['required', 'in:Dulces,Salados,Bebidas'],
            'descripcion' => ['required', 'string', 'max:255'],
            'precio'      => ['required', 'integer', 'min:0'],
        ], [
            'required' => 'Este campo es obligatorio.',
        ]);

        try {
            Producto::create($datos + ['stock' => 0, 'activo' => true, 'imagen' => 'banner.jpeg']);

            return redirect()->route('encargado.menu')
                ->with('success', 'Producto agregado al menú.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'No fue posible guardar el producto.');
        }
    }

    public function updateProducto(Request $request, $id): RedirectResponse
    {
        try {
            $producto = Producto::findOrFail($id);

            $cambios = array_filter([
                'nombre'      => $request->input('nuevo_nombre'),
                'descripcion' => $request->input('nueva_descripcion'),
                'precio'      => $request->input('nuevo_precio'),
            ], fn ($v) => $v !== null && $v !== '');

            $producto->update($cambios);

            return redirect()->route('encargado.menu')
                ->with('success', 'Menú actualizado.');
        } catch (\Exception $e) {
            return back()->with('error', 'No fue posible actualizar el producto.');
        }
    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();

        return ['nombre' => $u->nombre, 'rol' => $u->rol];
    }
}