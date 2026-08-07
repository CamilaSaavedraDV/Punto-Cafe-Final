@extends('layouts.app')

@section('content')
<nav>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('cocina.index') }}">Pedidos</a>
        <a href="{{ route('cocina.index') }}">Stock</a>
    </div>

    <div>

        <div>

            <span><i class="fa-solid fa-circle text-success"></i></span>
            <span>Abierto ahora</span>

        </div>

        <div>

            <div>
                <i class="fa-solid fa-circle-user fa-lg"></i>
            </div>

            <div>

                <span>
                    Hola, {{ $usuarioLogueado['nombre'] ?? 'Cocinero' }}
                </span>

                <span>
                   {{ $usuarioLogueado['rol'] ?? 'COCINERO' }}
                </span>

            </div>

        </div>

    </div>

</nav>

<main>

    <section>

        <header>

            <h1><i class="fa-solid fa-kitchen-set"></i>Cocina</h1>
            <p>Gestioná los pedidos y el stock de productos.</p>

        </header>

        <div>

            <button>
                Todos
                <span>7</span>
            </button>

            <button>
                Pendientes
                <span>{{ $resumen['pendiente'] ?? 0 }}</span>
            </button>

            <button>
                En preparación
                <span>{{ $resumen['en_preparacion'] ?? 0 }}</span>
            </button>

            <button>
                Disponibles
                <span>{{ $resumen['disponible'] ?? 0 }}</span>
            </button>

            <button>
                Cancelados
                <span>{{ $resumen['cancelado'] ?? 0 }}</span>
            </button>

        </div>

        <div>

            @forelse ($pedidos ?? [] as $pedido)
                <article>
                    <header>
                        <div>
                            <h2>Pedido #{{ $pedido['id'] }}</h2>
                            <span>
                                <i class="fa-solid fa-chair"></i>
                                Mesa {{ $pedido['mesa'] }}
                            </span>
                        </div>

                        <div>
                            <span><i class="fa-regular fa-clock"></i>Hace {{ $pedido['creado_hace'] }}</span>

                            <span class="{{ match($pedido['estado']) {
                                'en_preparacion' => 'tag-prep',
                                'disponible'     => 'tag-available',
                                'cancelado'      => 'tag-cancelled',
                                default          => 'tag-pending'
                            } }}"> 
                                {{ ucfirst(str_replace('_', ' ', $pedido['estado'])) }}
                            </span>
                        </div>
                    </header>

                    <ul>
                        @foreach ($pedido['items'] as $item)
                            <li><i class="fa-solid fa-angle-right"></i>
                                {{ $item['nombre'] }}
                                <span>x{{ $item['cantidad'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <footer>
                        @if ($pedido['estado'] === 'pendiente')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="en_preparacion">
                                <button type="submit">Iniciar preparación</button>
                            </form>
                        @elseif ($pedido['estado'] === 'en_preparacion')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="disponible">
                                <button type="submit">Marcar disponible</button>
                            </form>
                        @elseif ($pedido['estado'] === 'disponible')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="entregado">
                                <button type="submit">Listo para retirar</button>
                            </form>
                        @endif

                        @if ($pedido['estado'] !== 'disponible')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="cancelado">
                                <button type="submit">Cancelar</button>
                            </form>
                        @endif
                    </footer>
                </article>
            @empty
                <div><i class="fa-solid fa-inbox"></i>No hay pedidos pendientes en cocina.</div>
            @endforelse

        </div>

        <footer>

            <button>

                Ver todos los pedidos

                <span><i class="fa-solid fa-arrow-right"></i></span>
            </button>
        </footer>
    </section>

    <aside>
        <section>
            <header>

                <h2><i class="fa-solid fa-chart-pie"></i>
                    Resumen de pedidos
                </h2>

            </header>

            <div>

                <article>
                    <span>{{ $resumen['pendiente'] ?? 0 }}</span>
                    <span>Pendientes</span>
                    <div><i class="fa-solid fa-clock"></i></div>
                </article>

                <article>
                    <span>{{ $resumen['en_preparacion'] ?? 0 }}</span>
                    <span>En preparación</span>
                    <div><i class="fa-solid fa-fire"></i></div>
                </article>

                <article>
                    <span>{{ $resumen['disponible'] ?? 0 }}</span>
                    <span>Disponibles</span>
                    <div><i class="fa-solid fa-bell"></i></div>
                </article>

                <article>
                    <span>{{ $resumen['cancelado'] ?? 0 }}</span>
                    <span>Cancelados</span>
                    <div><i class="fa-solid fa-ban"></i></div>
                </article>

            </div>

        </section>

        <section>

            <header>

                <h2><i class="fa-solid fa-boxes-stacked"></i>
                    Stock de productos
                </h2>

               <div>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input
                        type="text"
                        placeholder="Buscar productos..."
                    >
                </div>

            </header>

            <div>

                @forelse ($stock ?? [] as $producto)
                    <article>
                        <div>
                            <span><i class="fa-solid fa-box"></span>
                            <span>{{ $producto['nombre'] }}</span>
                        </div>

                        <div>
                            <span><i class="fa-solid fa-xmark"></i>{{ $producto['stock'] }}</span>

                            @if ($producto['stock'] <= 10)
                                <span class="nivel-critico">Stock crítico</span>
                            @elseif ($producto['stock'] <= 26)
                                <span class="nivel-bajo">Stock bajo</span>
                            @else
                                <span class="nivel-ok">Buen nivel</span>
                            @endif

                            <span><i class="fa-solid fa-ellipsis-vertical"></i></span>
                        </div>
                    </article>
                @empty
                    <div><i class="fa-solid fa-circle-info"></i>No hay productos para mostrar.</div>
                @endforelse
            </div>

            <footer>

                <button> <i class="fa-solid fa-warehouse"></i> Ver todos los productos en stock
                    <span><i class="fa-solid fa-arrow-right"></i></span>
                </button>

            </footer>

        </section>
    </aside>
</main>
@endsection