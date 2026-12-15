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

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Contraseña para todos los usuarios de prueba: "password"
     */
    public function run(): void
    {
        Usuario::factory()->administrador()->create([
            'nombre' => 'Admin',
            'apellido' => 'Prueba',
            'email' => 'admin@puntocafe.test',
        ]);

        Usuario::factory()->cocinero()->create([
            'nombre' => 'Cocinero',
            'apellido' => 'Prueba',
            'email' => 'cocina@puntocafe.test',
        ]);

        Usuario::factory()->recepcionista()->create([
            'nombre' => 'Recepcionista',
            'apellido' => 'Prueba',
            'email' => 'recepcion@puntocafe.test',
        ]);

        Usuario::factory()->encargado()->create([
            'nombre' => 'Encargado',
            'apellido' => 'Prueba',
            'email' => 'encargado@puntocafe.test',
        ]);

        Usuario::factory()->create([
            'nombre' => 'Cliente',
            'apellido' => 'Prueba',
            'email' => 'cliente@puntocafe.test',
            'rol' => 'CLIENTE',
        ]);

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
            Producto::updateOrCreate(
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
        for ($i = 1; $i <= 6; $i++) {
            Usuario::factory()->create([
                'rol' => $roles[$i % 3],
                'estado' => $i === 5 ? 'licencia' : 'activo',
            ]);
        }

        // --- Pedidos de ejemplo (para mostrar la paginación y el flujo) ---
        $cliente = Usuario::where('email', 'cliente@puntocafe.test')->first();
        $mesas = Mesa::pluck('id')->all();
        $listaProductos = Producto::all();
        $estados = ['pendiente', 'en_preparacion', 'disponible', 'entregado', 'cancelado'];

        for ($n = 1; $n <= 14; $n++) {
            $pedido = Pedido::create([
                'usuario_id' => $cliente->id_usuario,
                'origen' => $n % 3 === 0 ? 'recepcion' : 'cliente',
                'estado' => $estados[$n % 5],
                'total' => 0,
            ]);

            $total = 0;
            foreach ($listaProductos->random(2) as $producto) {
                $cantidad = ($n % 3) + 1;
                DetallePedido::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                ]);
                $total += $producto->precio * $cantidad;
            }

            $pedido->update(['total' => $total]);
            $pedido->forceFill(['created_at' => now()->subMinutes($n * 25)])->save();

            if ($n % 3 === 0) {
                PedidoMesa::create(['pedido_id' => $pedido->id, 'mesa_id' => $mesas[$n % count($mesas)]]);
            }
        }

        // --- Reportes de ejemplo ------------------------------------------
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
