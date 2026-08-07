@extends('layouts.app')

@section('content')
<nav>
    <a>
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </a>

    <div>
        <a href="{{ route('admin.index') }}">
            Empleados
        </a>
    </div>

    <div>
        <div>
            <span><i class="fa-solid fa-circle text-success"></i></span>
            <span>Abierto ahora</span>
        </div>

        <div>
            <div><i class="fa-solid fa-circle-user fa-lg"></i></div>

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
            <span> <i class="fa-solid fa-users-gear fa-2xl"></i> </span>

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
                            <a href="{{ route('admin.edit', $usuario->id_usuario) }}">
                                <i class="fa-solid fa-user-pen"></i>
                                Editar
                            </a>

                            <form action="{{ route('admin.destroy', $empleado['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Confirmas eliminar este empleado?')">
                                    <i class="fa-solid fa-trash-can"></i>
                                    Eliminar
                                </button>
                            </form>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="5"><i class="fa-solid fa-circle-info"></i>No hay empleados registrados.</td>
                    </tr>
                @endforelse

            </tbody>

        </table>

        <footer>
            <a href="{{ route('admin.create') }}"> <i class="fa-solid fa-user-plus"></i></a>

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
@endsection