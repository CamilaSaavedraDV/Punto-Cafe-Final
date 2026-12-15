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
            ->get();


        $stock = Producto::orderBy('nombre')
            ->get()
            ->map(function ($producto) {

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
            ->get();


        $menu = $productos->groupBy(function ($producto) {

            return $producto->categoria->nombre ?? 'Sin categoría';

        });


        return view('encargado.menu', [
            'menu' => $menu,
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
                'max:50'
            ],

            'descripcion' => [
                'required',
                'string',
                'max:50'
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
                'string'
            ]

        ]);


        Producto::create([

            'categoria_id' => $datos['categoria_id'],
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'imagen' => $datos['imagen'] ?? 'default.jpg',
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
                'max:50'
            ],

            'descripcion' => [
                'nullable',
                'string',
                'max:50'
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


        $producto->update($datos);


        return redirect()
            ->route('encargado.menu')
            ->with('success','Producto actualizado.');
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