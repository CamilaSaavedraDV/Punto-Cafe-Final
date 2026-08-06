<nav>
    <a>
        <!-- Icono marca -->
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('cliente.index') }}">Productos</a>
        <a href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
        <a href="{{ route('cliente.reportes') }}">Reportes</a>
    </div>

    <div>
        <div>
            <!-- Icono usuario -->
            <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
            <span>{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
            <!-- Icono desplegable -->
        </div>
    </div>

</nav>

<main>
    <div>
        <div>
            <div>
                <div>
                    <!-- Icono reporte -->
                    <h1>Reportes</h1>
                    <p>Envianos tu consulta, sugerencia o incidencia</p>
                </div>
            </div>

            <div>
                <aside>
                    <div>
                        <!-- Emoji charla -->
                        <h2>Tu opinión nos importa</h2>
                    </div>
                    <p>Contanos cómo podemos mejorar tu experiencia en <strong>PUNTO CAFÉ</strong></p>
                    <div>
                        <!-- Icono check -->
                        <p>Tus datos están protegidos y serán usados únicamente para responderte.</p>
                    </div>
                </aside>

                <form action="{{ route('cliente.reportes.store') }}" method="POST" novalidate>
                    @csrf

                    <div>
                        <label for="nombre">Nombre</label>
                        @error('nombre')
                            <span>* {{ $message }}</span>
                        @enderror

                        <div>
                            <!-- Icono persona -->
                            <input 
                                type="text" 
                                id="nombre" 
                                name="nombre" 
                                placeholder="Escribí tu nombre" 
                                value="{{ old('nombre') }}"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="apellido">Apellido</label>
                        @error('apellido')
                            <span>* {{ $message }}</span>
                        @enderror

                        <div>
                            <!-- Icono persona -->
                            <input 
                                type="text" 
                                id="apellido" 
                                name="apellido" 
                                placeholder="Escribí tu apellido" 
                                value="{{ old('apellido') }}"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="email">Email</label>
                        @error('email')
                            <span>* {{ $message }}</span>
                        @enderror
                        
                        <div>
                            <!-- Icono mail -->
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="Escribí tu email" 
                                value="{{ old('email') }}"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="reporte">Reporte</label>
                        @error('reporte')
                            <span>* {{ $message }}</span>
                        @enderror
                        <div>
                            <!-- Icono mensaje -->
                            <textarea 
                                id="reporte" 
                                name="reporte" 
                                placeholder="Contanos tu consulta, sugerencia o incidencia..." 
                                rows="3"
                            >{{ old('reporte') }}</textarea>
                        </div>
                    </div>

                    <button type="submit">
                        <!-- Icono envio --> Enviar reporte
                    </button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div>
            <!-- Icono auriculares -->
            <div>
                <h3>¿Necesitas ayuda inmediata?</h3>
                <p>Contactanos por nuestras redes o escribinos a <a href="mailto:puntocafe@gmail.com">puntocafe@gmail.com</a></p>
            </div>
        </div>
    </footer>
</main>