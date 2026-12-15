@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cocina.css') }}">
@endpush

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

<main class="cocina-container">

    <section>

        <header class="cocina-header">

            <h2><i class="fa-solid fa-kitchen-set"></i> Cocina</h2>
            <p>Gestioná los pedidos y el stock de productos.</p>

        </header>

        <div class="cocina-filtros">

            <button class="filtro-item active">
                Todos
                <span>7</span>
            </button>

            <button class="filtro-item">
                Pendientes
                <span>{{ $resumen['pendiente'] ?? 0 }}</span>
            </button>

            <button class="filtro-item">
                En preparación
                <span>{{ $resumen['en_preparacion'] ?? 0 }}</span>
            </button>

            <button class="filtro-item">
                Disponibles
                <span>{{ $resumen['disponible'] ?? 0 }}</span>
            </button>

            <button class="filtro-item">
                Cancelados
                <span>{{ $resumen['cancelado'] ?? 0 }}</span>
            </button>

        </div>

        <div class="cocina-lista-tarjetas">

            @forelse ($pedidos ?? [] as $pedido)
                <article class="tarjeta-pedido">
                    <header class="tarjeta-header">
                        <div>
                            <h3>Pedido #{{ $pedido['id'] }}</h3>
                            <span class="tarjeta-mesa">
                                <i class="fa-solid fa-chair"></i>
                                Mesa {{ $pedido['mesa'] }}
                            </span>
                        </div>

                        <div class="tarjeta-meta">
                            <span class="tarjeta-tiempo"><i class="fa-regular fa-clock"></i>Hace {{ $pedido['creado_hace'] }}</span>

                            <span class="badge-estado {{ match($pedido['estado']) {
                                'en_preparacion' => 'tag-prep',
                                'disponible'     => 'tag-available',
                                'cancelado'      => 'tag-cancelled',
                                default          => 'tag-pending'
                            } }}"> 
                                {{ ucfirst(str_replace('_', ' ', $pedido['estado'])) }}
                            </span>
                        </div>
                    </header>

                    <ul class="tarjeta-items">
                        @foreach ($pedido['items'] as $item)
                            <li><i class="fa-solid fa-angle-right"></i>
                                {{ $item['nombre'] }}
                                <span class="item-cant">x{{ $item['cantidad'] }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <footer class="tarjeta-botones">
                        @if ($pedido['estado'] === 'pendiente')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="en_preparacion">
                                <button class="btn-accion btn-iniciar" type="submit">Iniciar preparación</button>
                            </form>
                        @elseif ($pedido['estado'] === 'en_preparacion')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="disponible">
                                <button class="btn-accion btn-disponible" type="submit">Marcar disponible</button>
                            </form>
                        @elseif ($pedido['estado'] === 'disponible')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="entregado">
                                <button class="btn-accion btn-listo" type="submit">Listo para retirar</button>
                            </form>
                        @endif

                        @if ($pedido['estado'] !== 'disponible')
                            <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="estado" value="cancelado">
                                <button class="btn-accion btn-cancelar-pedido" type="submit">Cancelar</button>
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

    <aside class="cocina-sidebar">
        <section>
            <header>

                <h3 class="sidebar-titulo"><i class="fa-solid fa-chart-pie"></i>
                    Resumen de pedidos
                </h3>

            </header>

            <div class="resumen-grid">

                <article class="resumen-card">
                    <span class="resumen-cantidad">{{ $resumen['pendiente'] ?? 0 }}</span>
                    <span>Pendientes</span>
                    <div><i class="fa-solid fa-clock"></i></div>
                </article>

                <article class="resumen-card">
                    <span class="resumen-cantidad">{{ $resumen['en_preparacion'] ?? 0 }}</span>
                    <span>En preparación</span>
                    <div><i class="fa-solid fa-fire"></i></div>
                </article>

                <article class="resumen-card">
                    <span class="resumen-cantidad">{{ $resumen['disponible'] ?? 0 }}</span>
                    <span>Disponibles</span>
                    <div><i class="fa-solid fa-bell"></i></div>
                </article>

                <article class="resumen-card">
                    <span class="resumen-cantidad">{{ $resumen['cancelado'] ?? 0 }}</span>
                    <span>Cancelados</span>
                    <div><i class="fa-solid fa-ban"></i></div>
                </article>

            </div>

        </section>

        <section>

            <header class="stock-panel-header">

                <h3 class="sidebar-titulo"><i class="fa-solid fa-boxes-stacked"></i>
                    Stock de productos
                </h3>

               <div>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input class="stock-buscador"
                        type="text"
                        placeholder="Buscar productos..."
                    >
                </div>

            </header>

            <div class="stock-lista">

                @forelse ($stock ?? [] as $producto)
                    <article class="stock-linea">
                        <div class="stock-linea-izq">
                            <span><i class="fa-solid fa-box"></i></span>
                            <span>{{ $producto['nombre'] }}</span>
                        </div>

                        <div class="stock-linea-der">
                            <span class="stock-num"><i class="fa-solid fa-xmark"></i>{{ $producto['stock'] }}</span>

                            @if ($producto['stock'] <= 10)
                                <span class="stock-badge-nivel nivel-critico">Stock crítico</span>
                            @elseif ($producto['stock'] <= 26)
                                <span class="stock-badge-nivel nivel-bajo">Stock bajo</span>
                            @else
                                <span class="stock-badge-nivel nivel-ok">Buen nivel</span>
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