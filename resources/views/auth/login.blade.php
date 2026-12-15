@extends('layouts.app')

@section('content')
<nav class="navbar">
    <a class="navbar-brand" href="{{ route('login') }}">
        <span class="brand-icon"><i class="fa-solid fa-mug-hot"></i></span>
        <span class="brand-text"><span class="brand-name">PUNTO CAFÉ</span><span class="brand-sub">CAFETERÍA</span></span>
    </a>
    <a class="navbar-login" href="{{ route('signup') }}">Registrarse</a>
</nav>
<main class="main">
    <div class="card">
        <div class="card-header">
            <div class="card-logo"><i class="fa-solid fa-mug-hot"></i></div>
            <div class="card-brand">PUNTO CAFÉ</div>
            <h1 class="card-title">Iniciar sesión</h1>
            <p class="card-subtitle">Ingresá para acceder al sistema</p>
        </div>
        <form method="POST" action="{{ route('login.post') }}" class="auth-form">
            @csrf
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
                <label class="form-label" for="password">Contraseña</label>
                @error('password')
                    <span class="form-required">* {{ $message }}</span>
                @enderror
                <div class="input-wrapper">
                    <input class="form-control" id="password" type="password" name="password" placeholder="Ingresa tu contraseña">
                </div>
            </div>
            <button class="btn-primary" type="submit">Iniciar sesión</button>
            <div class="divider"><div class="divider-line"></div><div class="divider-dot"></div><div class="divider-line"></div></div>
            <div class="card-footer">¿No tenes cuenta? <a href="{{ route('signup') }}">Registrarse</a></div>
        </form>
    </div>
</main>
@endsection
