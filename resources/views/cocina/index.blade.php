@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/reportes.css') }}">
@endpush

@section('content')
<nav>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('cliente.index') }}">Productos</a>
        <a href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
        <a href="{{ route('cliente.reportes') }}">Reportes</a>
    </div>

    <div>
        <div>
            <i class="fa-solid fa-circle-user fa-lg"></i>
            <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
            <span>{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </div>

</nav>

<main>
    <div>
        <div>
            <div>
                <div>
                    <i class="fa-solid fa-comment-dots"></i>
                    <h1>Reportes</h1>
                    <p>Envianos tu consulta, sugerencia o incidencia</p>
                </div>
            </div>

            <div>
                <aside>
                    <div>
                        <i class="fa-solid fa-comments"></i>
                        <h2>Tu opinión nos importa</h2>
                    </div>
                    <p>Contanos cómo podemos mejorar tu experiencia en <strong>PUNTO CAFÉ</strong></p>
                    <div>
                        <i class="fa-solid fa-shield-halved"></i>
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
                            <i class="fa-solid fa-user"></i>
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
                            <i class="fa-solid fa-user"></i>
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
                            <i class="fa-solid fa-envelope"></i>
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
                            <i class="fa-solid fa-pen-to-square"></i>
                            <textarea 
                                id="reporte" 
                                name="reporte" 
                                placeholder="Contanos tu consulta, sugerencia o incidencia..." 
                                rows="3"
                            >{{ old('reporte') }}</textarea>
                        </div>
                    </div>

                    <button type="submit">
                        <i class="fa-solid fa-paper-plane"></i> Enviar reporte
                    </button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div>
            <i class="fa-solid fa-headset fa-2xl"></i>
            <div>
                <h3>¿Necesitas ayuda inmediata?</h3>
                <p>Contactanos por nuestras redes o escribinos a <a href="mailto:puntocafe@gmail.com">puntocafe@gmail.com</a></p>
            </div>
        </div>
    </footer>
</main>
@endsection