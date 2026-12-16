@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mesas.css') }}?v={{ filemtime(public_path('css/mesas.css')) }}">
@endpush

@section('content')
<nav class="navbar">
    <a class="logo" href="{{ route('recepcion.index') }}">
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div class="navbar-center">
        <a href="{{ route('recepcion.index') }}" class="nav-link">Pedidos</a>
        <a href="{{ route('recepcion.pedidos.create') }}" class="nav-link active">Nuevo pedido</a>
    </div>

    <div class="navbar-right">
        <div class="user-info">
            <div class="user-avatar"><i class="fa-solid fa-circle-user fa-lg"></i></div>
            <div class="user-text">
                <span class="user-name">Hola, {{ $usuarioLogueado['nombre'] ?? 'Recepción' }}</span>
                <span class="user-role">{{ $usuarioLogueado['rol'] ?? 'RECEPCIONISTA' }}</span>
            </div>
        </div>
        @include('partials.logout')
    </div>
</nav>

<main class="np-page">
    <section class="np-panel np-catalog-panel">
        <header class="np-panel-top">
            <div>
                <h1 class="np-section-title"><i class="fa-solid fa-cookie-bite"></i> Productos disponibles</h1>
                <p class="np-order-num">Elegí los productos para agregar al pedido.</p>
            </div>
            <span class="np-catalog-count">{{ $productos->count() }} productos</span>
        </header>

        <div class="np-products">
            @forelse ($productos as $producto)
                <article class="np-product">
                    <img
                        class="np-product-img"
                        src="{{ asset('assets/' . ($producto->imagen ?: 'medialuna.jpg')) }}"
                        alt="{{ $producto->nombre }}"
                    >

                    <div class="np-product-info">
                        <h2 class="np-product-name">{{ $producto->nombre }}</h2>
                        <p class="np-product-desc">{{ $producto->descripcion }}</p>
                        <span class="np-product-price">${{ number_format($producto->precio, 0, ',', '.') }}</span>
                        <small class="np-stock-label">Stock disponible: {{ $producto->stock }}</small>
                    </div>

                    <form method="POST" action="{{ route('recepcion.carrito.sumar') }}" class="np-add-form">
                        @csrf
                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                        <button
                            type="submit"
                            class="np-qty-btn np-add-button"
                            aria-label="Agregar {{ $producto->nombre }}"
                            title="Agregar al pedido"
                            @disabled($producto->stock < 1)
                        >
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </form>
                </article>
            @empty
                <p class="np-empty"><i class="fa-solid fa-circle-info"></i> No hay productos activos para mostrar.</p>
            @endforelse
        </div>
    </section>

    <aside class="np-right">
        <section class="np-panel np-order-panel">
            <header class="np-order-header">
                <div>
                    <h2 class="np-section-title">Pedido actual</h2>
                    <p class="np-order-num">{{ count($carrito) }} {{ count($carrito) === 1 ? 'producto' : 'productos' }}</p>
                </div>
                <div class="np-order-label"><i class="fa-solid fa-bag-shopping"></i> Mostrador o mesa</div>
            </header>

            <div class="np-order-items">
                @forelse ($carrito as $item)
                    <article class="np-order-item">
                        <div class="np-order-img np-order-placeholder" aria-hidden="true">
                            <i class="fa-solid fa-mug-hot"></i>
                        </div>

                        <div class="np-order-item-info">
                            <h3 class="np-order-item-name">{{ $item['nombre'] }}</h3>
                            <p class="np-order-item-desc">${{ number_format($item['precio'], 0, ',', '.') }} c/u</p>
                            <span class="np-order-item-price">${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</span>
                        </div>

                        <div class="np-order-item-actions">
                            <div class="np-qty">
                                <form method="POST" action="{{ route('recepcion.carrito.restar') }}">
                                    @csrf
                                    <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                                    <button type="submit" class="np-qty-btn" aria-label="Restar una unidad de {{ $item['nombre'] }}">−</button>
                                </form>
                                <span class="np-qty-val">{{ $item['cantidad'] }}</span>
                                <form method="POST" action="{{ route('recepcion.carrito.sumar') }}">
                                    @csrf
                                    <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                                    <button type="submit" class="np-qty-btn" aria-label="Agregar una unidad de {{ $item['nombre'] }}">+</button>
                                </form>
                            </div>

                            <form method="POST" action="{{ route('recepcion.carrito.eliminar') }}">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                                <button type="submit" class="np-delete" aria-label="Quitar {{ $item['nombre'] }} del pedido">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="np-empty"><i class="fa-solid fa-cart-shopping"></i> Todavía no agregaste productos.</p>
                @endforelse
            </div>

            <form method="POST" action="{{ route('recepcion.pedidos.store') }}" class="np-checkout-form">
                @csrf

                <div class="np-checkout-fields">
                    <div class="np-field">
                        <label for="mesa_id">Mesa <span>(opcional)</span></label>
                        <select id="mesa_id" name="mesa_id">
                            <option value="">Sin mesa (mostrador)</option>
                            @foreach ($mesas as $mesa)
                                <option value="{{ $mesa->id }}" @selected(old('mesa_id') == $mesa->id)>
                                    Mesa {{ $mesa->numero }} · {{ ucfirst($mesa->estado) }}
                                </option>
                            @endforeach
                        </select>
                        @error('mesa_id') <span class="np-form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="np-field">
                        <label for="observaciones">Observaciones <span>(opcional)</span></label>
                        <input
                            id="observaciones"
                            type="text"
                            name="observaciones"
                            maxlength="255"
                            value="{{ old('observaciones') }}"
                            placeholder="Indicaciones para el pedido"
                        >
                        @error('observaciones') <span class="np-form-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="np-totals">
                    <div class="np-total-row">
                        <span>Unidades</span>
                        <span>{{ collect($carrito)->sum('cantidad') }}</span>
                    </div>
                    <div class="np-divider"></div>
                    <div class="np-total-row np-total-final">
                        <span class="np-total-label">Total</span>
                        <span class="np-total-amount">${{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" class="btn-crear" @disabled(empty($carrito))>
                    <i class="fa-solid fa-check"></i> Confirmar pedido
                </button>
            </form>
        </section>
    </aside>
</main>
@endsection
