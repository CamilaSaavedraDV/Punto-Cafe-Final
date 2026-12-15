@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/reportes.css') }}">
@endpush

@section('content')
<header class="main-header"><nav class="header-container">
    <a class="logo" href="{{ route('cliente.index') }}">
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div class="navbar-center">
        <a class="nav-link" href="{{ route('cliente.index') }}">Productos</a>
        <a class="nav-link" href="{{ route('cliente.mispedidos') }}">Mis pedidos</a>
        <a class="nav-link active" href="{{ route('cliente.reportes') }}">Reportes</a>
    </div>

    <div class="navbar-right">
        <div class="user-info">
            <i class="fa-solid fa-circle-user fa-lg user-avatar"></i>
            <span>Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
            <span>{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
    </div>

</nav></header>

<main class="page">
    <div class="panel">
        <div class="panel-content-wrapper">
            <div class="panel-left-content">
                <div class="panel-header">
                    <i class="fa-solid fa-comment-dots panel-icon"></i>
                    <h1 class="panel-title">Reportes</h1>
                    <p class="panel-subtitle">Envianos tu consulta, sugerencia o incidencia</p>
                </div>

                <div class="form-card">
                <aside class="info-sidebar">
                    <div class="info-header">
                        <i class="fa-solid fa-comments info-emoji"></i>
                        <h2>Tu opinión nos importa</h2>
                    </div>
                    <p class="info-desc">Contanos cómo podemos mejorar tu experiencia en <strong>PUNTO CAFÉ</strong></p>
                    <div class="info-footer">
                        <i class="fa-solid fa-shield-halved"></i>
                        <p>Tus datos están protegidos y serán usados únicamente para responderte.</p>
                    </div>
                </aside>

                <form class="report-form" action="{{ route('cliente.reportes.store') }}" method="POST" novalidate>
                    @csrf

                    <div class="form-group">
                        <label for="nombre">Nombre</label>
                        @error('nombre')
                            <span>* {{ $message }}</span>
                        @enderror

                        <div class="input-wrapper">
                            <i class="fa-solid fa-user input-emoji"></i>
                            <input class="form-control"
                                type="text" 
                                id="nombre" 
                                name="nombre" 
                                placeholder="Escribí tu nombre" 
                                value="{{ old('nombre') }}"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="apellido">Apellido</label>
                        @error('apellido')
                            <span>* {{ $message }}</span>
                        @enderror

                        <div class="input-wrapper">
                            <i class="fa-solid fa-user input-emoji"></i>
                            <input class="form-control"
                                type="text" 
                                id="apellido" 
                                name="apellido" 
                                placeholder="Escribí tu apellido" 
                                value="{{ old('apellido') }}"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        @error('email')
                            <span>* {{ $message }}</span>
                        @enderror
                        
                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope input-emoji"></i>
                            <input class="form-control"
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="Escribí tu email" 
                                value="{{ old('email') }}"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reporte">Reporte</label>
                        @error('reporte')
                            <span>* {{ $message }}</span>
                        @enderror
                        <div class="input-wrapper alignment-top">
                            <i class="fa-solid fa-pen-to-square input-emoji"></i>
                            <textarea class="form-control"
                                id="reporte" 
                                name="reporte" 
                                placeholder="Contanos tu consulta, sugerencia o incidencia..." 
                                rows="3"
                            >{{ old('reporte') }}</textarea>
                        </div>
                    </div>

                    <button class="btn-submit" type="submit">
                        <i class="fa-solid fa-paper-plane"></i> Enviar reporte
                    </button>
                </form>
                </div>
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