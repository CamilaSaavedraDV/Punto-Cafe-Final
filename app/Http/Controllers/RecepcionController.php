<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\PedidoMesa;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecepcionController extends Controller
{
    private const SESSION_KEY = 'recepcion_carrito';

    public function index(): View
    {
        $pedidos = Pedido::with(['detalles.producto', 'usuario', 'pedidoMesa.mesa'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('recepcion.index', [
            'pedidos' => $pedidos,
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function createPedido(): View
    {
        $productos = Producto::where('activo', 1)
            ->orderBy('nombre')
            ->get();

        $carrito = session(self::SESSION_KEY, []);

        $total = collect($carrito)
            ->sum(fn ($item) => $item['precio'] * $item['cantidad']);

        return view('recepcion.create', [
            'productos' => $productos,
            'carrito' => $carrito,
            'total' => $total,
            'mesas' => Mesa::orderBy('numero')->get(),
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function sumarItem(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'exists:productos,id'],
        ]);

        $producto = Producto::where('activo', 1)->findOrFail($datos['producto_id']);
        $carrito = session(self::SESSION_KEY, []);

        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id]['cantidad']++;
        } else {
            $carrito[$producto->id] = [
                'producto_id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => $producto->precio,
                'cantidad' => 1,
            ];
        }

        session([self::SESSION_KEY => $carrito]);

        return back();
    }

    public function restarItem(Request $request): RedirectResponse
    {
        $id = $request->validate(['producto_id' => ['required', 'integer']])['producto_id'];
        $carrito = session(self::SESSION_KEY, []);

        if (isset($carrito[$id])) {
            $carrito[$id]['cantidad']--;

            if ($carrito[$id]['cantidad'] <= 0) {
                unset($carrito[$id]);
            }
        }

        session([self::SESSION_KEY => $carrito]);

        return back();
    }

    public function eliminarItem(Request $request): RedirectResponse
    {
        $id = $request->validate(['producto_id' => ['required', 'integer']])['producto_id'];
        $carrito = session(self::SESSION_KEY, []);

        unset($carrito[$id]);

        session([self::SESSION_KEY => $carrito]);

        return back();
    }

    public function storePedido(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'mesa_id' => ['nullable', 'integer', 'exists:mesas,id'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ], [
            'exists' => 'La mesa seleccionada no existe.',
            'max' => 'Máximo 255 caracteres.',
        ]);

        $carrito = session(self::SESSION_KEY, []);

        if (empty($carrito)) {
            return back()->with('error', 'Agregá al menos un producto al pedido.');
        }

        try {
            DB::transaction(function () use ($carrito, $datos) {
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
                    'origen' => 'recepcion',
                    'estado' => 'pendiente',
                    'observaciones' => $datos['observaciones'] ?? null,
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

                if (! empty($datos['mesa_id'])) {
                    $mesa = Mesa::lockForUpdate()->find($datos['mesa_id']);

                    if (! $mesa || $mesa->estado !== 'libre') {
                        throw new \RuntimeException('La mesa seleccionada ya no está disponible.');
                    }

                    PedidoMesa::create([
                        'pedido_id' => $pedido->id,
                        'mesa_id' => $datos['mesa_id'],
                    ]);

                    $mesa->update(['estado' => 'ocupada']);
                }
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        session()->forget(self::SESSION_KEY);

        return redirect()
            ->route('recepcion.index')
            ->with('success', 'Pedido creado correctamente.');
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
