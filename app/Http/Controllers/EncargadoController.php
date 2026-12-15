<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Reporte;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EncargadoController extends Controller
{

    public function index(): View
    {
        $reportes = Reporte::orderByDesc('id')
            ->paginate(5, ['*'], 'reportes_page')
            ->withQueryString();


        $stock = Producto::orderBy('nombre')
            ->paginate(5, ['*'], 'stock_page')
            ->through(function ($producto) {

                return [
                    'nombre' => $producto->nombre,
                    'stock' => $producto->stock,
                    'nivel' => $producto->stock <= 5
                        ? 'critico'
                        : ($producto->stock <= 15
                            ? 'bajo'
                            : 'bueno'),
                ];

            });


        return view('encargado.index', [
            'reportes' => $reportes,
            'stock' => $stock,
            'usuarioLogueado' => $this->usuarioLogueado()
        ]);
    }



    public function menu(): View
    {

        $productos = Producto::with('categoria')
            ->orderBy('categoria_id')
            ->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();


        $menu = $productos->getCollection()->groupBy(function ($producto) {

            return $producto->categoria->nombre ?? 'Sin categoría';

        });


        return view('encargado.menu', [
            'menu' => $menu,
            'productos' => Producto::orderBy('nombre')->get(),
            'paginadorProductos' => $productos,
            'categorias' => Categoria::all(),
            'usuarioLogueado' => $this->usuarioLogueado()
        ]);
    }



    public function storeProducto(Request $request): RedirectResponse
    {

        $datos = $request->validate([

            'categoria_id' => [
                'required',
                'exists:categorias,id'
            ],

            'nombre' => [
                'required',
                'string',
                'max:100'
            ],

            'descripcion' => [
                'required',
                'string',
                'max:255'
            ],

            'precio' => [
                'required',
                'numeric',
                'min:0'
            ],

            'stock' => [
                'required',
                'integer',
                'min:0'
            ],

            'imagen' => [
                'nullable',
                'string',
                'max:255'
            ]

        ]);


        Producto::create([

            'categoria_id' => $datos['categoria_id'],
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'imagen' => $datos['imagen'] ?? 'medialuna.jpg',
            'stock' => $datos['stock'],
            'activo' => 1

        ]);


        return redirect()
            ->route('encargado.menu')
            ->with('success','Producto agregado correctamente.');
    }




    public function updateProducto(Request $request, $id): RedirectResponse
    {

        $producto = Producto::findOrFail($id);


        $datos = $request->validate([

            'nombre' => [
                'nullable',
                'string',
                'max:100'
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:255'
            ],

            'precio' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'stock' => [
                'nullable',
                'integer',
                'min:0'
            ],

            'activo' => [
                'nullable',
                'boolean'
            ]

        ]);


        $producto->update(array_filter($datos, fn ($valor) => $valor !== null));


        return redirect()
            ->route('encargado.menu')
            ->with('success','Producto actualizado.');
    }

    public function destroyProducto(int $id): RedirectResponse
    {
        $producto = Producto::findOrFail($id);
        $producto->update(['activo' => false]);

        return redirect()
            ->route('encargado.menu')
            ->with('success', 'Producto retirado del menú.');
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
