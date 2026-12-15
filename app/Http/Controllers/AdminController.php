<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    private array $roles = [
        'ADMINISTRADOR',
        'COCINERO',
        'RECEPCIONISTA',
        'ENCARGADO'
    ];

    private array $estados = [
        'activo',
        'licencia',
        'inactivo'
    ];

    public function index(): View
    {
        $empleados = Usuario::whereIn('rol', $this->roles)
            ->orderBy('nombre')
            ->paginate(10);

        return view('admin.index', [
            'empleados' => $empleados,
            'estados' => $this->estados,
            'usuarioLogueado' => $this->usuarioLogueado(),
        ]);
    }

    public function create(): View
    {
        return view('admin.create', [
            'roles' => $this->roles
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:120'
            ],

            'apellido' => [
                'nullable',
                'string',
                'max:120'
            ],

            'telefono' => [
                'required',
                'string',
                'max:30'
            ],

            'direccion' => [
                'nullable',
                'string',
                'max:200'
            ],

            'email' => [
                'required',
                'email',
                'max:180',
                'unique:usuario,email'
            ],

            'rol' => [
                'required',
                'in:' . implode(',', $this->roles)
            ],

            'password' => [
                'required',
                'string',
                'min:6'
            ],

        ], [
            'required' => 'Este campo es obligatorio.',
            'unique' => 'Ese email ya está registrado.',
            'min' => 'Tiene que tener al menos 6 caracteres.',

        ]);


        Usuario::create([
            'nombre' => $datos['nombre'],
            'apellido' => $datos['apellido'] ?? null,
            'telefono' => $datos['telefono'],
            'direccion' => $datos['direccion'] ?? null,
            'email' => $datos['email'],
            'password' => Hash::make($datos['password']),
            'rol' => $datos['rol'],
            'estado' => 'activo',   

        ]);

        return redirect()
            ->route('admin.index')
            ->with('success', 'Empleado creado correctamente.');
    }

    public function edit($id): View
    {
        $empleado = Usuario::whereIn('rol', $this->roles)
            ->findOrFail($id);

        return view('admin.edit', [
            'empleado' => $empleado,
            'roles' => $this->roles,
            'estados' => $this->estados
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $empleado = Usuario::whereIn('rol', $this->roles)->findOrFail($id);


        $datos = $request->validate([

            'nombre' => [
                'required',
                'string',
                'max:120'
            ],

            'apellido' => [
                'nullable',
                'string',
                'max:120'
            ],

            'telefono' => [
                'required',
                'string',
                'max:30'
            ],

            'direccion' => [
                'nullable',
                'string',
                'max:200'
            ],

            'email' => [
                'required',
                'email',
                'max:180',
                'unique:usuario,email,' . $empleado->id_usuario . ',id_usuario'
            ],

            'rol' => [
                'required',
                'in:' . implode(',', $this->roles)
            ],

            'estado' => [
                'required',
                'in:' . implode(',', $this->estados)
            ],

            'password' => [
                'nullable',
                'string',
                'min:6'
            ],

        ], [

            'required' => 'Este campo es obligatorio.',
            'unique' => 'Ese email ya está registrado.',
            'min' => 'Tiene que tener al menos 6 caracteres.',

        ]);

        $empleado->update([

            'nombre' => $datos['nombre'],
            'apellido' => $datos['apellido'] ?? null,
            'telefono' => $datos['telefono'],
            'direccion' => $datos['direccion'] ?? null,
            'email' => $datos['email'],
            'rol' => $datos['rol'],
            'estado' => $datos['estado'],

        ]);

        if (! empty($datos['password'])) {

            $empleado->update([
                'password' => Hash::make($datos['password'])
            ]);

        }

        return redirect()
            ->route('admin.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    public function destroy($id): RedirectResponse
    {
        $empleado = Usuario::whereIn('rol', $this->roles)->findOrFail($id);


        if ($empleado->id_usuario === Auth::id()) {

            return back()
                ->with('error', 'No podés eliminar tu propio usuario.');

        }

        $empleado->delete();

        return redirect()
            ->route('admin.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }

    private function usuarioLogueado(): array
    {
        $usuario = Auth::user();


        return [
            'nombre' => $usuario?->nombre ?? 'Usuario',
            'rol' => $usuario?->rol ?? null,
        ];
    }
}
