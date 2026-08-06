<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    private array $estados = ['activo', 'licencia', 'inactivo'];
    private array $roles = ['ADMIN', 'COCINERO', 'RECEPCIONISTA', 'ENCARGADO'];

    public function index(): View
    {
        $empleados = Empleado::orderBy('nombre')->get();
        $estados = $this->estados;
        $usuarioLogueado = $this->usuarioLogueado();

        return view('admin.index', compact('empleados', 'estados', 'usuarioLogueado'));
    }

    public function create(): View
    {
        return view('admin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre'   => ['required', 'string', 'max:120'],
            'puesto'   => ['required', 'string', 'max:80'],
            'horario'  => ['required', 'string', 'max:80'],
            'email'    => ['required', 'email', 'max:180', 'unique:users,email'],
            'rol'      => ['required', 'in:' . implode(',', $this->roles)],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'required' => 'Este campo es obligatorio.',
            'unique'   => 'Ese email ya está registrado.',
            'min'      => 'Tiene que tener al menos 6 caracteres.',
        ]);

        try {
            DB::transaction(function () use ($datos) {
                $usuario = User::create([
                    'nombre'   => $datos['nombre'],
                    'email'    => $datos['email'],
                    'password' => Hash::make($datos['password']),
                    'rol'      => $datos['rol'],
                ]);

                Empleado::create([
                    'user_id' => $usuario->id,
                    'nombre'  => $datos['nombre'],
                    'puesto'  => $datos['puesto'],
                    'horario' => $datos['horario'],
                    'estado'  => 'activo',
                ]);
            });

            return redirect()->route('admin.index')
                ->with('success', 'Empleado creado correctamente.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Ocurrió un error al guardar el registro.');
        }
    }

    public function edit($id): View
    {
        $empleado = Empleado::with('usuario')->findOrFail($id);

        return view('admin.edit', compact('empleado'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $empleado = Empleado::with('usuario')->findOrFail($id);

        $datos = $request->validate([
            'nombre'   => ['required', 'string', 'max:120'],
            'puesto'   => ['required', 'string', 'max:80'],
            'horario'  => ['required', 'string', 'max:80'],
            'email'    => ['nullable', 'email', 'max:180', 'unique:users,email,' . optional($empleado->usuario)->id],
            'rol'      => ['nullable', 'in:' . implode(',', $this->roles)],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'required' => 'Este campo es obligatorio.',
            'unique'   => 'Ese email ya está registrado.',
            'min'      => 'Tiene que tener al menos 6 caracteres.',
        ]);

        try {
            DB::transaction(function () use ($empleado, $request, $datos) {
                if ($request->filled('estado') && in_array($request->input('estado'), $this->estados, true)) {
                    $datos['estado'] = $request->input('estado');
                }

                $empleado->update([
                    'nombre'  => $datos['nombre'],
                    'puesto'  => $datos['puesto'],
                    'horario' => $datos['horario'],
                    'estado'  => $datos['estado'] ?? $empleado->estado,
                ]);

                if ($empleado->usuario) {
                    $cambiosUsuario = [];

                    if (!empty($datos['email'])) {
                        $cambiosUsuario['email'] = $datos['email'];
                    }
                    if (!empty($datos['rol'])) {
                        $cambiosUsuario['rol'] = $datos['rol'];
                    }
                    if ($request->filled('password')) {
                        $cambiosUsuario['password'] = Hash::make($request->input('password'));
                    }

                    if (!empty($cambiosUsuario)) {
                        $empleado->usuario->update($cambiosUsuario);
                    }
                }
            });

            return redirect()->route('admin.index')
                ->with('success', 'Empleado actualizado correctamente.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Ocurrió un error al actualizar el registro.');
        }
    }

    public function destroy($id): RedirectResponse
    {
        try {
            Empleado::findOrFail($id)->delete();

            return redirect()->route('admin.index')
                ->with('success', 'Empleado eliminado correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'No fue posible eliminar el registro.');
        }
    }

    private function usuarioLogueado(): array
    {
        $u = Auth::user();

        return ['nombre' => $u->nombre, 'rol' => $u->rol];
    }
}