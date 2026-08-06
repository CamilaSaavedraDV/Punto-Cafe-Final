<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\PedidoItem;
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
        $subtotal = collect($carrito)->sum(fn ($i) => $i['precio'] * $i['cantidad']);
        $totalItems = collect($carrito)->sum('cantidad');

        $mostrarConfirmado = session('pedido_confirmado', false);
        $pedidoNumero = session('pedido_numero', '');
        $pedidoItems = session('pedido_items', []);
        $pedidoTotal = session('pedido_total', 0);
        session()->forget('pedido_confirmado');

        return view('cliente.carrito', [
            'carrito' => $carrito,
            'subtotal' => $subtotal,
            'totalItems' => $totalItems,
            'mostrarConfirmado' => $mostrarConfirmado,
            'pedidoNumero' => $pedidoNumero,
            'pedidoItems' => $pedidoItems,
            'pedidoTotal' => $pedidoTotal,
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        if ($request->filled('accion')) {
            return $this->procesarAccion($request);
        }

        return $this->agregar($request);
    }

    private function agregar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre'      => ['required', 'string', 'max:150'],
            'precio'      => ['required', 'integer', 'min:0'],
            'descripcion' => ['nullable', 'string', 'max:255'],
            'imagen'      => ['nullable', 'string', 'max:255'],
        ]);

        $carrito = session('carrito', []);
        $encontrado = false;

        foreach ($carrito as &$item) {
            if ($item['nombre'] === $datos['nombre']) {
                $item['cantidad']++;
                $encontrado = true;
                break;
            }
        }
        unset($item);

        if (! $encontrado) {
            $carrito[] = [
                'nombre'      => $datos['nombre'],
                'precio'      => $datos['precio'],
                'descripcion' => $datos['descripcion'] ?? '',
                'imagen'      => $datos['imagen'] ?? '',
                'cantidad'    => 1,
            ];
        }

        session(['carrito' => $carrito]);

        return redirect()->route('cliente.index');
    }

    private function procesarAccion(Request $request): RedirectResponse
    {
        $accion = $request->input('accion');
        $idx = (int) $request->input('idx', -1);
        $carrito = session('carrito', []);

        if ($accion === 'sumar' && isset($carrito[$idx])) {
            $carrito[$idx]['cantidad']++;
        }

        if ($accion === 'restar' && isset($carrito[$idx])) {
            $carrito[$idx]['cantidad']--;
            if ($carrito[$idx]['cantidad'] <= 0) {
                array_splice($carrito, $idx, 1);
            }
        }

        if ($accion === 'eliminar' && isset($carrito[$idx])) {
            array_splice($carrito, $idx, 1);
        }

        session(['carrito' => array_values($carrito)]);

        return redirect()->route('cliente.carrito');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('cliente.carrito')
                ->with('error', 'Tu carrito está vacío.');
        }

        $total = collect($carrito)->sum(fn ($i) => $i['precio'] * $i['cantidad']);

        $pedido = DB::transaction(function () use ($carrito, $total) {
            $pedido = Pedido::create([
                'user_id' => Auth::id(),
                'origen'  => 'cliente',
                'estado'  => 'pendiente',
                'total'   => $total,
            ]);

            foreach ($carrito as $item) {
                $producto = Producto::firstWhere('nombre', $item['nombre']);

                PedidoItem::create([
                    'pedido_id'       => $pedido->id,
                    'producto_id'     => $producto?->id ?? Producto::first()?->id,
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                ]);
            }

            return $pedido;
        });

        session([
            'pedido_confirmado' => true,
            'pedido_numero'     => $pedido->id,
            'pedido_items'      => $carrito,
            'pedido_total'      => $total,
            'carrito'           => [],
        ]);

        return redirect()->route('cliente.carrito')
            ->with('success', '¡Pedido confirmado!');
    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();

        return ['nombre' => $u->nombre, 'rol' => $u->rol];
    }
}