@extends('layouts.app')

@section('content')
<nav class="navbar">
    <a class="navbar-brand" href="{{ route('login') }}">
        <span class="brand-icon"><i class="fa-solid fa-mug-hot"></i></span>
        <span class="brand-text"><span class="brand-name">PUNTO CAFÉ</span><span class="brand-sub">CAFETERÍA</span></span>
    </a>
    <a class="navbar-login" href="{{ route('login') }}">Iniciar sesión</a>
</nav>
<main class="main">
    <div class="card">
        <div class="card-header">
            <div class="card-logo"><i class="fa-solid fa-mug-hot"></i></div>
            <div class="card-brand">PUNTO CAFÉ</div>
            <h1 class="card-title">Crear cuenta</h1>
            <p class="card-subtitle">Registrate para realizar pedidos</p>
        </div>
        <form method="POST" action="{{ route('signup.post') }}" class="auth-form" autocomplete="off">
            @csrf
            <div class="form-group">
                <label class="form-label" for="nombre">Nombre y apellido</label>
                @error('nombre')
                    <span class="form-required">* {{ $message }}</span>
                @enderror
                <div class="input-wrapper">
                    <input class="form-control" id="nombre" type="text" name="nombre" placeholder="Ingresa tu nombre y apellido" value="{{ old('nombre') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="telefono">Teléfono</label>
                @error('telefono')
                    <span class="form-required">* {{ $message }}</span>
                @enderror
                <div class="input-wrapper">
                    <input class="form-control" id="telefono" type="tel" name="telefono" placeholder="Ingresa tu teléfono de contacto" value="{{ old('telefono') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                @error('email')
                    <span class="form-required">* {{ $message }}</span>
                @enderror
                <div class="input-wrapper">
                    <input class="form-control" id="email" type="email" name="email" placeholder="Ingresa tu email" value="{{ old('email') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="direccion">Dirección</label>
                @error('direccion')
                    <span class="form-required">* {{ $message }}</span>
                @enderror
                <div class="input-wrapper">
                    <input class="form-control" id="direccion" type="text" name="direccion" placeholder="Ingresa tu dirección" value="{{ old('direccion') }}">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Contraseña</label>
                @error('password')
                    <span class="form-required">* {{ $message }}</span>
                @enderror
                <div class="input-wrapper">
                    <input class="form-control" id="password" type="password" name="password" placeholder="Creá una contraseña">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">Repetir contraseña</label>
                @error('password_confirmation')
                    <span class="form-required">* {{ $message }}</span>
                @enderror
                <div class="input-wrapper">
                    <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" placeholder="Repetí la contraseña">
                </div>
            </div>
            <button class="btn-primary" type="submit">Registrarse</button>
            <div class="divider"><div class="divider-line"></div><div class="divider-dot"></div><div class="divider-line"></div></div>
            <div class="card-footer">¿Ya tenes cuenta? <a href="{{ route('login') }}">Iniciar sesión</a></div>
        </form>
    </div>
</main>
@endsection
