@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cliente.css') }}?v={{ filemtime(public_path('css/cliente.css')) }}">
@endpush

@section('content')
<header class="main-header">
    <div class="header-container">
        <a class="logo" href="{{ route('cliente.index') }}"><i class="fa-solid fa-mug-hot"></i> PUNTO CAFÉ</a>
        <nav class="navbar-center">
            <a class="nav-link" href="{{ route('cliente.index') }}">Productos</a>
            <a class="nav-link" href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
            <a class="nav-link" href="{{ route('cliente.reportes') }}">Reportes</a>
        </nav>
        <div class="navbar-right">
            <div class="user-info">
                <div class="user-avatar"><i class="fa-solid fa-circle-user fa-lg"></i></div>
                <div class="user-text">
                    <span class="user-name">Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
                    <span class="user-role">{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
                </div>
            </div>
            @include('partials.logout')
        </div>
    </div>
</header>

<main class="carrito-page">
    <section class="carrito-izq">
        <div class="carrito-titulo-row">
            <a class="carrito-back" href="{{ route('cliente.index') }}"><i class="fa-solid fa-arrow-left"></i> Volver al menú</a>
            <p class="carrito-subtitulo">Revisá los productos antes de confirmar tu pedido.</p>
        </div>

        <div class="carrito-items">
            @forelse ($carrito as $item)
                <article class="carrito-item">
                    <img class="carrito-item-img" src="{{ asset('assets/' . ($item['imagen'] ?: 'medialuna.jpg')) }}" alt="{{ $item['nombre'] }}">
                    <div class="carrito-item-info">
                        <h2 class="carrito-item-nombre">{{ $item['nombre'] }}</h2>
                        <span class="carrito-item-precio">${{ number_format($item['precio'], 0, ',', '.') }} c/u</span>
                    </div>

                    <div class="carrito-item-qty">
                        <form method="POST" action="{{ route('cliente.carrito.actualizar') }}">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                            <input type="hidden" name="accion" value="restar">
                            <button type="submit" class="carrito-delete" aria-label="Quitar una unidad">−</button>
                        </form>
                        <span>{{ $item['cantidad'] }}</span>
                        <form method="POST" action="{{ route('cliente.carrito.actualizar') }}">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                            <input type="hidden" name="accion" value="sumar">
                            <button type="submit" class="carrito-delete" aria-label="Agregar una unidad">+</button>
                        </form>
                    </div>

                    <form method="POST" action="{{ route('cliente.carrito.actualizar') }}">
                        @csrf
                        <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                        <input type="hidden" name="accion" value="eliminar">
                        <button type="submit" class="carrito-delete" aria-label="Eliminar producto"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </article>
            @empty
                <p class="carrito-vacio"><i class="fa-solid fa-cart-shopping"></i><br>Tu carrito está vacío.</p>
            @endforelse
        </div>

        <div class="carrito-entrega">
            <i class="fa-solid fa-bag-shopping carrito-entrega-icon"></i>
            <div>
                <h2 class="carrito-entrega-titulo">Retiro en el local</h2>
                <p class="carrito-entrega-desc">Te avisaremos cuando el pedido esté disponible.</p>
            </div>
        </div>
    </section>

    <aside class="carrito-der">
        <section class="carrito-resumen">
            <h2 class="carrito-resumen-titulo"><i class="fa-solid fa-receipt"></i> Resumen del pedido</h2>
            <div class="carrito-resumen-items">
                @foreach ($carrito as $item)
                    <div class="carrito-resumen-row">
                        <span>{{ $item['nombre'] }}</span>
                        <span>× {{ $item['cantidad'] }}</span>
                        <span>${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="carrito-resumen-divider"></div>
            <div class="carrito-resumen-total">
                <span>Total</span>
                <span>${{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <form method="POST" action="{{ route('cliente.carrito.checkout') }}">
                @csrf
                <button class="carrito-btn-pagar" type="submit" @disabled(empty($carrito))>Confirmar pedido</button>
            </form>
            <p class="carrito-seguro">El pedido se confirma al verificar disponibilidad de stock.</p>
            <a class="carrito-terminos" href="{{ route('cliente.index') }}">Seguir eligiendo productos</a>
        </section>
    </aside>
</main>
@endsection