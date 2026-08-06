<nav>
    <a>
        <!-- Icono marca --> 
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('admin.index') }}">
            Empleados
        </a>
    </div>

    <div>
        <div>
            <span> <!-- Icono circular verde --> </span>
            <span>Abierto ahora</span>
        </div>

        <div>
            <div><!-- Icono usuario --></div>

            <div>
                <span>
                    Hola, {{ $usuarioLogueado['nombre'] ?? 'ADMINISTRADOR' }}
                </span>

                <span>
                    {{ $usuarioLogueado['rol'] ?? 'ADMINISTRADOR'}}
                </span>
            </div>
        </div>
    </div>
</nav>


<main>
    <section>

        <header>
            <span> <!-- Icono panel --> </span>

            <div>
                <h1>Empleados</h1>
                <p>Gestioná el horario laboral de tus empleados.</p>
            </div>

        </header>

        <table>
            <thead>
                <tr>
                    <th>Empleado</th>
                    <th>Puesto</th>
                    <th>Estado</th>
                    <th>Horario</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>
                @forelse ($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado['nombre'] }}</td>
                        <td>{{ $empleado['puesto'] }}</td>
                        
                        <td>
                            <select name="estado" class="estado">
                                @foreach ($estados as $estado)
                                    <option value="{{ $estado }}" @selected($empleado['estado'] == $estado)>
                                        {{ ucfirst($estado) }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        
                        <td>{{ $empleado['horario'] }}</td>
                        
                        <td>
                            <a href="{{ route('admin.edit', $empleado['id']) }}">
                                <!-- Icono editar -->
                            </a>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="5">No hay empleados registrados.</td>
                    </tr>
                @endforelse

            </tbody>

        </table>

        <footer>
            <a href="{{ route('admin.create') }}"> <!-- Icono agregar --></a>

        </footer>

    </section>  
</main>


<script>

    document.querySelectorAll('.estado').forEach(select => {
        select.addEventListener('change', function() {

            this.classList.remove(
                'activo',
                'licencia',
                'inactivo'
            );

            this.classList.add(
                this.value.toLowerCase()
            );

        });

    });

</script>
