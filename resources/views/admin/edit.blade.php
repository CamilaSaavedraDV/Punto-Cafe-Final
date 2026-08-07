@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ resources('css/admin.css') }}">
@endpush

@section('content')
<nav>

    <a>   
        <i class="fa-solid fa-mug-hot"></i> 
        <span>PUNTO CAFÉ</span>
    </a>

    <a href="{{ route('admin.index') }}">
        Volver
    </a>

</nav>

<main>
    <section>

        <header>
            <h1><i class="fa-solid fa-user-pen"></i>Editar empleado</h1>
        </header>

        <form method="POST" action="{{ route('admin.update', $empleado->id) }}">
            @csrf
            @method('PUT')

            <div>
                <label for="nombre">Nombre completo</label>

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
                <label for="puesto">Puesto</label>

                <div>
                    <i class="fa-solid fa-briefcase"></i>

                    <input
                        id="puesto"
                        type="text"
                        name="puesto"
                        value="{{ old('puesto', $empleado->puesto) }}"
                    >
                </div>
            </div>

            <div>
                <label for="horario">Horario</label>

                <div>
                    <i class="fa-regular fa-clock"></i>

                    <input
                        id="horario"
                        type="text"
                        name="horario"
                        value="{{ old('horario', $empleado->horario) }}"
                    >
                </div>
            </div>

            @if ($empleado->usuario)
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
                            value="{{ old('email', $empleado->usuario->email) }}"
                        >
                    </div>
                </div>

                <div>
                    <label for="rol">Rol en el sistema</label>

                    <div>
                        <i class="fa-solid fa-user-tag"></i>

                        <select id="rol" name="rol">
                            @foreach (['ADMIN', 'COCINERO', 'RECEPCIONISTA', 'ENCARGADO'] as $rol)
                                <option value="{{ $rol }}" @selected(old('rol', $empleado->usuario->rol) === $rol)>{{ $rol }}</option>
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
            @endif

            <button type="submit"> <i class="fa-solid fa-floppy-disk"></i> Actualizar</button>

        </form>
    </section>
</main>
@endsection