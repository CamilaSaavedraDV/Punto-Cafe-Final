@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mesas.css') }}">
@endpush

@section('content')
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
            <div>
               <i class="fa-solid fa-circle-user fa-lg"></i>
            </div>

            <div>
                <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Recepcionista' }}</span>
                <span>{{ $usuarioLogueado['rol'] ?? 'RECEPCIONISTA' }}</span>
            </div>

        </div>
    </div>
</nav>

<main>

    <section>
        <span><i class="fa-solid fa-cart-plus fa-2xl"></i></span>

        <header>

            <h1>Pedidos</h1>
            <p>Visualizá el estado de los pedidos en tiempo real.</p>

        </header>

        <div>

            <button>Todos<span>21</span></button>
            <button>Pendientes <span>1</span></button>
            <button>En preparación <span>1</span></button>
            <button>Disponibles <span>3</span></button>
            <button>Entregados <span>14</span></button>
            <button>Cancelados <span>2</span></button>
        </div>

        <div>

            @forelse ($pedidos ?? [] as $pedido)
                <article>
                    <header>
                        <div>
                            <h2>Pedido #{{ $pedido['id'] }}</h2>
                            <span>
                                <i class="fa-solid fa-chair"></i>
                                {{ $pedido['mesa'] }}
                            </span>
                        </div>

                        <div>
                            <span><i class="fa-regular fa-clock"></i>{{ $pedido['tiempo'] }}</span>

                            <span class="{{ match($pedido['estado']) {
                                'En preparación' => 'tag-prep',
                                'Disponible'     => 'tag-available',
                                'Entregado'      => 'tag-delivered',
                                'Cancelado'      => 'tag-cancelled',
                                default          => 'tag-pending'
                            } }}">
                                {{ $pedido['estado'] }}
                            </span>
                        </div>
                    </header>

                    <ul>
                        @foreach ($pedido['items'] as $item)
                            <li><i class="fa-solid fa-angle-right"></i>{{ $item }}</li>
                        @endforeach
                    </ul>

                    <footer>
                        <span>{{ $pedido['total'] }}</span>

                        <div>
                            <button type="button">Ver detalle</button>

                            @if ($pedido['estado'] === 'Pendiente')
                                <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="En preparación">
                                    <button type="submit">Marcar en preparación</button>
                                </form>

                                <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="Cancelado">
                                    <button type="submit">Cancelar</button>
                                </form>
                            @elseif ($pedido['estado'] === 'Disponible')
                                <form method="POST" action="{{ route('pedidos.update-status', $pedido['id']) }}" style="display:inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="estado" value="Entregado">
                                    <button type="submit">Marcar como entregado</button>
                                </form>
                            @endif
                        </div>
                    </footer>
                </article>
            @empty
                <div><i class="fa-solid fa-inbox">No hay pedidos registrados.</div>
            @endforelse
        </div>

        <footer>
            <button type="button">
                Ver todos los pedidos
                <span><i class="fa-solid fa-arrow-right"></span>
            </button>
        </footer>
    </section>

    <aside>
        <section>
            <header>
                <h2><i class="fa-solid fa-chair"></i>Mesas</h2>
                <p>Estado de las mesas del local.</p>
            </header>

            <div>
                <span>
                    <span><i class="fa-solid fa-circle text-success"></i></span> Libres
                </span>
                <span>
                    <span><i class="fa-solid fa-circle text-warning"></i></span> Esperando tomar pedido
                </span>
                <span>
                    <span><i class="fa-solid fa-circle text-danger"></i></span> Ocupadas
                </span>
            </div>

            <div>
                @forelse ($mesas ?? [] as $mesa)
                    <article class="{{ $mesa['estado'] }}">
                        <div>
                            <i class="fa-solid fa-chair"></i>
                        </div>

                        <h3>Mesa {{ $mesa['numero'] }}</h3>

                        <span>
                            {{ match($mesa['estado']) {
                                'ocupada'   => 'Ocupada',
                                'esperando' => 'Esperando tomar pedido',
                                default     => 'Libre'
                            } }}
                        </span>

                        @if (!empty($mesa['pedido']))
                            <span><i class="fa-solid fa-receipt"></i>Pedido {{ $mesa['pedido'] }}</span>
                        @endif
                    </article>
                @empty
                    <div><i class="fa-solid fa-circle-info"></i>No hay mesas configuradas.</div>
                @endforelse
            </div>

            <footer>
                <a href="{{ route('recepcion.pedidos.create') }}"><i class="fa-solid fa-plus"></i>>Nuevo pedido</a>
                <button>Liberar mesa</button>
            </footer>
        </section>
    </aside>
</main>
@endsection