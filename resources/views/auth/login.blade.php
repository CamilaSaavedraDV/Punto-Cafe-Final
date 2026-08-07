@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ resources('css/styles.css') }}">
@endpush

@section('content')
<nav>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>
        
    <a href="{{ route('signup') }}">
        Registrarse
    </a>
</nav>

<main>
    <div>
        <div>
            <div>PUNTO CAFÉ</div>
            <h1>Iniciar sesión</h1>
            <p>Ingresá para acceder al sistema</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}"> 
            @csrf

            <div>
                <label for="email">Email</label>
                
                @error('email')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="Ingresa tu email"
                        value="{{ old('email') }}"
                    >
                </div>
            </div>

            <div>
                <label for="password">Contraseña</label>

                @error('password')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Ingresa tu contraseña"
                    >
                </div>
            </div>

            <button type="submit">Iniciar sesión</button>

            <div class="divider">
                <div class="divider-line"></div>
                <div class="divider-dot"></div>
                <div class="divider-line"></div>
            </div>

            <div>
                ¿No tenes cuenta? <a href="{{ route('signup') }}">Registrarse</a>
            </div>

        </form>
    </div>
</main>     
@endsection