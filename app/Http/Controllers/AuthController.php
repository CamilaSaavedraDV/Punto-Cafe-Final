<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->vistaSegunRol(Auth::user()->rol));
        }

        return view('auth.login');
    }


    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'required' => 'Este campo es obligatorio.',
            'email' => 'Ingresá un email válido.',
        ]);


        // Solo pueden ingresar usuarios con estado "activo".
        $credenciales['estado'] = 'activo';

        if (!Auth::attempt($credenciales)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Correo o contraseña incorrectos, o usuario inactivo.');
        }


        $request->session()->regenerate();


        return redirect()
            ->intended($this->vistaSegunRol(Auth::user()->rol))
            ->with('success', 'Bienvenido al sistema.');
    }


    public function showSignup(): View
    {
        return view('auth.signup');
    }


    public function signup(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:120'],
            'telefono' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:180', 'unique:usuario,email'],
            'direccion' => ['required', 'string', 'max:200'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'required' => 'Este campo es obligatorio.',
            'email' => 'Ingresá un email válido.',
            'unique' => 'Ese email ya está registrado.',
            'min' => 'Tiene que tener al menos 6 caracteres.',
            'confirmed' => 'Las contraseñas no coinciden.',
        ]);


        $usuario = Usuario::create([
            'nombre' => $datos['nombre'],
            'telefono' => $datos['telefono'],
            'email' => $datos['email'],
            'direccion' => $datos['direccion'],
            'password' => Hash::make($datos['password']),
            'rol' => 'CLIENTE',
            'estado' => 'activo',
            'fecha_registro' => now(),

        ]);


        Auth::login($usuario);

        $request->session()->regenerate();


        return redirect()
            ->route('cliente.index')
            ->with('success', 'Usuario registrado correctamente.');
    }


    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();


        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return redirect()
            ->route('login')
            ->with('success', 'Sesión cerrada correctamente.');
    }


    private function vistaSegunRol(string $rol): string
    {
        return match ($rol) {

            'ADMINISTRADOR' =>
                route('admin.index'),

            'COCINERO' =>
                route('cocina.index'),

            'RECEPCIONISTA' =>
                route('recepcion.index'),

            'ENCARGADO' =>
                route('encargado.index'),

            'CLIENTE' =>
                route('cliente.index'),

            default =>
                route('login'),
        };
    }
}