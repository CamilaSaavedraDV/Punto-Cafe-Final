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
        <a class="active" href="{{ route('encargado.index') }}">Reportes</a>
        <a href="{{ route('encargado.index') }}#stock-general">Stock</a>
        <a href="{{ route('encargado.menu') }}">Menú</a>
    </div>

    <div class="enc-navbar-right">
        <div class="enc-status">
            <span><i class="fa-solid fa-circle text-success"></i></span>
            <span>Abierto ahora</span>
        </div>
        @include('partials.logout')

        <div class="enc-user-info">
            <div class="enc-user-avatar">
                <i class="fa-solid fa-circle-user fa-lg"></i>   
            </div>

            <div class="enc-user-text">
                <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Encargado' }}</span>
                <span>{{ $usuarioLogueado['rol'] ?? 'ENCARGADO' }}</span>
            </div>
        </div>
    </div>
</nav>

<main class="enc-page">
    <section class="enc-section">
        <header class="enc-section-header">

            <span class="enc-section-icon"><i class="fa-solid fa-clipboard-list"></i></span>
            <div>

                <h1>Reportes</h1>
                <div class="enc-legend">
                    <span class="enc-legend-item">
                        <i class="enc-dot enc-dot-green"></i>
                        <i class="fa-solid fa-envelope-open text-muted"></i> Leído
                    </span>

                    <span class="enc-legend-item">
                        <i class="enc-dot enc-dot-blue"></i>
                        <i class="fa-solid fa-envelope text-warning"></i> Pendiente
                    </span>
                </div>
            </div>
        </header>

        <div class="enc-reportes-grid">

            @forelse ($reportes ?? [] as $reporte)
                <article class="enc-reporte-card">
                    <header class="enc-reporte-top">
                        <div class="enc-reporte-avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <span class="enc-estado-dot {{ $reporte['estado'] === 'atendido' ? 'estado-atendido' : 'estado-pendiente' }}" aria-label="{{ $reporte['estado'] }}"></span>
                    </header>

                    <h2 class="enc-reporte-nombre">{{ $reporte['nombre'] }}</h2>

                    <p class="enc-reporte-mensaje">{{ $reporte['mensaje'] }}</p>

                    <footer class="enc-reporte-actions">
                        <button class="btn-contactar" type="button" onclick="toggleEmail({{ $loop->index }})">
                           <i class="fa-solid fa-paper-plane"></i> Contactar
                        </button>

                        @if ($reporte['estado'] !== 'atendido')
                            <form method="POST" action="{{ route('encargado.reportes.atender', $reporte['id']) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn-contactar" type="submit">
                                    <i class="fa-solid fa-check"></i> Marcar atendido
                                </button>
                            </form>
                        @endif

                        <span class="enc-email" id="email-{{ $loop->index }}" style="display:none">
                            <i class="fa-solid fa-envelope"></i>
                            {{ $reporte['email'] }}
                        </span>
                    </footer>
                </article>
            @empty
                <div class="enc-empty"><i class="fa-solid fa-inbox"></i>No hay reportes para mostrar.</div>
            @endforelse
        </div>

        {{ $reportes->links() }}

    </section>

    <aside class="enc-sidebar">
        <section class="enc-aviso">
            <div class="enc-aviso-izq">

                <span class="enc-aviso-icon"><i class="fa-solid fa-lightbulb"></i></span>

                <div>
                    <h2 class="enc-aviso-titulo">Recordá responder todos los reportes</h2>

                    <p class="enc-aviso-sub">Es importante que los clientes se sientan escuchados para mejorar su experiencia.</p>
                </div>
            </div>
        </section>

        <section class="enc-section" id="stock-general">
            <header class="enc-stock-header">

                <div class="enc-stock-title">
                    <span><i class="fa-solid fa-boxes-stacked"></i></span>
                    <h2>Stock general</h2>
                </div>

                <div class="enc-stock-search">

                    <span><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input
                        type="text"
                        id="stock-buscador"
                        placeholder="Buscar productos..."
                    >

                </div>

            </header>

            <div class="enc-stock-grid">

                @forelse ($stock ?? [] as $item)
                    <article class="enc-stock-item stock-item">
                        <div>
                            <span class="enc-stock-icono"><i class="fa-solid fa-box"></i></span>

                            <div>
                                <h3 class="enc-stock-nombre">{{ $item['nombre'] }}</h3>
                                <span class="enc-stock-cantidad">x{{ $item['stock'] }}</span>
                            </div>
                        </div>

                        <div class="enc-stock-edicion" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <form method="POST" action="{{ route('encargado.menu.update', $item['id']) }}" style="display:flex;align-items:center;gap:6px;">
                                @csrf
                                @method('PUT')
                                <label for="stock-{{ $item['id'] }}" class="visually-hidden">Cantidad de {{ $item['nombre'] }}</label>
                                <input id="stock-{{ $item['id'] }}" type="number" name="stock" min="0" step="1" value="{{ $item['stock'] }}" style="width:75px;padding:6px;border:1px solid #ccc;border-radius:6px;">
                                <button type="submit" class="btn-contactar" title="Guardar stock"><i class="fa-solid fa-floppy-disk"></i> Guardar</button>
                            </form>
                            <span class="enc-nivel {{ match($item['nivel']) {
                                'bueno'   => 'nivel-bueno',
                                'bajo'    => 'nivel-bajo',
                                'critico' => 'nivel-critico',
                                default   => ''
                            } }}">
                                {{ match($item['nivel']) {
                                    'bueno'   => 'Buen nivel',
                                    'bajo'    => 'Stock bajo',
                                    'critico' => 'Stock crítico',
                                    default   => $item['nivel']
                                } }}
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="enc-empty"><i class="fa-solid fa-circle-info"></i>No hay items en el stock.</div>
                @endforelse

            </div>

            {{ $stock->links() }}

        </section>
    </aside>
</main>


<script>
function toggleEmail(i) {

    const el = document.getElementById('email-' + i);

    el.style.display =
        el.style.display === 'none'
            ? 'flex'
            : 'none';

}

const stockBuscador = document.getElementById('stock-buscador');
stockBuscador.addEventListener('input', () => {
    const busqueda = stockBuscador.value.trim().toLocaleLowerCase('es');
    document.querySelectorAll('.stock-item').forEach(item => {
        item.hidden = !item.textContent.toLocaleLowerCase('es').includes(busqueda);
    });
});
</script>
@endsection
