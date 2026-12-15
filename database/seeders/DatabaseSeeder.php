<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\DetallePedido;
use App\Models\Mesa;
use App\Models\Pedido;
use App\Models\PedidoMesa;
use App\Models\Producto;
use App\Models\Reporte;
use App\Models\Usuario;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Contraseña para todos los usuarios de prueba: "password"
     */
    public function run(): void
    {
        foreach ([
            ['Admin', 'admin@puntocafe.test', 'ADMINISTRADOR'],
            ['Cocinero', 'cocina@puntocafe.test', 'COCINERO'],
            ['Recepcionista', 'recepcion@puntocafe.test', 'RECEPCIONISTA'],
            ['Encargado', 'encargado@puntocafe.test', 'ENCARGADO'],
            ['Cliente', 'cliente@puntocafe.test', 'CLIENTE'],
        ] as [$nombre, $email, $rol]) {
            Usuario::firstOrCreate(
                ['email' => $email],
                [
                    'nombre' => $nombre,
                    'apellido' => 'Prueba',
                    'password' => Hash::make('password'),
                    'rol' => $rol,
                    'estado' => 'activo',
                    'fecha_registro' => now(),
                ]
            );
        }

        // --- Categorías ---------------------------------------------------
        $categorias = collect(['Dulces', 'Salados', 'Bebidas'])
            ->mapWithKeys(fn ($nombre) => [
                $nombre => Categoria::firstOrCreate(['nombre' => $nombre])->id,
            ]);

        // --- Productos ------------------------------------------------------
        $productos = [
            ['nombre' => 'Medialuna', 'categoria' => 'Dulces', 'descripcion' => 'Medialuna dulce de manteca.', 'precio' => 2000, 'imagen' => 'medialuna.jpg', 'stock' => 40],
            ['nombre' => 'Porción de torta', 'categoria' => 'Dulces', 'descripcion' => 'A elegir entre Matilda/Red Velvet/Carrot Cake.', 'precio' => 11000, 'imagen' => 'torta.jpg', 'stock' => 12],
            ['nombre' => 'Avocado toast', 'categoria' => 'Salados', 'descripcion' => 'Tostada con palta, huevo y pimienta.', 'precio' => 9000, 'imagen' => 'avocado.jpg', 'stock' => 15],
            ['nombre' => 'Ensalada César', 'categoria' => 'Salados', 'descripcion' => 'Lechuga, crutones, parmesano y aderezo césar.', 'precio' => 9000, 'imagen' => 'cesar.jpg', 'stock' => 4],
            ['nombre' => 'Latte', 'categoria' => 'Bebidas', 'descripcion' => 'Puede ser pedido frío o caliente.', 'precio' => 5000, 'imagen' => 'latte.jpg', 'stock' => 50],
            ['nombre' => 'Matcha latte', 'categoria' => 'Bebidas', 'descripcion' => 'Puede ser pedido frío o caliente.', 'precio' => 5000, 'imagen' => 'matcha.webp', 'stock' => 3],
        ];

        foreach ($productos as $p) {
            Producto::firstOrCreate(
                ['nombre' => $p['nombre']],
                [
                    'categoria_id' => $categorias[$p['categoria']],
                    'descripcion'  => $p['descripcion'],
                    'precio'       => $p['precio'],
                    'imagen'       => $p['imagen'],
                    'stock'        => $p['stock'],
                    'activo'       => true,
                ]
            );
        }

        // --- Mesas ---------------------------------------------------------
        for ($i = 1; $i <= 10; $i++) {
            Mesa::firstOrCreate(
                ['numero' => $i],
                ['estado' => $i <= 3 ? 'ocupada' : ($i === 4 ? 'reservada' : 'libre')]
            );
        }

        // --- Empleados extra (para mostrar la paginación) -----------------
        $roles = ['COCINERO', 'RECEPCIONISTA', 'ENCARGADO'];
        for ($i = 1; $i <= 8; $i++) {
            Usuario::firstOrCreate(
                ['email' => "empleado{$i}@puntocafe.test"],
                [
                    'nombre' => "Empleado {$i}",
                    'apellido' => 'Demo',
                    'password' => Hash::make('password'),
                    'telefono' => '1100000000',
                    'rol' => $roles[$i % 3],
                    'estado' => $i === 5 ? 'licencia' : 'activo',
                    'fecha_registro' => now(),
                ]
            );
        }

        // --- Pedidos de ejemplo (para mostrar la paginación y el flujo) ---
        $cliente = Usuario::where('email', 'cliente@puntocafe.test')->first();
        $mesas = Mesa::pluck('id')->all();
        $estados = ['pendiente', 'en_preparacion', 'disponible', 'entregado', 'cancelado'];

        if (! $cliente->pedidos()->exists()) {
            for ($n = 1; $n <= 14; $n++) {
                $estado = $estados[$n % count($estados)];
                $pedido = Pedido::create([
                    'usuario_id' => $cliente->id_usuario,
                    'origen' => $n % 3 === 0 ? 'recepcion' : 'cliente',
                    'estado' => $estado,
                    'total' => 0,
                ]);

                $total = 0;
                $productosDelPedido = Producto::where('activo', true)
                    ->where('stock', '>', 0)
                    ->inRandomOrder()
                    ->take(2)
                    ->get();

                foreach ($productosDelPedido as $producto) {
                    DetallePedido::create([
                        'pedido_id' => $pedido->id,
                        'producto_id' => $producto->id,
                        'cantidad' => 1,
                        'precio_unitario' => $producto->precio,
                    ]);
                    $total += $producto->precio;

                    if ($estado !== 'cancelado') {
                        $producto->decrement('stock');
                    }
                }

                $pedido->update(['total' => $total]);
                $pedido->forceFill(['created_at' => now()->subMinutes($n * 25)])->save();

                if ($n % 3 === 0) {
                    $mesaId = $mesas[$n % count($mesas)];
                    PedidoMesa::create(['pedido_id' => $pedido->id, 'mesa_id' => $mesaId]);

                    if (! in_array($estado, ['entregado', 'cancelado'], true)) {
                        Mesa::whereKey($mesaId)->update(['estado' => 'ocupada']);
                    }
                }
            }
        }

        // --- Reportes de ejemplo ------------------------------------------
        if (! $cliente->reportes()->exists()) {
            foreach ([
                'La medialuna llegó fría, ¿pueden revisarlo?',
                'Excelente atención, gracias.',
                'Faltó el aderezo en la ensalada César.',
                'El matcha latte estaba muy dulce.',
                'No pude pagar con la tarjeta Visa.',
                'Muy rico el avocado toast.',
            ] as $i => $mensaje) {
                Reporte::create([
                    'usuario_id' => $cliente->id_usuario,
                    'nombre' => $cliente->nombre,
                    'apellido' => $cliente->apellido,
                    'email' => $cliente->email,
                    'mensaje' => $mensaje,
                    'estado' => $i % 2 === 0 ? 'pendiente' : 'atendido',
                ]);
            }
        }
    }
}
