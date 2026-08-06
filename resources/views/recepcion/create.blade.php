<nav>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('recepcion.index') }}">Pedidos</a>
        <a href="{{ route('recepcion.index') }}">Mesas</a>
    </div>

    <div>
        <div>
            <span><i class="fa-solid fa-circle text-success"></i></span>
            <span>Abierto ahora</span>
        </div>

        <div>

            <div><i class="fa-solid fa-circle-user fa-lg"></i></div>
            <div>
                <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Recepcionista' }}</span>
                <span>{{ $usuarioLogueado['rol'] ?? 'RECEPCIONISTA' }}</span>
            </div>

        </div>
    </div>
</nav>

<main>

    <header>

        <span><i class="fa-solid fa-cart-plus fa-2xl"></i></span>

        <div>

            <h1>Nuevo pedido</h1>
            <p>Creá pedidos y despachalos automáticamente a cocina.</p>

        </div>

    </header>

    <section>
        <section>
            <header>

                <h2> <i class="fa-solid fa-utensils"></i> Productos</h2>

                <div>
                    <span><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input
                        type="text"
                        placeholder="Buscar productos..."
                    >
                </div>

            </header>

            <div>

               @forelse ($productos ?? [] as $producto)
                    <article>
                        <img src="{{ $producto['imagen'] }}" alt="{{ $producto['nombre'] }}">

                        <div>
                            <h3>{{ $producto['nombre'] }}</h3>
                            <p>{{ $producto['descripcion'] }}</p>
                            <span>${{ number_format($producto['precio'], 0, ',', '.') }}</span>
                        </div>

                        <div>
                            <form method="POST" action="{{ route('recepcion.carrito.restar') style="display:inline">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $producto['id'] ?? '' }}">
                                <button type="submit"><i class="fa-solid fa-minus"></i></button>
                            </form>

                            <span>{{ $producto['cantidad'] }}</span>

                            <form method="POST" action="{{ route('recepcion.carrito.sumar') }}" style="display:inline">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $producto['id'] ?? '' }}">
                                <button type="submit"><i class="fa-solid fa-plus"></i></button>
                            </form>

                            <form method="POST" action="{{ route('recepcion.carrito.eliminar') }}" style="display:inline">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $producto['id'] ?? '' }}">
                                <button type="submit">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div><i class="fa-solid fa-circle-info"></i> No hay productos disponibles.</div>
                @endforelse

            </div>

        </section>

        <aside>

            <section>

               <form method="POST" action="{{ route('recepcion.pedidos.store') }}">
                    @csrf

                    <header>    
                        <div>
                            <h2><i class="fa-solid fa-clipboard-check"></i>Nueva orden</h2>
                            <span>Pedido #22</span>
                        </div>

                        <div>
                            <h3><i class="fa-solid fa-pen">Observaciones</h3>
                            <textarea name="observaciones" placeholder="El café sin azúcar...">{{ old('observaciones') }}</textarea>
                        </div>
                    </header>

                    <div>
                        @forelse ($orden ?? [] as $item)
                            <article>
                                <img src="{{ $item['imagen'] }}" alt="{{ $item['nombre'] }}">

                                <div>
                                    <h3>
                                        {{ $item['nombre'] }}
                                        x{{ $item['cantidad'] }}
                                    </h3>

                                    <p>{{ $item['descripcion'] }}</p>

                                    <span>
                                        ${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}
                                    </span>
                                </div>
                            </article>
                        @empty
                            <div><i class="fa-solid fa-basket-shopping">La orden no tiene productos agregados.</div>
                        @endforelse
                    </div>

                    <footer>
                        <div>
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal ?? 0, 0, ',', '.') }}</span>
                        </div>

                        <div>
                            <span>Consumo en local</span>
                            <span>$0</span>
                        </div>

                        <hr>

                        <div>
                            <div>
                                <span>Total a pagar</span>
                                <small><i class="fa-solid fa-credit-card">Pagado con Débito</small>
                            </div>

                            <span>${{ number_format($subtotal ?? 0, 0, ',', '.') }}</span>
                        </div>

                        <button type="submit" @disabled(empty($orden))><i class="fa-solid fa-paper-plane">Crear</button>
                    </footer>
                </form>

            </section>

        </aside>
    </section>
</main>