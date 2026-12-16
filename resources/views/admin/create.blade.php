@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
@endpush

@section('content')
<nav class="navbar">
    <a class="logo"><i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span> 
    </a>

    <a class="nav-link" href="{{ route('admin.index') }}">
        Volver
    </a>
</nav>

<main class="admin-form-page">
    <section class="admin-form-card">

        <header class="admin-form-header">
            <h1><i class="fa-solid fa-user-plus"></i>Agregar empleado</h1>
        </header>

        <form method="POST" action="{{ route('admin.store') }}">
            @csrf

            <div>
                <label for="nombre">Nombre</label>
                @error('nombre')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-user"></i>

                    <input
                        id="nombre"
                        type="text"
                        name="nombre"
                        placeholder="Ingrese el nombre"
                        value="{{ old('nombre', '') }}"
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
                        id="apellido"
                        type="text"
                        name="apellido"
                        placeholder="Ingrese el apellido"
                        value="{{ old('apellido', '') }}"
                    >
                </div>
            </div>

            <div>
                <label for="telefono">Teléfono</label>
                @error('telefono')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-phone"></i>

                    <input
                        id="telefono"
                        type="text"
                        name="telefono"
                        placeholder="Ingrese el teléfono"
                        value="{{ old('telefono', '') }}"
                    >
                </div>
            </div>

            <div>
                <label for="direccion">Dirección</label>
                @error('direccion')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-location-dot"></i>

                    <input
                        id="direccion"
                        type="text"
                        name="direccion"
                        placeholder="Ingrese la dirección (opcional)"
                        value="{{ old('direccion', '') }}"
                    >
                </div>
            </div>

            <div>
                <label for="email">Email de acceso</label>
                @error('email')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-envelope"></i>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="correo@ejemplo.com"
                        value="{{ old('email', '') }}"
                    >
                </div>
            </div>

            <div>
                <label for="rol">Rol en el sistema</label>
                @error('rol')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-user-tag"></i>

                    <select id="rol" name="rol">
                        <option value="" disabled @selected(! old('rol'))>Seleccioná un rol</option>
                        @foreach ($roles as $rol)
                            <option value="{{ $rol }}" @selected(old('rol') === $rol)>{{ $rol }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="password">Contraseña</label>
                @error('password')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-lock"></i>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Mínimo 6 caracteres"
                    >
                </div>
            </div>

            <button type="submit"> <i class="fa-solid fa-check"></i>Crear</button>

        </form>

    </section>
</main>
@endsection
