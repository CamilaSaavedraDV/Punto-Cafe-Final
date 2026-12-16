@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
@endpush

@section('content')
<nav class="navbar">

    <a class="logo">
        <i class="fa-solid fa-mug-hot"></i> 
        <span>PUNTO CAFÉ</span>
    </a>

    <a class="nav-link" href="{{ route('admin.index') }}">
        Volver
    </a>

</nav>

<main class="admin-form-page">
    <section class="admin-form-card">

        <header class="admin-form-header">
            <h1><i class="fa-solid fa-user-pen"></i>Editar empleado</h1>
        </header>

        <form method="POST" action="{{ route('admin.update', $empleado->id_usuario) }}">
            @csrf
            @method('PUT')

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
                        value="{{ old('nombre', $empleado->nombre) }}"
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
                        value="{{ old('apellido', $empleado->apellido) }}"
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
                        value="{{ old('telefono', $empleado->telefono) }}"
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
                        value="{{ old('direccion', $empleado->direccion) }}"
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
                        value="{{ old('email', $empleado->email) }}"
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
                        @foreach ($roles as $rol)
                            <option value="{{ $rol }}" @selected(old('rol', $empleado->rol) === $rol)>{{ $rol }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="estado">Estado</label>
                @error('estado')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-toggle-on"></i>

                    <select id="estado" name="estado">
                        @foreach ($estados as $estado)
                            <option value="{{ $estado }}" @selected(old('estado', $empleado->estado) === $estado)>{{ ucfirst($estado) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="password">Nueva contraseña</label>
                @error('password')
                    <span>* {{ $message }}</span>
                @enderror

                <div>
                    <i class="fa-solid fa-lock"></i>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Dejar vacío para no cambiarla"
                    >
                </div>
            </div>

            <button type="submit"> <i class="fa-solid fa-floppy-disk"></i> Actualizar</button>

        </form>
    </section>
</main>
@endsection
