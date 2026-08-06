<?php

namespace App\Http\Controllers;

use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Producto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecepcionController extends Controller
{
    private array $etiquetas = [
        'pendiente'      => 'Pendiente',
        'en_preparacion' => 'En preparación',
        'disponible'     => 'Disponible',
        'entregado'      => 'Entregado',
        'cancelado'      => 'Cancelado',
    ];

    public function index(): View
    {
        $pedidosDb = Pedido::with(['items.producto', 'mesa'])
            ->orderByDesc('created_at')
            ->limit(30)
            ->get();

        $pedidos = $pedidosDb->map(fn (Pedido $p) => [
            'id'     => $p->id,
            'mesa'   => $p->mesa ? "Mesa {$p->mesa->numero}" : 'Sin mesa',
            'tiempo' => 'Hace ' . $p->created_at->diffForHumans(null, true),
            'estado' => $this->etiquetas[$p->estado] ?? 'Pendiente',
            'items'  => $p->items->map(
                fn ($i) => ($i->producto->nombre ?? 'Producto') . ' x' . $i->cantidad
            )->all(),
            'total'  => '$' . number_format($p->total, 0, ',', '.'),
        ])->all();

        $mesas = Mesa::orderBy('numero')->get()->map(fn (Mesa $m) => [
            'numero' => $m->numero,
            'estado' => $m->estado,
            'pedido' => optional($m->pedidoActivo)->id ? '#' . $m->pedidoActivo->id : null,
        ])->all();

        $usuarioLogueado = $this->usuarioLogueado();

        return view('recepcion.index', compact('pedidos', 'mesas', 'usuarioLogueado'));
    }

    public function createPedido(): View
    {
        $carritoSesion = session('recepcion_carrito', []);

        $productos = Producto::where('activo', true)->orderBy('nombre')->get()->map(fn (Producto $p) => [
            'id'          => $p->id,
            'nombre'      => $p->nombre,
            'descripcion' => $p->descripcion,
            'precio'      => $p->precio,
            'imagen'      => asset('assets/' . $p->imagen),
            'cantidad'    => $carritoSesion[$p->id] ?? 0,
        ])->all();

        $orden = collect($productos)->filter(fn ($p) => $p['cantidad'] > 0)->values()->all();
        $subtotal = collect($orden)->sum(fn ($p) => $p['precio'] * $p['cantidad']);
        $usuarioLogueado = $this->usuarioLogueado();

        return view('recepcion.create', compact('productos', 'orden', 'subtotal', 'usuarioLogueado'));
    }

    public function sumarItem(Request $request): RedirectResponse
    {
        return $this->ajustarCarrito($request, 1);
    }

    public function restarItem(Request $request): RedirectResponse
    {
        return $this->ajustarCarrito($request, -1);
    }

    public function eliminarItem(Request $request): RedirectResponse
    {
        $id = (int) $request->input('producto_id');
        $carrito = session('recepcion_carrito', []);
        unset($carrito[$id]);
        session(['recepcion_carrito' => $carrito]);

        return redirect()->route('recepcion.pedidos.create');
    }

    private function ajustarCarrito(Request $request, int $delta): RedirectResponse
    {
        $id = (int) $request->input('producto_id');
        $carrito = session('recepcion_carrito', []);
        $carrito[$id] = max(0, ($carrito[$id] ?? 0) + $delta);

        if ($carrito[$id] === 0) {
            unset($carrito[$id]);
        }

        session(['recepcion_carrito' => $carrito]);

        return redirect()->route('recepcion.pedidos.create');
    }

    public function storePedido(Request $request): RedirectResponse
    {
        $carrito = session('recepcion_carrito', []);

        if (empty($carrito)) {
            return back()->with('error', 'Agregá al menos un producto a la orden.');
        }

        $datos = $request->validate([
            'observaciones' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($carrito, $datos) {
                $productos = Producto::whereIn('id', array_keys($carrito))->get()->keyBy('id');
                $total = 0;

                $pedido = Pedido::create([
                    'origen'        => 'recepcion',
                    'estado'        => 'pendiente',
                    'observaciones' => $datos['observaciones'] ?? null,
                    'total'         => 0,
                ]);

                foreach ($carrito as $productoId => $cantidad) {
                    $producto = $productos[$productoId] ?? null;
                    if (! $producto) {
                        continue;
                    }

                    PedidoItem::create([
                        'pedido_id'       => $pedido->id,
                        'producto_id'     => $producto->id,
                        'cantidad'        => $cantidad,
                        'precio_unitario' => $producto->precio,
                    ]);

                    $total += $producto->precio * $cantidad;
                }

                $pedido->update(['total' => $total]);
            });

            session()->forget('recepcion_carrito');

            return redirect()->route('recepcion.index')
                ->with('success', 'Pedido registrado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Ocurrió un error al crear el pedido.');
        }
    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();

        return ['nombre' => $u->nombre, 'rol' => $u->rol];
    }
}