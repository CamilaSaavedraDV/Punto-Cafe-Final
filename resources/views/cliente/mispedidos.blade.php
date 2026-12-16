@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mispedidos.css') }}?v={{ filemtime(public_path('css/mispedidos.css')) }}">
@endpush

@section('content')
<header class="main-header">
    <div class="header-container">
        <a class="logo" href="{{ route('cliente.index') }}"><i class="fa-solid fa-mug-hot"></i> PUNTO CAFÉ</a>
        <nav class="navbar-center">
            <a class="nav-link" href="{{ route('cliente.index') }}">Productos</a>
            <a class="nav-link active" href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
            <a class="nav-link" href="{{ route('cliente.reportes') }}">Reportes</a>
        </nav>
        <div class="navbar-right">
            <div class="status-badge"><span class="status-dot"></span>Abierto ahora</div>
            <a class="cart-icon" href="{{ route('cliente.carrito') }}"><i class="fa-solid fa-cart-shopping"></i></a>
            <div class="user-info">
                <div class="user-avatar"><i class="fa-solid fa-circle-user"></i></div>
                <div class="user-text">
                    <span class="user-name">Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
                    <span class="user-role">{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
                </div>
            </div>
            @include('partials.logout')
        </div>
    </div>
</header>

<main class="page">
    <div class="panel">
        <div class="panel-content-wrapper">
            <section class="panel-left-content">
                <div class="panel-header">
                    <i class="fa-solid fa-clock-rotate-left panel-icon"></i>
                    <div>
                        <h1 class="panel-title">Mis pedidos</h1>
                        <p class="panel-subtitle">Seguí el estado de tus pedidos</p>
                    </div>
                </div>

                <div class="filters">
                    <a class="filter-btn {{ $filtro ? '' : 'active' }}" href="{{ route('cliente.mispedidos') }}">Todos <span class="badge">{{ $totalPedidos }}</span></a>
                    @foreach (['pendiente' => 'Pendientes', 'en_preparacion' => 'En preparación', 'disponible' => 'Disponibles', 'entregado' => 'Entregados', 'cancelado' => 'Cancelados'] as $estado => $etiqueta)
                        <a class="filter-btn {{ $filtro === $estado ? 'active' : '' }}" href="{{ route('cliente.mispedidos', ['estado' => $estado]) }}">
                            {{ $etiqueta }} <span class="badge">{{ $conteos[$estado] ?? 0 }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="orders-list">
                    @forelse ($pedidos as $pedido)
                        @php
                            $estadoClase = match ($pedido->estado) {
                                'en_preparacion' => 'tag-prep',
                                'disponible' => 'tag-available',
                                'entregado' => 'tag-delivered',
                                'cancelado' => 'tag-cancelled',
                                default => 'tag-pending',
                            };
                        @endphp
                        <article class="order-card">
                            <div class="order-top">
                                <div>
                                    <h2 class="order-title">Pedido #{{ $pedido->id }}</h2>
                                    <span class="tag {{ $estadoClase }}">{{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}</span>
                                </div>
                                <div class="order-right">
                                    <span class="order-price">${{ number_format($pedido->total, 0, ',', '.') }}</span>
                                    <span class="order-meta">{{ $pedido->detalles->sum('cantidad') }} productos</span>
                                </div>
                            </div>
                            <div class="order-info-rows">
                                <p class="order-detail-text">
                                    <i class="fa-solid fa-location-dot"></i>
                                    @if ($pedido->pedidoMesa?->mesa)
                                        Consumo en local · Mesa {{ $pedido->pedidoMesa->mesa->numero }}
                                    @else
                                        {{ $pedido->origen === 'cliente' ? 'Retiro en local' : 'Mostrador' }}
                                    @endif
                                </p>
                                <p class="order-detail-text"><i class="fa-regular fa-clock"></i> Hace {{ $pedido->created_at->diffForHumans(null, true) }}</p>
                            </div>
                            <ul class="order-detail-text">
                                @foreach ($pedido->detalles as $detalle)
                                    <li>{{ $detalle->producto->nombre ?? 'Producto eliminado' }} × {{ $detalle->cantidad }}</li>
                                @endforeach
                            </ul>
                        </article>
                    @empty
                        <p class="panel-subtitle">{{ $filtro ? 'No tenés pedidos con ese estado.' : 'Todavía no realizaste pedidos.' }}</p>
                    @endforelse
                </div>

                {{ $pedidos->links() }}

                <div class="center-footer-action">
                    <a class="btn-continue" href="{{ route('cliente.index') }}"><i class="fa-solid fa-store"></i> Seguir comprando</a>
                </div>
            </section>

            <aside class="info-sidebar">
                <div>
                    <div class="info-header"><i class="fa-solid fa-receipt info-emoji"></i><h2>Tenés {{ $totalPedidos }} pedidos realizados</h2></div>
                    <p class="info-desc"><i class="fa-regular fa-clock"></i> El listado muestra tus pedidos más recientes.</p>
                    <button class="btn-refresh" type="button" onclick="window.location.reload();"><i class="fa-solid fa-rotate"></i> Refrescar pedidos</button>
                </div>
                <div class="info-footer-illustration">
                    <i class="fa-solid fa-kitchen-set info-emoji"></i>
                    <h3>Seguí el estado de tu pedido desde esta pantalla</h3>
                    <p>Presentá tu número de pedido en caja para retirarlo. ¡Gracias!</p>
                </div>
            </aside>
        </div>
    </div>
</main>
@endsection
