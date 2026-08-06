@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/mesas.css') }}">
@endpush

@section('content')
<nav>
    <a><i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span> 
    </a>

    <a href="{{ route('admin.index') }}">
        Volver
    </a>
</nav>

<main>
    <section>

        <header>
            <h1><i class="fa-solid fa-user-plus"></i>Agregar empleado</h1>
        </header>

            <form method="POST" action="{{ route('admin.store') }}">
                @csrf

                <div>
                    <label for="nombre">Nombre completo</label>

                    <div>
                        <i class="fa-solid fa-user"></i>

                        <input 
                        id="nombre"
                        type="text" 
                        name="nombre" 
                        placeholder="Ingrese el nombre completo"
                        value="{{ old('nombre') }}"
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
                        placeholder="Ingrese el puesto"
                        value="{{ old('puesto') }}"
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
                        placeholder="Ingrese el horario laboral"
                        value="{{ old('horario') }}"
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
                        placeholder="Email con el que va a iniciar sesión"
                        value="{{ old('email') }}"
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
                            <option value="" disabled selected>Seleccioná un rol</option>
                            <option value="ADMIN" @selected(old('rol') === 'ADMIN')>Admin</option>
                            <option value="COCINERO" @selected(old('rol') === 'COCINERO')>Cocinero</option>
                            <option value="RECEPCIONISTA" @selected(old('rol') === 'RECEPCIONISTA')>Recepcionista</option>
                            <option value="ENCARGADO" @selected(old('rol') === 'ENCARGADO')>Encargado</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="password">Contraseña de acceso</label>
                    @error('password')
                        <span>* {{ $message }}</span>
                    @enderror

                    <div>
                        <i class="fa-solid fa-lock"></i>

                        <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Contraseña para iniciar sesión"
                        >
                    </div>
                </div>

                <button type="submit"> <i class="fa-solid fa-check"></i>Crear</button>

            </form>

    </section>
</main>
@endsection