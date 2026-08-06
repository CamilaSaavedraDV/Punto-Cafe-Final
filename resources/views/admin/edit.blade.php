<nav>

    <a>   <!-- Icono marca --> 
        <span>PUNTO CAFÉ</span>
    </a>

    <a href="{{ route('admin.index') }}">
        Volver
    </a>

</nav>

<main>
    <section>

        <header>
            <h1>Editar empleado</h1>
        </header>

        <form method="POST" action="{{ route('admin.update', $empleado['id']) }}">
            @csrf
            @method('PUT')

            <div>
                <label for="nombre">Nombre completo</label>

                <div>
                    <!-- Icono -->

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
                    <!-- Icono -->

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
                    <!-- Icono -->

                    <input
                        id="horario"
                        type="text"
                        name="horario"
                        value="{{ old('horario', $empleado['horario']) }}"
                    >
                </div>
            </div>

            <button type="submit">Actualizar</button>

        </form>
    </section>
</main>