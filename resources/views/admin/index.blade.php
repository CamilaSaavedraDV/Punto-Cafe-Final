@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endpush

@section('content')
<nav class="navbar">
    <div class="logo">
        <i class="fa-solid fa-mug-hot"></i>
        <span>PUNTO CAFÉ</span>
    </div>

    <div class="navbar-center">
        <a href="{{ route('admin.index') }}" class="nav-link active">Empleados</a>
        <a href="{{ route('encargado.index') }}" class="nav-link">Stock</a>
        <a href="{{ route('encargado.menu') }}" class="nav-link">Menú</a>
    </div>

    <div class="navbar-right">
        <span class="status-badge">
            <span class="status-dot"></span>
            <span>Abierto ahora</span>
        </span>

        <div class="user-info">
            <div class="user-avatar"><i class="fa-solid fa-circle-user fa-lg"></i></div>

            <div class="user-text">
                <span class="user-name">
                    Hola, {{ $usuarioLogueado['nombre'] ?? 'ADMINISTRADOR' }}
                </span>

                <span class="user-role">
                    {{ $usuarioLogueado['rol'] ?? 'ADMINISTRADOR'}}
                </span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="logout-link" style="background:none;border:none;cursor:pointer;">
                <i class="fa-solid fa-right-from-bracket"></i> Salir
            </button>
        </form>
    </div>
</nav>


<main class="page">
    <section class="panel">

        <header class="panel-header">
            <span class="panel-icon"> <i class="fa-solid fa-users-gear"></i> </span>

            <div>
                <h1 class="panel-title">Empleados</h1>
                <p class="panel-subtitle">Gestioná las cuentas y el estado de tus empleados.</p>
            </div>

        </header>

        <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Empleado</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>
                @forelse ($empleados as $empleado)
                    <tr>
                        <td>{{ $empleado->nombre }} {{ $empleado->apellido }}</td>
                        <td>{{ ucfirst(strtolower($empleado->rol)) }}</td>

                        <td>
                            <span class="estado {{ $empleado->estado }}">{{ ucfirst($empleado->estado) }}</span>
                        </td>

                        <td>{{ $empleado->email }}</td>

                        <td>
                            <a href="{{ route('admin.edit', $empleado->id_usuario) }}" class="btn-edit" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>

                            @if ($empleado->id_usuario !== auth()->id())
                                <form action="{{ route('admin.destroy', $empleado->id_usuario) }}" method="POST" style="display:inline"
                                    onsubmit="return confirm('¿Eliminar a {{ e($empleado->nombre) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Eliminar" style="background:none;border:none;cursor:pointer;color:inherit;">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>

                    </tr>

                @empty
                    <tr>
                        <td colspan="5"><i class="fa-solid fa-circle-info"></i>No hay empleados registrados.</td>
                    </tr>
                @endforelse

            </tbody>

        </table>
        </div>

        {{ $empleados->links() }}

        <footer class="panel-footer">
            <a href="{{ route('admin.create') }}" class="btn-add" title="Agregar empleado"> <i class="fa-solid fa-user-plus"></i></a>

        </footer>

    </section>
</main>
@endsection