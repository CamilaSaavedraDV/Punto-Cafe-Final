<nav>
    <a>
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('encargado.index') }}">Reportes</a>
        <a href="{{ route('encargado.index') }}">Stock</a>
        <a href="{{ route('encargado.menu') }}">Menú</a>
    </div>

    <div>
        <div>
            <span><!-- Icono estado --></span>
            <span>Abierto ahora</span>
        </div>

        <div>
            <div>
                <!-- Icono usuario -->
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

            <span><!-- Icono reportes --></span>
            <div>

                <h1>Reportes</h1>

                <div>
                    <span>
                        <span><!-- Icono --></span>
                        Leído
                    </span>

                    <span>
                        <span><!-- Icono --></span>
                        Pendiente
                    </span>

                </div>
            </div>
        </header>

        <div>

            @forelse ($reportes ?? [] as $reporte)
                <article>
                    <header>
                        <div>
                            <!-- Icono usuario -->
                        </div>

                        <span class="{{ $reporte['estado'] }}"></span>
                    </header>

                    <h2>{{ $reporte['nombre'] }}</h2>

                    <p>{{ $reporte['mensaje'] }}</p>

                    <footer>
                        <button type="button" onclick="toggleEmail({{ $loop->index }})">
                            Contactar
                        </button>

                        <span id="email-{{ $loop->index }}" style="display:none">
                            <!-- Icono email -->
                            {{ $reporte['email'] }}
                        </span>
                    </footer>
                </article>
            @empty
                <div>No hay reportes para mostrar.</div>
            @endforelse
        </div>

    </section>

    <aside>
        <section>
            <div>

                <span><!-- Icono aviso --></span>

                <div>
                    <h2>Recordá responder todos los reportes</h2>

                    <p>Es importante que los clientes se sientan escuchados para mejorar su experiencia.</p>
                </div>
            </div>
        </section>

        <section>
            <header>

                <div>
                    <span><!-- Icono stock --></span>
                    <h2>Stock general</h2>
                </div>

                <div>

                    <span><!-- Icono búsqueda --></span>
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
                            <span><!-- Icono producto --></span>

                            <div>
                                <h3>{{ $item['nombre'] }}</h3>
                                <span>x{{ $item['cantidad'] }}</span>
                            </div>
                        </div>

                        <div>
                            <button type="button">
                                <!-- Icono editar -->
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
                    <div>No hay items en el stock.</div>
                @endforelse

            </div>

            <footer>

                <button>
                    Actualizar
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