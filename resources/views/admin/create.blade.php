@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ resources('css/admin.css') }}">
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
                    <label" for="horario">Horario</label>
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

                <button type="submit"> <i class="fa-solid fa-check"></i>Crear</button>

            </form>

    </section>
</main>
@endsection