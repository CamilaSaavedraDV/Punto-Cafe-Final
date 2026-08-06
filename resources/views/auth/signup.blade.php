@extends('layouts.app')

@section('content')
<nav>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <a href="{{ route('login') }}"> 
        Iniciar sesión
    </a>
</nav>

<main>
    <div>
        <div>
            <div>PUNTO CAFÉ</div>
            <h1>Crear cuenta</h1>
            <p>Registrate para realizar pedidos</p>
        </div>

        <form method="POST" action="{{ route('signup.post') }}" autocomplete="off">
            @csrf

            <div>
                <label for="nombre">Nombre y apellido</label>
                    
                @error('nombre')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <input
                        id="nombre"
                        type="text"
                        name="nombre"
                        placeholder="Ingresa tu nombre y apellido"
                        value="{{ old('nombre') }}"
                    >
                </div>
            </div>

            <div>
                <label for="telefono">Teléfono</label>
                
                @error('telefono')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <input
                        id="telefono"
                        type="tel"
                        name="telefono"
                        placeholder="Ingresa tu teléfono de contacto"
                        value="{{ old('telefono') }}"
                    >
                </div>
            </div>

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
                <label for="direccion">Dirección</label>

                @error('direccion')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <input
                        id="direccion"
                        type="text"
                        name="direccion"
                        placeholder="Ingresa tu dirección"
                        value="{{ old('direccion') }}"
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
                        placeholder="Creá una contraseña"
                    >
                </div>
            </div>

            <div>
                <label for="password_confirmation">Repetir contraseña</label>

                <div>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="Repetí la contraseña"
                    >
                </div>
            </div>

            <button type="submit">Registrarse</button>

            <div class="divider">
                <div class="divider-line"></div>
                <div class="divider-dot"></div>
                <div class="divider-line"></div>
            </div>

            <div>
                ¿Ya tenes cuenta? <a href="{{ route('login') }}">Iniciar sesión</a>
            </div>

        </form>
    </div>
</main>
@endsection