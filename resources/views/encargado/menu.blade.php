@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/encargado.css') }}">
@endpush

@section('content')

<nav>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('encargado.index') }}">Reportes</a>
        <a href="{{ route('encargado.index') }}">Stock</a>
        <a href="{{ route('encargado.menu') }}">Menú</a>
    </div>

    <div>
        <span>
            <span><i class="fa-solid fa-circle text-success"></i></span>
            Abierto ahora
        </span>

        <div>

            <div><i class="fa-solid fa-circle-user fa-lg"></i></div>

            <div>
                <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Encargado' }}</span>
                <span>{{ $usuarioLogueado['rol'] ?? 'ENCARGADO' }}</span>
            </div>
        </div>
    </div>
</nav>

<main>
    <section>
        <header>
            <span><i class="fa-solid fa-book-open fa-2xl"></i></span>
            <div>
                <h2>Menú</h2>
                <p>Mantené actualizado el menú con sus precios.</p>
            </div>

        </header>

        <hr>

        @foreach ($menu ?? [] as $categoria => $data)
            <section>
                <header>
                    <span><i class="fa-solid fa-layer-group"></i></span>
                    <h3>{{ $categoria }}</h3>
                </header>

                <div>
                    @foreach ($data['productos'] as $producto)
                        <article>
                            <img src="{{ $producto['imagen'] }}" alt="{{ $producto['nombre'] }}">

                            <div>
                                <h4>{{ $producto['nombre'] }}</h4>
                                <p>{{ $producto['descripcion'] }}</p>
                                <span>${{ number_format($producto['precio'], 0, ',', '.') }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endforeach

    </section>

    <section>

        <div>

            <span><i class="fa-solid fa-circle-info"></i></span>

            <div>
                <h3>Recordá mantener el menú actualizado</h3>
                <p>Mantené el menú al día para evitar faltantes y mejorar la experiencia.</p>
            </div>

        </div>

        <button onclick="abrirModal('modal-edit')">
           <i class="fa-solid fa-pen-to-square"></i> Actualizar menú
        </button>

    </section>

    <button onclick="abrirModal('modal-create')">
        <i class="fa-solid fa-plus"></i> Agregar producto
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
@endsection