@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cliente.css') }}">
@endpush

@section('content')
<header class="main-header">
    <div class="header-container">
        <a class="logo" href="{{ route('cliente.index') }}">
            <i class="fa-solid fa-mug-hot"></i>
            <span>PUNTO CAFÉ</span>
        </a>

        <nav class="navbar-center">
            <a class="nav-link active" href="{{ route('cliente.index') }}">Productos</a>
            <a class="nav-link" href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
            <a class="nav-link" href="{{ route('cliente.reportes') }}">Reportes</a>
        </nav>

        <div class="navbar-right">
            <div class="status-badge">
                <span class="status-dot"></span>
                Abierto ahora
            </div>

            <a class="carrito-btn cart-icon" href="{{ route('cliente.carrito') }}">
                <i class="fa-solid fa-cart-shopping"></i>
                @if (($totalItems ?? 0) > 0)
                    <span>{{ $totalItems }}</span>
                @endif
            </a>

            <div class="user-info">
                <div class="user-avatar">
                    <i class="fa-solid fa-circle-user fa-lg"></i>
                </div>
                <div class="user-text">
                    <span class="user-name">Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
                    <span class="user-role">{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
                </div>
                <i class="fa-solid fa-chevron-down"></i>
            </div>
        </div>
    </div>
</header>

<main class="cli-layout">
    <aside class="cli-sidebar">
        <div>
            <h1 class="sidebar-titulo">Categorías</h1>

            <ul class="sidebar-lista">
                @foreach ($categorias as $cat)
                    <li class="sidebar-item">
                        <i class="fa-solid fa-border-all sidebar-icon"></i>
                        {{ $cat }}
                    </li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="sidebar-titulo">Rango de precio</h2>
            <span>$0 - $15.000</span>

            <input class="sidebar-range"
                type="range"
                min="0"
                max="15000"
                value="15000"
            >
        </div>

        <div class="sidebar-promo">
            <i class="fa-solid fa-gift fa-2xl sidebar-promo-icon"></i>

            <h3 class="sidebar-promo-titulo">
                ¡Invitá a tus amigos!
            </h3>

            <p class="sidebar-promo-texto">Compartí <strong>PUNTO CAFÉ</strong> y ganaté descuentos exclusivos.</p>

            <button class="sidebar-promo-btn"><i class="fa-solid fa-share-nodes"></i>Invitar ahora</button>
        </div>

        <div class="sidebar-section sidebar-horario">
            <h2 class="sidebar-horario-titulo">
                <i class="fa-regular fa-clock"></i>
                Horario del local
            </h2>

            <span class="sidebar-horario-dias">Lunes a Domingos</span>
            <span class="sidebar-horario-horas">09:00 - 18:00</span>

            <p class="sidebar-horario-nota">No se pueden realizar pedidos fuera del horario de atención.</p>
        </div>
    </aside>

    <section class="cli-main">
        <div class="cli-topbar">
            <div class="cli-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input 
                    type="text"
                    placeholder="Buscar productos..."
                >
            </div>

            <div class="cli-filtros">
                <button class="cli-filtro active">Nuevo</button>
                <button class="cli-filtro">Precio mayor</button>
                <button class="cli-filtro">Precio menor</button>
                <button class="cli-filtro">Rating</button>
            </div>
        </div>

        <div class="cli-productos-wrapper">
            <button class="cli-arrow cli-arrow-izq" onclick="scrollCarrusel(-1)">&#8249;</button>

            <div id="carrusel" class="cli-productos-grid">
                @foreach ($productos ?? [] as $p)
                    <div class="cli-producto-card">
                        <img class="cli-producto-img" 
                            src="{{ str_starts_with($p['imagen'], 'http') ? $p['imagen'] : asset($p['imagen']) }}" 
                            alt="{{ $p['nombre'] }}">
                        <h3 class="cli-producto-nombre">{{ $p['nombre'] }}</h3>
                        <span class="cli-producto-precio">${{ number_format($p['precio'], 0, ',', '.') }}</span>

                        <form method="POST" action="{{ route('cliente.carrito.agregar') }}">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $p['id'] }}">
                            <button class="cli-btn-agregar" type="submit">Agregar <i class="fa-solid fa-plus"></i></button>
                        </form>
                    </div>
                @endforeach
            </div>

            <button class="cli-arrow cli-arrow-der" onclick="scrollCarrusel(1)">&#8250;</button>
        </div>

        <div class="cli-banner">
            <img class="cli-banner-img" src="{{ asset('assets/banner.jpeg') }}" alt="Promo Mayo">
        </div>

        <div class="cli-features">
            <div class="cli-feature">
                <i class="fa-solid fa-motorcycle cli-feature-icon"></i>
                <h3>Delivery rápido</h3>
                <p>Recibí tu pedido en 30 - 45 min</p>
            </div>

            <div class="cli-feature">
                <i class="fa-solid fa-bag-shopping cli-feature-icon"></i>
                <h3>Para llevar</h3>
                <p>Retirá tu pedido sin filas</p>
            </div>

            <div class="cli-feature">
                <i class="fa-solid fa-shield-halved cli-feature-icon"></i>
                <h3>Pago seguro</h3>
                <p>Múltiples métodos de pago</p>
            </div>

            <div class="cli-feature">
                <i class="fa-solid fa-wheat-awn cli-feature-icon"></i>
                <h3>Productos frescos</h3>
                <p>Ingredientes de calidad todos los días</p>
            </div>
        </div>
    </section>
</main>

<script>
function scrollCarrusel(dir) {
    const c = document.getElementById('carrusel');
    c.scrollBy({
        left: dir * 200,
        behavior: 'smooth'
    });
}
</script>
@endsection