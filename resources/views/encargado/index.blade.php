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
        <div>
            <span><i class="fa-solid fa-circle text-success"></i></span>
            <span>Abierto ahora</span>
        </div>

        <div>
            <div>
                <i class="fa-solid fa-circle-user fa-lg"></i>   
            </div>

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

            <span><i class="fa-solid fa-clipboard-list"></span>
            <div>

                <h1>Reportes</h1>
                <div>
                    <span>
                        <i class="fa-solid fa-envelope-open text-muted"></i> Leído
                    </span>

                    <span>
                        <i class="fa-solid fa-envelope text-warning"></i> Pendiente
                    </span>
                </div>
            </div>
        </header>

        <div>

            @forelse ($reportes ?? [] as $reporte)
                <article>
                    <header>
                        <div>
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <span class="{{ $reporte['estado'] }}"><i class="fa-solid fa-circle"></i></span>
                    </header>

                    <h2>{{ $reporte['nombre'] }}</h2>

                    <p>{{ $reporte['mensaje'] }}</p>

                    <footer>
                        <button type="button" onclick="toggleEmail({{ $loop->index }})">
                           <i class="fa-solid fa-paper-plane"></i> Contactar
                        </button>

                        <span id="email-{{ $loop->index }}" style="display:none">
                            <i class="fa-solid fa-envelope"></i>
                            {{ $reporte['email'] }}
                        </span>
                    </footer>
                </article>
            @empty
                <div><i class="fa-solid fa-inbox"></i>No hay reportes para mostrar.</div>
            @endforelse
        </div>

    </section>

    <aside>
        <section>
            <div>

                <span><i class="fa-solid fa-lightbulb"></i></span>

                <div>
                    <h2>Recordá responder todos los reportes</h2>

                    <p>Es importante que los clientes se sientan escuchados para mejorar su experiencia.</p>
                </div>
            </div>
        </section>

        <section>
            <header>

                <div>
                    <span><i class="fa-solid fa-boxes-stacked"></i></span>
                    <h2>Stock general</h2>
                </div>

                <div>

                    <span><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input
                        type="text"
                        placeholder="Buscar productos..."
                    >

                </div>

            </header>

            <div>

                @forelse ($stock ?? [] as $item)
                    <article>
                        <div>
                            <span><i class="fa-solid fa-box"></span>

                            <div>
                                <h3>{{ $item['nombre'] }}</h3>
                                <span>x{{ $item['cantidad'] }}</span>
                            </div>
                        </div>

                        <div>
                            <button type="button">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            <span class="{{ match($item['nivel']) {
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
                    <div><i class="fa-solid fa-circle-info"></i>No hay items en el stock.</div>
                @endforelse

            </div>

            <footer>

                <button>
                    <i class="fa-solid fa-rotate-right">Actualizar
                </button>

            </footer>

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
</script>
@endsection