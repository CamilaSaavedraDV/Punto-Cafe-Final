<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CarritoController extends Controller
{
    public function index(): View
    {
        $carrito = session('carrito', []);

        $subtotal = collect($carrito)
            ->sum(fn ($item) => $item['precio'] * $item['cantidad']);

        $totalItems = collect($carrito)
            ->sum('cantidad');

        return view('cliente.carrito', [
            'carrito' => $carrito,
            'subtotal' => $subtotal,
            'totalItems' => $totalItems,
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function agregar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => [
                'required',
                'exists:productos,id',
            ],
        ]);

        $producto = Producto::where('activo', 1)
            ->where('stock', '>', 0)
            ->findOrFail($datos['producto_id']);
        $carrito = session('carrito', []);

        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id]['cantidad']++;
        } else {
            $carrito[$producto->id] = [
                'producto_id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'imagen' => $producto->imagen,
                'cantidad' => 1,
            ];
        }

        session(['carrito' => $carrito]);

        return redirect()
            ->route('cliente.index')
            ->with('success', 'Producto agregado al carrito.');
    }

    public function actualizar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'integer'],
            'accion' => ['required', 'in:sumar,restar,eliminar'],
        ]);

        $id = $datos['producto_id'];
        $carrito = session('carrito', []);

        if (! isset($carrito[$id])) {
            return back();
        }

        switch ($datos['accion']) {
            case 'sumar':
                $carrito[$id]['cantidad']++;
                break;

            case 'restar':
                $carrito[$id]['cantidad']--;

                if ($carrito[$id]['cantidad'] <= 0) {
                    unset($carrito[$id]);
                }

                break;

            case 'eliminar':
                unset($carrito[$id]);
                break;
        }

        session(['carrito' => $carrito]);

        return back();
    }

    public function checkout(): RedirectResponse
    {
        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return redirect()
                ->route('cliente.carrito')
                ->with('error', 'El carrito está vacío.');
        }

        try {
            DB::transaction(function () use ($carrito) {
                $lineas = [];
                $total = 0;

                foreach ($carrito as $item) {
                    $producto = Producto::lockForUpdate()->find($item['producto_id']);
                    $cantidad = (int) $item['cantidad'];

                    if (! $producto || ! $producto->activo || $cantidad < 1) {
                        throw new \RuntimeException('Uno de los productos ya no está disponible.');
                    }

                    if ($producto->stock < $cantidad) {
                        throw new \RuntimeException("No hay stock suficiente de {$producto->nombre}.");
                    }

                    $lineas[] = [$producto, $cantidad];
                    $total += $producto->precio * $cantidad;
                }

                $pedido = Pedido::create([
                    'usuario_id' => Auth::id(),
                    'origen' => 'cliente',
                    'estado' => 'pendiente',
                    'total' => $total,
                ]);

                foreach ($lineas as [$producto, $cantidad]) {
                    DetallePedido::create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad' => $cantidad,
                        'precio_unitario' => $producto->precio,
                    ]);

                    $producto->decrement('stock', $cantidad);
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('cliente.carrito')
                ->with('error', $e->getMessage());
        }

        session()->forget('carrito');

        return redirect()
            ->route('cliente.mispedidos')
            ->with('success', 'Pedido realizado correctamente.');
    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();

        return [
            'nombre' => $u->nombre,
            'rol' => $u->rol,
        ];
    }
}
