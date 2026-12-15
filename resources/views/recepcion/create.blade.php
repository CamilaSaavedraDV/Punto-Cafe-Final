@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mesas.css') }}">
@endpush

@section('content')
<nav class="navbar">
    <div class="logo">
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </div>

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

<main class="page">
    <section class="panel">

        <header class="panel-header">
            <span class="panel-icon"><i class="fa-solid fa-cart-plus fa-2xl"></i></span>

            <div>
                <h1 class="panel-title">Nuevo pedido</h1>
                <p class="panel-subtitle">Elegí los productos y confirmá el pedido.</p>
            </div>
        </header>

        <h3>Productos</h3>
        <div class="orders-list">
            @foreach ($productos as $producto)
                <article class="order-card">
                    <div class="order-top">
                        <div>
                            <h2 class="order-title">{{ $producto->nombre }}</h2>
                            <span class="order-meta">${{ number_format($producto->precio, 0, ',', '.') }} · Stock: {{ $producto->stock }}</span>
                        </div>

                        <form method="POST" action="{{ route('recepcion.carrito.sumar') }}" class="order-actions">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                            <button type="submit" class="btn-outline" @disabled($producto->stock < 1)>
                                <i class="fa-solid fa-plus"></i> Agregar
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <h3>Pedido actual</h3>
        <div class="orders-list">
            @forelse ($carrito as $item)
                <article class="order-card">
                    <div class="order-top">
                        <div>
                            <h2 class="order-title">{{ $item['nombre'] }} x{{ $item['cantidad'] }}</h2>
                            <span class="order-meta">${{ number_format($item['precio'] * $item['cantidad'], 0, ',', '.') }}</span>
                        </div>

                        <div class="order-actions">
                            <form method="POST" action="{{ route('recepcion.carrito.restar') }}" style="display:inline">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                                <button type="submit" class="btn-outline"><i class="fa-solid fa-minus"></i></button>
                            </form>
                            <form method="POST" action="{{ route('recepcion.carrito.sumar') }}" style="display:inline">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                                <button type="submit" class="btn-outline"><i class="fa-solid fa-plus"></i></button>
                            </form>
                            <form method="POST" action="{{ route('recepcion.carrito.eliminar') }}" style="display:inline">
                                @csrf
                                <input type="hidden" name="producto_id" value="{{ $item['producto_id'] }}">
                                <button type="submit" class="btn-cancel"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p class="panel-subtitle"><i class="fa-solid fa-circle-info"></i> Todavía no agregaste productos.</p>
            @endforelse
        </div>

        <form method="POST" action="{{ route('recepcion.pedidos.store') }}">
            @csrf

            <div class="order-bottom">
                <div>
                    <label for="mesa_id">Mesa (opcional)</label>
                    <select id="mesa_id" name="mesa_id">
                        <option value="">Sin mesa (mostrador)</option>
                        @foreach ($mesas as $mesa)
                            <option value="{{ $mesa->id }}" @disabled($mesa->estado !== 'libre') @selected(old('mesa_id') == $mesa->id)>Mesa {{ $mesa->numero }} ({{ $mesa->estado }})</option>
                        @endforeach
                    </select>
                    @error('mesa_id') <span>* {{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="observaciones">Observaciones</label>
                    <input id="observaciones" type="text" name="observaciones" maxlength="255" value="{{ old('observaciones') }}">
                    @error('observaciones') <span>* {{ $message }}</span> @enderror
                </div>

                <span class="order-price">Total: ${{ number_format($total, 0, ',', '.') }}</span>

                <button type="submit" class="btn-deliver"><i class="fa-solid fa-check"></i> Confirmar pedido</button>
            </div>
        </form>

    </section>
</main>
@endsection
