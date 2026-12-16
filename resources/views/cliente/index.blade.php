@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cliente.css') }}?v={{ filemtime(public_path('css/cliente.css')) }}">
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
            @include('partials.logout')
        </div>
    </div>
</header>

<main class="cli-layout">
    <aside class="cli-sidebar">
        <div>
            <h1 class="sidebar-titulo">Categorías</h1>

            <ul class="sidebar-lista">
                <li><button type="button" class="sidebar-item category-filter active" data-categoria="*"><i class="fa-solid fa-border-all sidebar-icon"></i> Todas</button></li>
                @foreach ($categorias as $cat)
                    <li><button type="button" class="sidebar-item category-filter" data-categoria="{{ $cat }}"><i class="fa-solid fa-border-all sidebar-icon"></i> {{ $cat }}</button></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h2 class="sidebar-titulo">Rango de precio</h2>
            <span id="precio-maximo-label">Hasta ${{ number_format($precioMaximo, 0, ',', '.') }}</span>

            <input class="sidebar-range"
                type="range"
                min="0"
                max="{{ max($precioMaximo, 1) }}"
                value="{{ max($precioMaximo, 1) }}"
                id="precio-maximo"
            >
        </div>

        <div class="sidebar-promo">
            <i class="fa-solid fa-gift fa-2xl sidebar-promo-icon"></i>

            <h3 class="sidebar-promo-titulo">
                ¡Un buen café te espera!
            </h3>

            <p class="sidebar-promo-texto">Elegí tus favoritos del menú y prepará tu próximo pedido.</p>

        </div>

        <div class="sidebar-section sidebar-horario">
            <h2 class="sidebar-horario-titulo">
                <i class="fa-regular fa-clock"></i>
                Horario del local
            </h2>

            <span class="sidebar-horario-dias">Lunes a Domingos</span>
            <span class="sidebar-horario-horas">09:00 - 18:00</span>

        </div>
    </aside>

    <section class="cli-main">
        <div class="cli-topbar">
            <div class="cli-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input 
                    type="text"
                    id="busqueda-productos"
                    aria-label="Buscar productos"
                    placeholder="Buscar productos..."
                >
            </div>

            <div class="cli-filtros">
                <button class="cli-filtro active" type="button" data-orden="nuevo">Nuevo</button>
                <button class="cli-filtro" type="button" data-orden="precio-desc">Precio mayor</button>
                <button class="cli-filtro" type="button" data-orden="precio-asc">Precio menor</button>
            </div>
        </div>

        <div class="cli-productos-wrapper">
            <button class="cli-arrow cli-arrow-izq" onclick="scrollCarrusel(-1)">&#8249;</button>

            <div id="carrusel" class="cli-productos-grid">
                @foreach ($productos ?? [] as $p)
                    <div class="cli-producto-card" data-id="{{ $p['id'] }}" data-nombre="{{ $p['nombre'] }}" data-categoria="{{ $p['categoria'] }}" data-precio="{{ $p['precio'] }}">
                        <img class="cli-producto-img" 
                            src="{{ $p['imagen'] }}"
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

        {{ $productos->links() }}

        <div class="cli-banner">
            <img class="cli-banner-img" src="{{ asset('assets/banner.jpeg') }}" alt="Promo Mayo">
        </div>

        <div class="cli-features">
            <div class="cli-feature">
                <i class="fa-solid fa-bag-shopping cli-feature-icon"></i>
                <h3>Retiro en el local</h3>
                <p>Hacé tu pedido y consultá su estado</p>
            </div>

            <div class="cli-feature">
                <i class="fa-solid fa-bag-shopping cli-feature-icon"></i>
                <h3>Para llevar</h3>
                <p>Retirá tu pedido sin filas</p>
            </div>

            <div class="cli-feature">
                <i class="fa-solid fa-shield-halved cli-feature-icon"></i>
                <h3>Stock actualizado</h3>
                <p>La disponibilidad se confirma al pedir</p>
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

const catalogo = document.getElementById('carrusel');
const tarjetas = [...catalogo.querySelectorAll('.cli-producto-card')];
const busqueda = document.getElementById('busqueda-productos');
const precioMaximo = document.getElementById('precio-maximo');
const etiquetaPrecio = document.getElementById('precio-maximo-label');
let categoriaSeleccionada = '*';
let ordenSeleccionado = 'nuevo';

function actualizarCatalogo() {
    const texto = busqueda.value.trim().toLocaleLowerCase('es');
    const limite = Number(precioMaximo.value);

    tarjetas.forEach(tarjeta => {
        const coincideCategoria = categoriaSeleccionada === '*' || tarjeta.dataset.categoria === categoriaSeleccionada;
        const coincideTexto = tarjeta.dataset.nombre.toLocaleLowerCase('es').includes(texto);
        tarjeta.hidden = !(coincideCategoria && coincideTexto && Number(tarjeta.dataset.precio) <= limite);
    });

    tarjetas.sort((a, b) => {
        if (ordenSeleccionado === 'precio-desc') return Number(b.dataset.precio) - Number(a.dataset.precio);
        if (ordenSeleccionado === 'precio-asc') return Number(a.dataset.precio) - Number(b.dataset.precio);
        return Number(b.dataset.id) - Number(a.dataset.id);
    }).forEach(tarjeta => catalogo.appendChild(tarjeta));

    etiquetaPrecio.textContent = `Hasta $${limite.toLocaleString('es-AR')}`;
}

document.querySelectorAll('.category-filter').forEach(filtro => {
    filtro.addEventListener('click', () => {
        categoriaSeleccionada = filtro.dataset.categoria;
        document.querySelectorAll('.category-filter').forEach(item => item.classList.toggle('active', item === filtro));
        actualizarCatalogo();
    });
});

document.querySelectorAll('[data-orden]').forEach(boton => {
    boton.addEventListener('click', () => {
        ordenSeleccionado = boton.dataset.orden;
        document.querySelectorAll('[data-orden]').forEach(item => item.classList.toggle('active', item === boton));
        actualizarCatalogo();
    });
});

busqueda.addEventListener('input', actualizarCatalogo);
precioMaximo.addEventListener('input', actualizarCatalogo);
actualizarCatalogo();
</script>
@endsection
