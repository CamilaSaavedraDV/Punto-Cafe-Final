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
                    'id' => $producto->id,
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
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ]

        ], [
            'imagen.image' => 'El archivo tiene que ser una imagen.',
            'imagen.mimes' => 'Formatos permitidos: jpg, png o webp.',
            'imagen.max' => 'La imagen no puede pesar más de 2 MB.',
        ]);

        // Si se sube una foto se guarda en public/assets con nombre único.
        $nombreImagen = 'medialuna.jpg';

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreImagen = uniqid('prod_', true) . '.' . $archivo->extension();
            $archivo->move(public_path('assets'), $nombreImagen);
        }


        Producto::create([

            'categoria_id' => $datos['categoria_id'],
            'nombre' => $datos['nombre'],
            'descripcion' => $datos['descripcion'],
            'precio' => $datos['precio'],
            'imagen' => $nombreImagen,
            'stock' => $datos['stock'],
            'activo' => 1

        ]);


        return redirect()
            ->route('encargado.menu')
            ->with('success','Producto agregado correctamente.');
    }




    public function atenderReporte($id): RedirectResponse
    {
        abort_unless(ctype_digit((string) $id), 404);

        $reporte = Reporte::findOrFail($id);
        $reporte->update(['estado' => 'atendido']);

        return back()->with('success', 'Reporte marcado como atendido.');
    }

    public function updateProducto(Request $request, $id): RedirectResponse
    {
        abort_unless(ctype_digit((string) $id), 404);

        $producto = Producto::findOrFail($id);

        $datos = $request->validate([
            'categoria_id' => ['sometimes', 'nullable', 'integer', 'exists:categorias,id'],
            'nombre' => ['sometimes', 'required', 'string', 'max:100'],
            'descripcion' => ['sometimes', 'nullable', 'string', 'max:255'],
            'precio' => ['sometimes', 'required', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'required', 'integer', 'min:0'],
            'activo' => ['sometimes', 'nullable', 'boolean'],
            'imagen' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'categoria_id.exists' => 'La categoría seleccionada no existe.',
            'imagen.image' => 'El archivo tiene que ser una imagen.',
            'imagen.mimes' => 'Formatos permitidos: jpg, png o webp.',
            'imagen.max' => 'La imagen no puede pesar más de 2 MB.',
        ]);

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreImagen = uniqid('prod_', true) . '.' . $archivo->extension();
            $archivo->move(public_path('assets'), $nombreImagen);
            $datos['imagen'] = $nombreImagen;
        }

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $nombreImagen;
        }

        // Un campo vacío no debe borrar el valor actual del producto.
        $datos = array_filter($datos, fn ($valor) => $valor !== null);
        $producto->update($datos);

        $actualizacionRapidaDeStock = $request->input('_return_to') === 'stock';

        return redirect()
            ->to($actualizacionRapidaDeStock
                ? route('encargado.index') . '#stock-general'
                : route('encargado.menu'))
            ->with('success', $actualizacionRapidaDeStock
                ? 'Stock actualizado correctamente.'
                : 'Producto actualizado correctamente.');
    }

    public function destroyProducto(int $id): RedirectResponse
    {
        $producto = Producto::findOrFail($id);

        if ($producto->detalles()->exists()) {
            $producto->update(['activo' => false]);
            $mensaje = 'El producto tiene pedidos asociados. Se retiró del menú para conservar el historial.';
        } else {
            $producto->delete();
            $mensaje = 'Producto eliminado definitivamente.';
        }

        return redirect()
            ->route('encargado.menu')
            ->with('success', $mensaje);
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

