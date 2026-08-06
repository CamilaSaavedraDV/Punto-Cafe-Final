@extends('layouts.app')

@section('content')
<header>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <nav>
        <a href="{{ route('cliente.index') }}">Productos</a>
        <a href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
        <a href="{{ route('cliente.reportes') }}">Reportes</a>
    </nav>

    <div>
        <span>
            <i class="fa-solid fa-circle text-success"></i>
            Abierto ahora
        </span>

        <a href="{{ route('cliente.carrito') }}">
            <i class="fa-solid fa-cart-shopping"></i>

            @if (($totalItems ?? 0) > 0)
                <span>{{ $totalItems }}</span>
            @endif

        </a>

        <div>
            <i class="fa-solid fa-circle-user fa-lg"></i>

            <div>
                <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
                <span>{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
            </div>

            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </div>
</header>

<div>
    <div>
        <div>
            <a href="{{ route('cliente.index') }}"><i class="fa-solid fa-arrow-left"></i> Mi Carrito</a>
            <p>Revisá tu pedido antes de continuar</p>
        </div>

        <div>
            @forelse ($carrito ?? [] as $idx => $item)
                <div>
                    <img src="{{ $item['imagen'] }}" alt="{{ $item['nombre'] }}" class="carrito-item-img">
                        
                    <div>
                        <div>{{ $item['nombre'] }}</div>
                        <div>{{ $item['descripcion'] }}</div>
                        <div>${{ number_format($item['precio'], 0, ',', '.') }}</div>
                    </div>

                    <div>
                        <form method="POST" action="{{ route('cliente.carrito.update') }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="idx" value="{{ $idx }}">
                            <input type="hidden" name="accion" value="restar">
                            <button type="submit"><i class="fa-solid fa-minus"></i></button>
                        </form>

                        <span>{{ $item['cantidad'] }}</span>

                        <form method="POST" action="{{ route('cliente.carrito.update') }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="idx" value="{{ $idx }}">
                            <input type="hidden" name="accion" value="sumar">
                            <button type="submit"><i class="fa-solid fa-plus"></i></button>
                        </form>

                        <form method="POST" action="{{ route('cliente.carrito.update') }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="idx" value="{{ $idx }}">
                            <input type="hidden" name="accion" value="eliminar">
                            <button type="submit"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <div><div><i class="fa-solid fa-basket-shopping"></i>Tu carrito está vacío</div>
            @endforelse
        </div>

        <div>
            <span><i class="fa-solid fa-truck-fast"></i></span>

            <div>
                <div>Opciones de entrega</div>
                <div>Delivery en 30 - 45 min · Retiro en local · Consumo en local</div>
            </div>

            <button> <i class="fa-solid fa-pen"></i> Cambiar</button>
        </div>
    </div>

    <div>
        <div>
            <div>
                <span><i class="fa-solid fa-receipt"></i></span> Resumen del pedido
            </div>

            <div>

                @foreach ($carrito ?? [] as $item)
                    <div>
                        <span>{{ $item['nombre'] }}</span>
                        <span>x{{ $item['cantidad'] }}</span>
                        <span>${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</span>
                    </div>
                @endforeach

            </div>

            <div class="carrito-resumen-divider"></div>

            <div>
                <span>Subtotal</span>
                <span></span>
                <span>${{ number_format($subtotal ?? 0, 0, ',', '.') }}</span>
            </div>

            <div>
                <span>Consumo en local</span>
                <span></span>
                <span>$0</span>
            </div>

            <div class="carrito-resumen-divider"></div>

            <div>
                <span>Total a pagar</span>
                <span>${{ number_format($subtotal ?? 0, 0, ',', '.') }}</span>
            </div>

            <div>Elegí tu método de pago</div>

            <div>
                <div>
                    <img src="{{ asset('assets/visa.png')}}" alt="Visa" style="height:22px">
                </div>

                <div>
                    <img src="{{ asset('assets/master.webp')}}" alt="Mastercard" style="height:28px">
                </div>

                <div>
                    <img src="{{ asset('assets/mp.png')}}" alt="Mercado Pago" style="height:22px">
                </div>
            </div>

            <div class="carrito-seguro"><i class="fa-solid fa-shield-halved"></i>Tus datos están protegidos</div>

            <form method="POST" action="{{ route('cliente.carrito.checkout') }}">
                @csrf
                <button type="submit" @disabled(empty($carrito))>
                    Pagar ahora
                </button>
            </form>

            <div>
                Al continuar aceptas nuestros <a href="#">términos y condiciones</a>
            </div>
        </div>
    </div>
</div>

@if (!empty($mostrarConfirmado))
    <div id="modal-confirmado" style="display:flex">
        <div>
            <div>
                <i class="fa-solid fa-circle-check fa-3x text-success"></i>
            </div>

            <h2>¡Pedido confirmado!</h2>
            <p>Estamos preparando tu pedido</p>

            <div>
                <div>Pedido #{{ $pedidoNumero }}</div>
                <div>
                    @foreach ($pedidoItems ?? [] as $item)
                        <div>- {{ $item['nombre'] }} x{{ $item['cantidad'] }}</div>
                    @endforeach
                </div>

                <div>
                    <div>
                        <div>Total a pagar</div>
                        <div>Mesa 5</div>
                    </div>

                    <div>
                        <div>${{ number_format($pedidoTotal ?? 0, 0, ',', '.') }}</div>
                        <div>Consumo en local</div>
                    </div>
                </div>
                <p>Acercate a la caja con tu número de pedido para retirarlo.</p>
            </div>

            <a href="{{ route('cliente.mispedidos') }}">
                <button type="button" onclick="cerrarModal('modal-confirmado')">
                    <i class="fa-solid fa-list-check"></i>Ver mis pedidos
                </button>
            </a>

            <a href="{{ route('index') }}" class="confirmado-volver">Volver al inicio</a>
        </div>
    </div>
@endif

<script>
    function cerrarModal(id) {
        document.getElementById(id).style.display = 'none';
    }
</script>
@endsection