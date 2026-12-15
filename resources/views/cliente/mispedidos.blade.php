@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mispedidos.css') }}">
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
                    <button class="filter-btn active" type="button">Todos <span class="badge">2</span></button>
                    <button class="filter-btn" type="button">Pendientes <span class="badge">1</span></button>
                    <button class="filter-btn" type="button">En preparación <span class="badge">0</span></button>
                    <button class="filter-btn" type="button">Disponibles <span class="badge">0</span></button>
                    <button class="filter-btn" type="button">Entregados <span class="badge">1</span></button>
                    <button class="filter-btn" type="button">Cancelados <span class="badge">0</span></button>
                </div>

                <div class="orders-list">
                    <article class="order-card">
                        <div class="order-top">
                            <div>
                                <h2 class="order-title">Pedido #21</h2>
                                <span class="tag tag-pending">Pendiente</span>
                            </div>
                            <div class="order-right">
                                <span class="order-price">$27.000</span>
                                <span class="order-meta">3 productos</span>
                            </div>
                        </div>
                        <div class="order-info-rows">
                            <p class="order-detail-text"><i class="fa-solid fa-location-dot"></i> Consumo en local - Mesa 5</p>
                            <p class="order-detail-text"><i class="fa-regular fa-clock"></i> Hace 3 min</p>
                        </div>
                        <div class="order-bottom">
                            <span class="order-warning-text"><i class="fa-solid fa-circle-info"></i> Disponible cuando esté entregado</span>
                            <div class="order-actions">
                                <button class="btn-outline" type="button"><i class="fa-solid fa-eye"></i> Ver detalle</button>
                                <button class="btn-outline" type="button" disabled><i class="fa-solid fa-rotate-right"></i> Comprar de nuevo</button>
                            </div>
                        </div>
                    </article>

                    <article class="order-card">
                        <div class="order-top">
                            <div>
                                <h2 class="order-title">Pedido #13</h2>
                                <span class="tag tag-delivered">Entregado</span>
                            </div>
                            <div class="order-right">
                                <span class="order-price">$16.000</span>
                                <span class="order-meta">2 productos</span>
                            </div>
                        </div>
                        <div class="order-info-rows">
                            <p class="order-detail-text"><i class="fa-solid fa-bag-shopping"></i> Retiro en local</p>
                            <p class="order-detail-text"><i class="fa-regular fa-clock"></i> Hace 3 días</p>
                        </div>
                        <div class="order-bottom">
                            <span class="order-warning-text"></span>
                            <div class="order-actions">
                                <button class="btn-outline" type="button"><i class="fa-solid fa-eye"></i> Ver detalle</button>
                                <button class="btn-outline" type="button"><i class="fa-solid fa-rotate-right"></i> Comprar de nuevo</button>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="center-footer-action">
                    <a class="btn-continue" href="{{ route('cliente.index') }}"><i class="fa-solid fa-store"></i> Seguir comprando</a>
                </div>
            </section>

            <aside class="info-sidebar">
                <div>
                    <div class="info-header"><i class="fa-solid fa-receipt info-emoji"></i><h2>Tenés 3 pedidos realizados</h2></div>
                    <p class="info-desc"><i class="fa-regular fa-clock"></i> Última actualización: hace 1 min</p>
                    <button class="btn-refresh" type="button" onclick="window.location.reload();"><i class="fa-solid fa-rotate"></i> Refrescar pedidos</button>
                </div>
                <div class="info-footer-illustration">
                    <i class="fa-solid fa-kitchen-set info-emoji"></i>
                    <h3>Te avisaremos cuando tu pedido esté listo para retirar</h3>
                    <p>Presentá tu número de pedido en caja para retirarlo. ¡Gracias!</p>
                </div>
            </aside>
        </div>
    </div>
</main>
@endsection
