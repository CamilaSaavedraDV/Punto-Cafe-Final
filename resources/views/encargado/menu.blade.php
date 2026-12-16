@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/encargado.css') }}?v={{ filemtime(public_path('css/encargado.css')) }}">
@endpush

@section('content')

<nav class="enc-navbar">
    <a class="enc-brand">
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div class="enc-nav-links">
        <a href="{{ route('encargado.index') }}">Reportes</a>
        <a href="{{ route('encargado.index') }}#stock-general">Stock</a>
        <a class="active" href="{{ route('encargado.menu') }}">Menú</a>
    </div>

    <div class="enc-navbar-right">
        <span class="enc-status">
            <span><i class="fa-solid fa-circle text-success"></i></span>
            Abierto ahora
        </span>

        <div class="enc-user-info">

            <div class="enc-user-avatar"><i class="fa-solid fa-circle-user fa-lg"></i></div>

            <div class="enc-user-text">
                <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Encargado' }}</span>
                <span>{{ $usuarioLogueado['rol'] ?? 'ENCARGADO' }}</span>
            </div>
        </div>
        @include('partials.logout')
    </div>
</nav>

<main class="enc-page enc-menu-page">
    <section class="enc-section">
        <header class="menu-header">
            <span class="menu-header-icon"><i class="fa-solid fa-book-open"></i></span>
            <div>
                <h2>Menú</h2>
                <p>Mantené actualizado el menú con sus precios.</p>
            </div>

        </header>

        <hr class="menu-divider">

        <div class="menu-categorias">
        @foreach ($menu ?? [] as $categoria => $data)
            <section class="menu-categoria">
                <header class="menu-categoria-titulo">
                    <span><i class="fa-solid fa-layer-group"></i></span>
                    <h3>{{ $categoria }}</h3>
                </header>

                <div class="menu-productos">
                    @foreach ($data as $producto)
                        <article class="menu-producto">
                            @if ($producto->imagen)
                                <img class="menu-producto-img" src="{{ asset('assets/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
                            @endif

                            <div class="menu-producto-info">
                                <h4 class="menu-producto-nombre">{{ $producto->nombre }}</h4>
                                <p class="menu-producto-desc">{{ $producto->descripcion }}</p>
                                <span class="menu-producto-precio">${{ number_format($producto->precio, 0, ',', '.') }}</span>
                                <small class="menu-producto-stock">Stock: {{ $producto->stock }} · {{ $producto->activo ? 'Activo' : 'Inactivo' }}</small>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach
        </div>

        {{ $paginadorProductos->links() }}

    </section>

    <section class="enc-aviso enc-aviso-row">

        <div class="enc-aviso-izq">

            <span class="enc-aviso-icon"><i class="fa-solid fa-circle-info"></i></span>

            <div>
                <h3 class="enc-aviso-titulo">Recordá mantener el menú actualizado</h3>
                <p class="enc-aviso-sub">Mantené el menú al día para evitar faltantes y mejorar la experiencia.</p>
            </div>

        </div>

        <button class="btn-actualizar-menu" onclick="abrirModal('modal-edit')">
           <i class="fa-solid fa-pen-to-square"></i> Actualizar menú
        </button>

    </section>

    <button class="btn-agregar-menu" aria-label="Agregar producto" title="Agregar producto" onclick="abrirModal('modal-create')">
        <i class="fa-solid fa-plus"></i>
    </button>

</main>


{{-- Modales de administración del menú --}}
@include('encargado.partials.modal-create')
@include('encargado.partials.modal-edit')

<script>
function abrirModal(id) {
    document.getElementById(id).style.display = "flex";
}

function cerrarModal(id) {
    document.getElementById(id).style.display = "none";
}

document.querySelectorAll("[id^='modal-']").forEach(modal => {
    modal.addEventListener("click", function (e) {
        if (e.target === this) {
            cerrarModal(this.id);
        }
    });
});
</script>
@if (old('producto_id'))
    <script>abrirModal('modal-edit');</script>
@elseif ($errors->any())
    <script>abrirModal('modal-create');</script>
@endif
@endsection