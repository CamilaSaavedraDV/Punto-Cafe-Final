@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/reportes.css') }}?v={{ filemtime(public_path('css/reportes.css')) }}">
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
            <div class="user-avatar"><i class="fa-solid fa-user"></i></div>
            <div class="user-text">
                <span class="user-name">Hola, {{ $usuarioLogueado['nombre'] ?? 'Usuario' }}</span>
                <span class="user-role">{{ $usuarioLogueado['rol'] ?? 'CLIENTE' }}</span>
            </div>
        </div>
        @include('partials.logout')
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

                <form class="report-form" action="{{ route('cliente.reportes.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="mensaje">Reporte</label>
                        @error('mensaje')
                            <span>* {{ $message }}</span>
                        @enderror
                        <div class="input-wrapper alignment-top">
                            <i class="fa-solid fa-pen-to-square input-emoji"></i>
                            <textarea class="form-control"
                                id="mensaje"
                                name="mensaje"
                                placeholder="Contanos tu consulta, sugerencia o incidencia..." 
                                rows="3"
                                maxlength="1000"
                                required
                            >{{ old('mensaje') }}</textarea>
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

    <footer class="help-footer">
        <div class="help-content">
            <i class="fa-solid fa-headset help-emoji"></i>
            <div>
                <h3>¿Necesitas ayuda inmediata?</h3>
                <p>Contactanos por nuestras redes o escribinos a <a href="mailto:puntocafe@gmail.com">puntocafe@gmail.com</a></p>
            </div>
        </div>
    </footer>
</main>
@endsection
