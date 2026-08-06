@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mispedidos.css') }}">
@endpush

@section('content')

<header>
    <div>
        <div>
            <a>
                <i class="fa-solid fa-mug-hot"></i>
                <span>PUNTO CAFÉ</span>
            </a>
        </div>

        <nav>
            <a href="{{ route('cliente.index') }}">Productos</a>
            <a href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
            <a href="{{ route('cliente.reportes') }}">Reportes</a>
        </nav>

        <div>
            <div>
                <i class="fa-solid fa-circle text-success"></i>
                <span>Abierto ahora</span>

            </div>

            <div>
                <a href="{{ route('cliente.carrito') }}">
                    <i class="fa-solid fa-cart-shopping"></i>
                </a>
            </div>

            <div>
                <i class="fa-solid fa-circle-user fa-lg"></i>

                <div>
                    <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
                    <span>{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}

                    <i class="fa-solid fa-chevron-down"></i>
                </div>

            </div>

        </div>
    </div>
</header>

<main>
    <div>
        <section>

            <div>
                <i class="fa-solid fa-clock-rotate-left fa-2xl"></i>

                <div>

                    <h1> Mis pedidos</h1>
                    <p>Seguí el estado de tus pedidos</p>

                </div>
            </div>

            <div>

                <button>Todos <span>2</span></button>
                <button>Pendientes <span>1</span></button>
                <button>En preparación <span>0</span></button>
                <button>Disponibles <span>0</span></button>
                <button>Entregados <span>1</span></button>
                <button>Cancelados <span>0</span></button>

            </div>


            <div>
                <article>
                    <div>

                        <div>
                            <h2>Pedido #21</h2>
                            <span>Pendiente</span>
                        </div>

                        <div>
                            <span>$27.000</span>
                            <span>3 productos</span>
                        </div>

                    </div>

                    <div>
                        <p><i class="fa-solid fa-location-dot"></i>
                            Consumo en local - Mesa 5
                        </p>

                        <p><i class="fa-regular fa-clock"></i>
                            Hace 3 min
                        </p>

                    </div>

                    <div>

                        <span><i class="fa-solid fa-circle-info"></i>
                            Disponible cuando esté entregado
                        </span>

                        <div>

                            <button><i class="fa-solid fa-eye"></i>Ver detalle</button>

                            <button disabled>
                                <i class="fa-solid fa-rotate-right"></i>
                                Comprar de nuevo
                            </button>

                        </div>
                    </div>
                </article>

            
                <article>
                    <div>
                        
                        <div>
                            <h2>Pedido #13</h2>
                            <span>Entregado</span>
                        </div>

                        <div>
                            <span>$16.000</span>
                            <span>2 productos</span>
                        </div>

                    </div>

                    <div>
                        <p><i class="fa-solid fa-bag-shopping"></i>
                            Retiro en local
                        </p>

                        <p><i class="fa-regular fa-clock"></i>
                            Hace 3 días
                        </p>

                    </div>

                    <div>
                        <div>

                            <button><i class="fa-solid fa-eye"></i> Ver detalle</button>

                            <button>
                                <i class="fa-solid fa-rotate-right"></i>
                                Comprar de nuevo
                            </button>

                        </div>

                    </div>

                </article>

            </div>

        
            <div> 
                <a href="{{ route('cliente.index') }}">
                    <button><i class="fa-solid fa-store"></i>Seguir comprando</button>
                </a>
            </div>

        </section>

        <aside>
            <div>
                <i class="fa-solid fa-receipt fa-2xl"></i>

                <h2>
                    Tenés 3 pedidos realizados
                </h2>

                <p>
                    <i class="fa-regular fa-clock"></i>
                    Última actualización: hace 1 min
                </p>

                <button onclick="window.location.reload();">
                    <i class="fa-solid fa-rotate"></i>
                    Refrescar pedidos
                </button>


            </div>

            <div>
                <i class="fa-solid fa-kitchen-set"></i>
                <h3>Te avisaremos cuando tu pedido esté listo para retirar</h3>
                <p>Presentá tu número de pedido en caja para retirarlo. ¡Gracias!</p>

            </div>

        </aside>
    </div>
</main>
@endsection