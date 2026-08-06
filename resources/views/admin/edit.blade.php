@extends('layouts.app')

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

        <form method="POST" action="{{ route('admin.update', $empleado['id']) }}">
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
                        value="{{ old('nombre', $empleado['nombre']) }}"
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
                        value="{{ old('puesto', $empleado['puesto']) }}"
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
                        value="{{ old('horario', $empleado['horario']) }}"
                    >
                </div>
            </div>

            <button type="submit"> <i class="fa-solid fa-floppy-disk"></i> Actualizar</button>

        </form>
    </section>
</main>
@endsection