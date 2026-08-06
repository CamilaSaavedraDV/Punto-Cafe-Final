<nav>
    <a><!-- Icono marca --> 
        <span>PUNTO CAFÉ</span> 
    </a>

    <a href="{{ route('admin.index') }}">
        Volver
    </a>
</nav>

<main>
    <section>

        <header>
            <h1>Agregar empleado</h1>
        </header>

            <form method="POST" action="{{ route('admin.store') }}">
                @csrf

                <div>
                    <label for="nombre">Nombre completo</label>

                    <div>
                        <!-- Icono -->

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
                        <!-- Icono -->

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
                        <!-- Icono -->

                        <input 
                        id="horario"
                        type="text" 
                        name="horario"
                        placeholder="Ingrese el horario laboral"
                        value="{{ old('horario') }}"
                        >
                    </div>
                </div>

                <button type="submit"> <!-- Icono -->Crear</button>

            </form>

    </section>
</main>
