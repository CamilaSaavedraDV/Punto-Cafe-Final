<nav>
    <a>
        <!-- Icono marca -->
        <span>PUNTO CAFÉ</span>
    </a>


    <div>
        <a href="{{ route('cliente.index') }}">Productos</a>
        <a href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
        <a href="{{ route('cliente.reportes') }}">Reportes</a>
    </div>

    <div>

        <span>
            <!-- Icono estado -->
            Abierto ahora
        </span>


        <a href="{{ route('cliente.carrito') }}">

            <!-- Icono carrito -->

            @if (($totalItems ?? 0) > 0)
                <span>{{ $totalItems }}</span>
            @endif

        </a>

        <div>
            <!-- Icono usuario -->

            <span> Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>   
            <span>{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>

            <!-- Icono desplegable -->
        </div>
    </div>
</nav>

<main>
    <aside>
        <div>
            <h1>Categorías</h1>

            <ul>
                @foreach ($categorias as $cat)

                    <li>
                        <!-- Icono categoría -->
                        {{ $cat }}
                    </li>
                @endforeach
            </ul>

        </div>


        <div>
            <h2>Rango de precio</h2>
            <span>$0 - $15.000</span>

            <input 
                type="range"
                min="0"
                max="15000"
                value="15000"
            >

        </div>

        <div>
            <!-- Icono promoción -->

            <h3>
                ¡Invitá a tus amigos!
            </h3>

            <p>Compartí <strong>PUNTO CAFÉ</strong> y ganaté descuentos exclusivos.</p>

            <button>Invitar ahora</button>

        </div>

        <div>

            <h2>
                <!-- Icono reloj -->

                Horario del local

            </h2>

            <span>Lunes a Domingos</span>
            <span>09:00 - 18:00</span>


            <p>No se pueden realizar pedidos fuera del horario de atención.</p>
        </div>

    </aside>

    <section>

        <div>
            <div>
                <!-- Icono búsqueda -->

                <input 
                    type="text"
                    placeholder="Buscar productos..."
                >
            </div>

            <div>

                <button>Nuevo</button>

                <button>Precio mayor</button>

                <button>Precio menor</button>

                <button>Rating</button>

            </div>

        </div>

        <div>


            <button onclick="scrollCarrusel(-1)">&#8249;</button>

            <div id="carrusel">

                @foreach ($productos ?? [] as $p)
                    <div>
                        <img src="{{ $p['imagen'] }}" alt="{{ $p['nombre'] }}">
                        <h3>{{ $p['nombre'] }}</h3>
                        <span>${{ number_format($p['precio'], 0, ',', '.') }}</span>

                        <form method="POST" action="{{ route('cliente.carrito.update') }}">
                            @csrf

                            <input type="hidden" name="nombre" value="{{ $p['nombre'] }}">
                            <input type="hidden" name="precio" value="{{ $p['precio'] }}">
                            <input type="hidden" name="descripcion" value="{{ $p['descripcion'] }}">
                            <input type="hidden" name="imagen" value="{{ $p['imagen'] }}">

                            <button type="submit">Agregar <!-- Icono agregar --></button>
                        </form>
                    </div>
                @endforeach

            </div>

            <button onclick="scrollCarrusel(1)">&#8250;</button>

        </div>

        <div>
            <img src="../assets/banner.jpeg" alt="Promo Mayo">
        </div>

        <div>
            <div>
                <!-- Icono delivery -->
                <h3>Delivery rápido</h3>
                <p>Recibí tu pedido en 30 - 45 min</p>

            </div>

            <div>
                <!-- Icono retiro -->
                <h3>Para llevar</h3>
                <p>Retirá tu pedido sin filas</p>

            </div>

            <div>
                <!-- Icono pago -->
                <h3>Pago seguro </h3>
                <p>Múltiples métodos de pago</p>

            </div>

            <div>
                <!-- Icono calidad -->
                <h3>Productos frescos</h3>
                <p>Ingredientes de calidad todos los días</p>

            </div>

        </div>
    </section>
</main>


<script>

function scrollCarrusel(dir) {

    const c = document.getElementById('carrusel');

    c.scrollBy({
        left: dir * 200,
        behavior: 'smooth'
    });

}

</script>
